<?php

namespace App\Services;

use App\Models\AidHistory;
use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Person;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReliefReportService
{
    public function build(array $filters = []): array
    {
        $projects = $this->projectPerformance($filters);
        $assignedCount = $this->assignedBeneficiariesCount($filters);
        $deliveredCount = $this->deliveredBeneficiariesCount($filters);
        $deliveryRecordsCount = $this->deliveryRecordsCount($filters);
        $openProjectsCount = (clone $projects)->where('status', 'open')->count();
        $closedProjectsCount = (clone $projects)->where('status', 'closed')->count();
        $beneficiariesCount = $this->beneficiariesCount($filters);

        return [
            'summary' => [
                'beneficiaries' => $beneficiariesCount,
                'assigned_beneficiaries' => $assignedCount,
                'delivered_beneficiaries' => $deliveredCount,
                'delivery_records' => $deliveryRecordsCount,
                'open_projects' => $openProjectsCount,
                'closed_projects' => $closedProjectsCount,
                'delivery_rate' => $assignedCount > 0 ? round(($deliveredCount / $assignedCount) * 100, 1) : 0,
            ],
            'project_performance' => $projects
                ->orderByDesc('delivered_count')
                ->orderByDesc('assigned_count')
                ->get()
                ->map(function (Project $project) {
                    $assigned = (int) $project->assigned_count;
                    $delivered = (int) $project->delivered_count;
                    $project->remaining_count = max($assigned - $delivered, 0);
                    $project->delivery_rate = $assigned > 0 ? round(($delivered / $assigned) * 100, 1) : 0;

                    return $project;
                }),
            'recent_deliveries' => $this->recentDeliveries($filters),
            'area_breakdown' => $this->areaBreakdown($filters),
            'charts' => [
                'projects' => [
                    'labels' => (clone $projects)->orderByDesc('delivered_count')->limit(8)->pluck('name')->values(),
                    'assigned' => (clone $projects)->orderByDesc('delivered_count')->limit(8)->pluck('assigned_count')->map(fn ($value) => (int) $value)->values(),
                    'delivered' => (clone $projects)->orderByDesc('delivered_count')->limit(8)->pluck('delivered_count')->map(fn ($value) => (int) $value)->values(),
                ],
                'areas' => [
                    'labels' => $this->areaBreakdown($filters)->pluck('name')->values(),
                    'delivery_rates' => $this->areaBreakdown($filters)->pluck('delivery_rate')->map(fn ($value) => (float) $value)->values(),
                ],
                'timeline' => [
                    'labels' => $this->deliveryTimeline($filters)->pluck('date')->values(),
                    'counts' => $this->deliveryTimeline($filters)->pluck('deliveries_count')->values(),
                ],
            ],
            'delivery_by_user' => $this->deliveryByUser($filters),
            'delivery_timeline' => $this->deliveryTimeline($filters),
        ];
    }

    public function buildProjectDetail(Project $project, array $filters = []): array
    {
        $project->load(['cycle', 'closer']);

        $assignedPeopleQuery = $project->people()
            ->with(['area', 'zone', 'health'])
            ->orderBy('first_name')
            ->orderBy('last_name');

        if (! empty($filters['area_id'])) {
            $assignedPeopleQuery->where('people.area_id', $filters['area_id']);
        }

        $assignedPeople = $assignedPeopleQuery->get();

        $deliveriesQuery = AidHistory::query()
            ->with(['person.area', 'person.zone'])
            ->where('project_id', $project->id);

        if (! empty($filters['area_id'])) {
            $deliveriesQuery->whereHas('person', fn (Builder $query) => $query->where('area_id', $filters['area_id']));
        }

        $this->applyDeliveryDateFilters($deliveriesQuery, $filters);

        $deliveries = $deliveriesQuery
            ->latest('delivered_at')
            ->get();

        $assignedCount = $assignedPeople->count();
        $deliveredCount = $deliveries->pluck('person_id')->unique()->count();

        $areaBreakdown = $assignedPeople
            ->groupBy(fn ($person) => $person->area?->name ?? 'غير محدد')
            ->map(function (Collection $people, string $areaName) use ($deliveries) {
                $delivered = $deliveries
                    ->filter(fn ($delivery) => ($delivery->person?->area?->name ?? 'غير محدد') === $areaName)
                    ->pluck('person_id')
                    ->unique()
                    ->count();

                return (object) [
                    'name' => $areaName,
                    'assigned_count' => $people->count(),
                    'delivered_count' => $delivered,
                    'remaining_count' => max($people->count() - $delivered, 0),
                    'delivery_rate' => $people->count() > 0 ? round(($delivered / $people->count()) * 100, 1) : 0,
                ];
            })
            ->values();

        return [
            'summary' => [
                'assigned_beneficiaries' => $assignedCount,
                'delivered_beneficiaries' => $deliveredCount,
                'remaining_beneficiaries' => max($assignedCount - $deliveredCount, 0),
                'delivery_rate' => $assignedCount > 0 ? round(($deliveredCount / $assignedCount) * 100, 1) : 0,
            ],
            'assigned_people' => $assignedPeople,
            'deliveries' => $deliveries,
            'area_breakdown' => $areaBreakdown,
            'delivery_by_user' => $this->deliveryByUser(array_merge($filters, ['project_id' => $project->id])),
            'delivery_timeline' => $this->deliveryTimeline(array_merge($filters, ['project_id' => $project->id])),
            'charts' => [
                'areas' => [
                    'labels' => $areaBreakdown->pluck('name')->values(),
                    'assigned' => $areaBreakdown->pluck('assigned_count')->values(),
                    'delivered' => $areaBreakdown->pluck('delivered_count')->values(),
                ],
                'timeline' => [
                    'labels' => $this->deliveryTimeline(array_merge($filters, ['project_id' => $project->id]))->pluck('date')->values(),
                    'counts' => $this->deliveryTimeline(array_merge($filters, ['project_id' => $project->id]))->pluck('deliveries_count')->values(),
                ],
            ],
        ];
    }

    protected function deliveryByUser(array $filters): Collection
    {
        $query = ActivityLog::query()
            ->with('user')
            ->join('aid_history', function ($join) {
                $join->on('aid_history.id', '=', 'activity_logs.model_id')
                    ->where('activity_logs.model_type', '=', AidHistory::class);
            })
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id')
            ->where('activity_logs.action', 'aid.delivered')
            ->selectRaw('activity_logs.user_id, COUNT(DISTINCT aid_history.person_id) as beneficiaries_count, COUNT(aid_history.id) as deliveries_count');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');
        $this->applyDeliveryDateFilters($query, $filters, 'aid_history');

        return $query
            ->groupBy('activity_logs.user_id')
            ->get()
            ->map(function ($row) {
                $log = ActivityLog::with('user')->where('user_id', $row->user_id)->first();

                return (object) [
                    'user_id' => $row->user_id,
                    'user_name' => $log?->user?->name ?? 'النظام',
                    'beneficiaries_count' => (int) $row->beneficiaries_count,
                    'deliveries_count' => (int) $row->deliveries_count,
                ];
            })
            ->sortByDesc('deliveries_count')
            ->values();
    }

    protected function deliveryTimeline(array $filters): Collection
    {
        $query = AidHistory::query()
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id')
            ->selectRaw('DATE(aid_history.delivered_at) as date, COUNT(aid_history.id) as deliveries_count');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');
        $this->applyDeliveryDateFilters($query, $filters, 'aid_history');

        return $query
            ->groupBy(DB::raw('DATE(aid_history.delivered_at)'))
            ->orderBy(DB::raw('DATE(aid_history.delivered_at)'))
            ->get()
            ->map(fn ($row) => (object) [
                'date' => $row->date,
                'deliveries_count' => (int) $row->deliveries_count,
            ]);
    }

    protected function beneficiariesCount(array $filters): int
    {
        $query = Person::query();

        if (! empty($filters['area_id'])) {
            $query->where('area_id', $filters['area_id']);
        }

        return $query->count();
    }

    protected function assignedBeneficiariesCount(array $filters): int
    {
        $query = DB::table('project_person')
            ->join('projects', 'projects.id', '=', 'project_person.project_id')
            ->join('people', 'people.id', '=', 'project_person.person_id');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');

        return (int) $query->distinct('project_person.person_id')->count('project_person.person_id');
    }

    protected function deliveredBeneficiariesCount(array $filters): int
    {
        $query = DB::table('aid_history')
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');
        $this->applyDeliveryDateFilters($query, $filters, 'aid_history');

        return (int) $query->distinct('aid_history.person_id')->count('aid_history.person_id');
    }

    protected function deliveryRecordsCount(array $filters): int
    {
        $query = AidHistory::query()
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');
        $this->applyDeliveryDateFilters($query, $filters, 'aid_history');

        return (int) $query->count('aid_history.id');
    }

    protected function projectPerformance(array $filters): Builder
    {
        $query = Project::query()
            ->with(['cycle', 'closer'])
            ->withCount([
                'people as assigned_count' => function (Builder $builder) use ($filters) {
                    if (! empty($filters['area_id'])) {
                        $builder->where('people.area_id', $filters['area_id']);
                    }
                },
                'aidHistories as delivered_count' => function (Builder $builder) use ($filters) {
                    if (! empty($filters['area_id'])) {
                        $builder->whereHas('person', fn (Builder $personQuery) => $personQuery->where('area_id', $filters['area_id']));
                    }

                    if (! empty($filters['date_from'])) {
                        $builder->whereDate('delivered_at', '>=', $filters['date_from']);
                    }

                    if (! empty($filters['date_to'])) {
                        $builder->whereDate('delivered_at', '<=', $filters['date_to']);
                    }
                },
            ]);

        $this->applyProjectFilters($query, $filters);

        if (! empty($filters['area_id'])) {
            $query->where(function (Builder $builder) use ($filters) {
                $builder
                    ->whereHas('people', fn (Builder $peopleQuery) => $peopleQuery->where('people.area_id', $filters['area_id']))
                    ->orWhereHas('aidHistories.person', fn (Builder $peopleQuery) => $peopleQuery->where('people.area_id', $filters['area_id']));
            });
        }

        return $query;
    }

    protected function recentDeliveries(array $filters): Collection
    {
        $query = AidHistory::query()
            ->with(['person.area', 'project.cycle'])
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id')
            ->select('aid_history.*');

        $this->applyProjectFilters($query, $filters);
        $this->applyAreaFilter($query, $filters, 'people');
        $this->applyDeliveryDateFilters($query, $filters, 'aid_history');

        return $query
            ->latest('aid_history.delivered_at')
            ->limit(10)
            ->get();
    }

    protected function areaBreakdown(array $filters): Collection
    {
        $areas = Area::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $assignedByArea = DB::table('project_person')
            ->join('projects', 'projects.id', '=', 'project_person.project_id')
            ->join('people', 'people.id', '=', 'project_person.person_id');

        $this->applyProjectFilters($assignedByArea, $filters);

        $assignedByArea = $assignedByArea
            ->selectRaw('people.area_id, COUNT(DISTINCT project_person.person_id) as aggregate')
            ->groupBy('people.area_id')
            ->pluck('aggregate', 'people.area_id');

        $deliveredByArea = DB::table('aid_history')
            ->join('projects', 'projects.id', '=', 'aid_history.project_id')
            ->join('people', 'people.id', '=', 'aid_history.person_id');

        $this->applyProjectFilters($deliveredByArea, $filters);
        $this->applyDeliveryDateFilters($deliveredByArea, $filters, 'aid_history');

        $deliveredByArea = $deliveredByArea
            ->selectRaw('people.area_id, COUNT(DISTINCT aid_history.person_id) as aggregate')
            ->groupBy('people.area_id')
            ->pluck('aggregate', 'people.area_id');

        return $areas->map(function (Area $area) use ($assignedByArea, $deliveredByArea) {
            $assigned = (int) ($assignedByArea[$area->id] ?? 0);
            $delivered = (int) ($deliveredByArea[$area->id] ?? 0);

            return (object) [
                'name' => $area->name,
                'assigned_count' => $assigned,
                'delivered_count' => $delivered,
                'remaining_count' => max($assigned - $delivered, 0),
                'delivery_rate' => $assigned > 0 ? round(($delivered / $assigned) * 100, 1) : 0,
            ];
        })->filter(fn ($row) => $row->assigned_count > 0 || $row->delivered_count > 0)->values();
    }

    protected function applyProjectFilters(Builder|\Illuminate\Database\Query\Builder $query, array $filters): void
    {
        if (! empty($filters['project_id'])) {
            $query->where('projects.id', $filters['project_id']);
        }

        if (! empty($filters['cycle_id'])) {
            $query->where('projects.cycle_id', $filters['cycle_id']);
        }

        if (! empty($filters['project_status'])) {
            $query->where('projects.status', $filters['project_status']);
        }
    }

    protected function applyAreaFilter(Builder|\Illuminate\Database\Query\Builder $query, array $filters, string $peopleTable = 'people'): void
    {
        if (! empty($filters['area_id'])) {
            $query->where("{$peopleTable}.area_id", $filters['area_id']);
        }
    }

    protected function applyDeliveryDateFilters(Builder|\Illuminate\Database\Query\Builder $query, array $filters, string $table = 'aid_history'): void
    {
        if (! empty($filters['date_from'])) {
            $query->whereDate("{$table}.delivered_at", '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate("{$table}.delivered_at", '<=', $filters['date_to']);
        }
    }
}
