<?php

namespace App\Repositories\Contracts;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface extends RepositoryInterface
{
    /**
     * Get projects by cycle
     */
    public function getByCycle(int $cycleId): Collection;

    /**
     * Get projects with beneficiaries count
     */
    public function getWithBeneficiariesCount(): Collection;

    /**
     * Get project with persons relationship
     */
    public function getWithPersons(int $projectId, ?int $areaId = null): ?Project;

    /**
     * Add persons to project
     */
    public function addPersons(int $projectId, array $personIds): bool;

    /**
     * Get persons not in project
     */
    public function getPersonsNotInProject(int $projectId, ?int $areaId = null): Collection;
}
