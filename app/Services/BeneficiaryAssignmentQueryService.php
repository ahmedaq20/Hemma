<?php

namespace App\Services;

use App\Models\Person;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;

class BeneficiaryAssignmentQueryService
{
    public function build(Project $project, array $filters = [], bool $excludeAssigned = true): Builder
    {
        $query = Person::query()
            ->with(['area', 'zone', 'health'])
            ->withCount('familyMembers');

        if ($excludeAssigned) {
            $query->whereDoesntHave('projects', fn (Builder $projectQuery) => $projectQuery->whereKey($project->id));
        }

        $this->applyFilters($query, $filters);

        return $query->orderBy('first_name')->orderBy('last_name');
    }

    public function applyFilters(Builder $query, array $filters = []): void
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $childrenAge = $this->normalizePositiveInteger($filters['children_under_age'] ?? null);
        $childrenCount = $this->normalizePositiveInteger($filters['children_min_count'] ?? null) ?? 1;
        $seniorAge = $this->normalizePositiveInteger($filters['senior_age'] ?? null);

        $query
            ->when($search !== '', function (Builder $builder) use ($search) {
                $builder->where(function (Builder $nested) use ($search) {
                    $nested
                        ->where('id_number', 'like', '%'.$search.'%')
                        ->orWhere('first_name', 'like', '%'.$search.'%')
                        ->orWhere('second_name', 'like', '%'.$search.'%')
                        ->orWhere('third_name', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%');
                });
            })
            ->when(filled($filters['area_id'] ?? null), fn (Builder $builder) => $builder->where('area_id', $filters['area_id']))
            ->when(filled($filters['zone_id'] ?? null), fn (Builder $builder) => $builder->where('zone_id', $filters['zone_id']))
            ->when(filled($filters['marital_status'] ?? null), fn (Builder $builder) => $builder->where('marital_status', $filters['marital_status']))
            ->when(filled($filters['gender'] ?? null), fn (Builder $builder) => $builder->where('gender', $filters['gender']))
            ->when(filled($filters['status'] ?? null), fn (Builder $builder) => $builder->where('status', $filters['status']))
            ->when(filled($filters['health_status'] ?? null), function (Builder $builder) use ($filters) {
                $builder->whereHas('health', fn (Builder $healthQuery) => $healthQuery->where('health_status', $filters['health_status']));
            })
            ->when(filled($filters['damage_type'] ?? null), function (Builder $builder) use ($filters) {
                $builder->whereHas('health', fn (Builder $healthQuery) => $healthQuery->where('damage_type', $filters['damage_type']));
            });

        if ($childrenAge) {
            $dateThreshold = now()->subYears($childrenAge)->toDateString();

            $query->whereHas(
                'familyMembers',
                fn (Builder $memberQuery) => $memberQuery
                    ->whereIn('relation', ['son', 'daughter'])
                    ->whereNotNull('date_of_birth')
                    ->whereDate('date_of_birth', '>=', $dateThreshold),
                '>=',
                $childrenCount
            );
        }

        if ($seniorAge) {
            $seniorThreshold = now()->subYears($seniorAge)->toDateString();

            $query->where(function (Builder $builder) use ($seniorThreshold) {
                $builder
                    ->whereDate('date_of_birth', '<=', $seniorThreshold)
                    ->orWhereHas('familyMembers', fn (Builder $memberQuery) => $memberQuery
                        ->whereNotNull('date_of_birth')
                        ->whereDate('date_of_birth', '<=', $seniorThreshold));
            });
        }
    }

    private function normalizePositiveInteger(mixed $value): ?int
    {
        if (! is_numeric($value)) {
            return null;
        }

        $normalized = (int) $value;

        return $normalized > 0 ? $normalized : null;
    }
}
