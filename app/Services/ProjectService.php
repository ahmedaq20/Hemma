<?php

namespace App\Services;

use App\Models\AidHistory;
use App\Models\Cycle;
use App\Models\Person;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectService
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
        private readonly BeneficiaryAssignmentQueryService $beneficiaryAssignmentQuery
    ) {}

    public function assignPersonToCycle(Cycle $cycle, Person $person): void
    {
        $cycle->people()->syncWithoutDetaching([$person->id]);
        $this->activityLog->log('cycle.person_assigned', $cycle, null, ['person_id' => $person->id]);
    }

    public function assignPersonToProject(Project $project, Person $person): void
    {
        $this->ensureProjectIsOpen($project);
        $result = $this->assignBeneficiariesToProject($project, [$person->id]);

        if ($result['assigned_count'] === 0) {
            throw ValidationException::withMessages([
                'person_id' => __('المستفيد مرتبط بالفعل بهذا المشروع أو لم يعد مؤهلاً للتنسيب.'),
            ]);
        }
    }

    public function recordAid(array $data): AidHistory
    {
        $aid = AidHistory::create($data);
        $this->activityLog->log('aid.delivered', $aid, null, $aid->toArray());

        return $aid;
    }

    public function deliverAssignedProjectAid(Project $project, Person $person, array $data = []): AidHistory
    {
        $this->ensureProjectIsOpen($project);

        if (! $project->people()->whereKey($person->id)->exists()) {
            throw ValidationException::withMessages([
                'person_id' => __('لا يمكن تسليم هذا المشروع لأن المستفيد غير منسب عليه.'),
            ]);
        }

        $existingDelivery = AidHistory::query()
            ->where('project_id', $project->id)
            ->where('person_id', $person->id)
            ->first();

        if ($existingDelivery) {
            throw ValidationException::withMessages([
                'person_id' => __('تم تسجيل تسليم هذا المشروع لهذا المستفيد مسبقاً.'),
            ]);
        }

        $aid = $this->recordAid([
            'person_id' => $person->id,
            'project_id' => $project->id,
            'aid_type' => $data['aid_type'] ?? $project->name,
            'quantity' => $data['quantity'] ?? 1,
            'delivered_at' => $data['delivered_at'] ?? now(),
        ]);

        $this->closeProjectIfFullyDelivered($project);

        return $aid;
    }

    public function previewBeneficiaries(Project $project, array $filters = [])
    {
        return $this->beneficiaryAssignmentQuery->build($project, $filters);
    }

    public function assignBeneficiariesByFilters(Project $project, array $filters = []): array
    {
        return DB::transaction(function () use ($project, $filters) {
            $lockedProject = $this->lockProject($project);
            $this->ensureProjectIsOpen($lockedProject);

            $summary = [
                'assigned_ids' => [],
                'assigned_count' => 0,
                'skipped_count' => 0,
                'filters' => $filters,
            ];

            $query = $this->beneficiaryAssignmentQuery
                ->build($lockedProject, $filters)
                ->select('people.id')
                ->reorder('people.id');

            $query->chunkById(500, function ($chunk) use ($lockedProject, &$summary, $filters) {
                $chunkIds = collect($chunk)->pluck('id')->map(fn ($id) => (int) $id)->all();

                if ($chunkIds === []) {
                    return;
                }

                $result = $this->assignBeneficiariesToProjectInternal($lockedProject, collect($chunkIds), $filters);

                $summary['assigned_count'] += $result['assigned_count'];
                $summary['skipped_count'] += $result['skipped_count'];
                $summary['assigned_ids'] = array_values(array_unique(array_merge($summary['assigned_ids'], $result['assigned_ids'])));
            }, 'people.id', 'id');

            if ($summary['assigned_count'] > 0 || $summary['skipped_count'] > 0) {
                $this->activityLog->log('project.people_bulk_assigned', $lockedProject, null, $summary);
            }

            return $summary;
        });
    }

    public function assignBeneficiariesToProject(Project $project, array $personIds, array $context = []): array
    {
        return DB::transaction(function () use ($project, $personIds, $context) {
            $lockedProject = $this->lockProject($project);
            $this->ensureProjectIsOpen($lockedProject);

            $payload = $this->assignBeneficiariesToProjectInternal($lockedProject, collect($personIds), $context);

            if ($payload['assigned_count'] > 0 || $payload['skipped_count'] > 0) {
                $this->activityLog->log('project.people_bulk_assigned', $lockedProject, null, $payload);
            }

            return $payload;
        });
    }

    public function removeBeneficiariesFromProject(Project $project, array $personIds): array
    {
        return DB::transaction(function () use ($project, $personIds) {
            $lockedProject = $this->lockProject($project);
            $this->ensureProjectIsOpen($lockedProject);

            $ids = collect($personIds)
                ->filter(fn ($id) => filled($id))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($ids->isEmpty()) {
                throw ValidationException::withMessages([
                    'beneficiary_ids' => __('لم يتم تحديد أي مستفيد للإزالة.'),
                ]);
            }

            $assignedIds = DB::table('project_person')
                ->where('project_id', $lockedProject->id)
                ->whereIn('person_id', $ids)
                ->pluck('person_id')
                ->map(fn ($id) => (int) $id)
                ->values();

            if ($assignedIds->isEmpty()) {
                return [
                    'removed_ids' => [],
                    'removed_count' => 0,
                ];
            }

            $removedCount = DB::table('project_person')
                ->where('project_id', $lockedProject->id)
                ->whereIn('person_id', $assignedIds)
                ->delete();

            $stillAssignedInCycle = DB::table('project_person')
                ->join('projects', 'projects.id', '=', 'project_person.project_id')
                ->where('projects.cycle_id', $lockedProject->cycle_id)
                ->whereIn('project_person.person_id', $assignedIds)
                ->distinct()
                ->pluck('project_person.person_id')
                ->map(fn ($id) => (int) $id);

            $orphanCyclePersonIds = $assignedIds
                ->reject(fn (int $personId) => $stillAssignedInCycle->contains($personId))
                ->values();

            $detachedCycleCount = 0;
            if ($orphanCyclePersonIds->isNotEmpty()) {
                $detachedCycleCount = DB::table('cycle_person')
                    ->where('cycle_id', $lockedProject->cycle_id)
                    ->whereIn('person_id', $orphanCyclePersonIds)
                    ->delete();
            }

            $this->activityLog->log('project.people_bulk_removed', $lockedProject, null, [
                'removed_ids' => $assignedIds->all(),
                'removed_count' => $removedCount,
                'cycle_detached_ids' => $orphanCyclePersonIds->all(),
                'cycle_detached_count' => $detachedCycleCount,
            ]);

            return [
                'removed_ids' => $assignedIds->all(),
                'removed_count' => $removedCount,
            ];
        });
    }

    private function assignBeneficiariesToProjectInternal(Project $project, Collection $candidateValues, array $context = []): array
    {
        $candidateIds = $candidateValues
            ->filter(fn ($id) => filled($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($candidateIds->isEmpty()) {
            throw ValidationException::withMessages([
                'beneficiary_ids' => __('لم يتم تحديد أي مستفيد للتنسيب.'),
            ]);
        }

        $people = Person::query()
            ->whereIn('id', $candidateIds)
            ->get(['id', 'area_id']);

        if ($people->isEmpty()) {
            throw ValidationException::withMessages([
                'beneficiary_ids' => __('لم يتم العثور على المستفيدين المحددين.'),
            ]);
        }

        $existingProjectAssignments = DB::table('project_person')
            ->where('project_id', $project->id)
            ->whereIn('person_id', $people->pluck('id'))
            ->pluck('person_id')
            ->map(fn ($id) => (int) $id);

        $assignablePeople = $people
            ->reject(fn (Person $person) => $existingProjectAssignments->contains($person->id))
            ->values();

        if ($assignablePeople->isEmpty()) {
            return [
                'assigned_count' => 0,
                'skipped_count' => $candidateIds->count(),
                'assigned_ids' => [],
                'filters' => $context,
            ];
        }

        $this->guardProjectCapacity($project, $assignablePeople);
        $this->guardAreaLimits($project, $assignablePeople);

        $timestamp = now();
        $projectRows = $assignablePeople->map(fn (Person $person) => [
            'project_id' => $project->id,
            'person_id' => $person->id,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ])->all();

        DB::table('project_person')->insertOrIgnore($projectRows);

        $existingCycleAssignments = DB::table('cycle_person')
            ->where('cycle_id', $project->cycle_id)
            ->whereIn('person_id', $assignablePeople->pluck('id'))
            ->pluck('person_id')
            ->map(fn ($id) => (int) $id);

        $cycleRows = $assignablePeople
            ->reject(fn (Person $person) => $existingCycleAssignments->contains($person->id))
            ->map(fn (Person $person) => [
                'cycle_id' => $project->cycle_id,
                'person_id' => $person->id,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])
            ->values()
            ->all();

        if ($cycleRows !== []) {
            DB::table('cycle_person')->insertOrIgnore($cycleRows);
        }

        $actualAssignedIds = DB::table('project_person')
            ->where('project_id', $project->id)
            ->whereIn('person_id', $assignablePeople->pluck('id'))
            ->pluck('person_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        return [
            'assigned_ids' => $actualAssignedIds,
            'assigned_count' => count($actualAssignedIds),
            'skipped_count' => $candidateIds->count() - count($actualAssignedIds),
            'filters' => $context,
        ];
    }

    private function lockProject(Project $project): Project
    {
        return Project::query()
            ->whereKey($project->id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function guardProjectCapacity(Project $project, Collection $assignablePeople): void
    {
        if (! $project->beneficiaries_number) {
            return;
        }

        $currentCount = DB::table('project_person')
            ->where('project_id', $project->id)
            ->count();

        $remainingCapacity = max($project->beneficiaries_number - $currentCount, 0);

        if ($assignablePeople->count() > $remainingCapacity) {
            throw ValidationException::withMessages([
                'beneficiary_ids' => __('عدد المستفيدين المحدد يتجاوز السعة المتبقية للمشروع.'),
            ]);
        }
    }

    private function guardAreaLimits(Project $project, Collection $assignablePeople): void
    {
        $limits = $project->areaLimits()
            ->with('area')
            ->get()
            ->keyBy('area_id');

        if ($limits->isEmpty()) {
            return;
        }

        $currentCounts = DB::table('project_person')
            ->join('people', 'people.id', '=', 'project_person.person_id')
            ->where('project_person.project_id', $project->id)
            ->selectRaw('people.area_id, COUNT(*) as aggregate')
            ->groupBy('people.area_id')
            ->pluck('aggregate', 'people.area_id');

        $violations = [];

        foreach ($assignablePeople->groupBy('area_id') as $areaId => $peopleInArea) {
            $limit = $limits->get($areaId);

            if (! $limit) {
                continue;
            }

            $current = (int) ($currentCounts[$areaId] ?? 0);
            $nextTotal = $current + $peopleInArea->count();

            if ($nextTotal > $limit->max_people) {
                $violations[] = ($limit->area?->name ?? __('منطقة غير معرّفة')).' ('.$limit->max_people.')';
            }
        }

        if ($violations !== []) {
            throw ValidationException::withMessages([
                'beneficiary_ids' => __('تم تجاوز الحد المسموح في المناطق التالية: :areas', ['areas' => implode('، ', $violations)]),
            ]);
        }
    }

    public function closeProject(Project $project, ?User $closedBy = null, string $reason = 'manual'): void
    {
        if ($project->isClosed()) {
            return;
        }

        $old = $project->toArray();

        $project->forceFill([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_by' => $closedBy?->id,
            'closed_reason' => $reason,
        ])->save();

        $this->activityLog->log('project.closed', $project, $old, $project->fresh()->toArray());
    }

    private function closeProjectIfFullyDelivered(Project $project): void
    {
        $assignedCount = DB::table('project_person')
            ->where('project_id', $project->id)
            ->count();

        if ($assignedCount === 0) {
            return;
        }

        $deliveredCount = AidHistory::query()
            ->where('project_id', $project->id)
            ->distinct('person_id')
            ->count('person_id');

        if ($deliveredCount >= $assignedCount) {
            $this->closeProject($project->fresh(), null, 'auto-delivery-complete');
        }
    }

    private function ensureProjectIsOpen(Project $project): void
    {
        if ($project->isClosed()) {
            throw ValidationException::withMessages([
                'project_id' => __('المشروع مغلق، ولا يمكن تنفيذ تنسيب أو تسليم جديد عليه.'),
            ]);
        }
    }
}
