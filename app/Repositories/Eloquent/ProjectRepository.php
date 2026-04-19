<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository extends BaseRepository implements ProjectRepositoryInterface
{
    /**
     * ProjectRepository constructor
     */
    public function __construct(Project $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function getByCycle(int $cycleId): Collection
    {
        return $this->model->where('cycle_id', $cycleId)->get();
    }

    /**
     * @inheritDoc
     */
    public function getWithBeneficiariesCount(): Collection
    {
        return $this->model->withCount('persons')->get();
    }

    /**
     * @inheritDoc
     */
    public function getWithPersons(int $projectId, ?int $areaId = null): ?Project
    {
        $query = $this->model->with('persons');

        if ($areaId !== null) {
            $query->whereHas('persons', function ($q) use ($areaId) {
                $q->where('area_id', $areaId);
            });
        }

        return $query->find($projectId);
    }

    /**
     * @inheritDoc
     */
    public function addPersons(int $projectId, array $personIds): bool
    {
        $project = $this->findOrFail($projectId);

        $syncData = [];
        foreach ($personIds as $personId) {
            $syncData[$personId] = ['created_at' => now(), 'updated_at' => now()];
        }

        $project->persons()->syncWithoutDetaching($syncData);

        return true;
    }

    /**
     * @inheritDoc
     */
    public function getPersonsNotInProject(int $projectId, ?int $areaId = null): Collection
    {
        $query = \App\Models\Person::whereDoesntHave('projects', function ($q) use ($projectId) {
            $q->where('project_id', $projectId);
        });

        if ($areaId !== null) {
            $query->where('area_id', $areaId);
        }

        return $query->get();
    }
}
