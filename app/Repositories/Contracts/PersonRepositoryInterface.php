<?php

namespace App\Repositories\Contracts;

use App\Models\Person;
use Illuminate\Database\Eloquent\Collection;

interface PersonRepositoryInterface extends RepositoryInterface
{
    /**
     * Get persons by area
     */
    public function getByArea(int $areaId, array $columns = ['*']): Collection;

    /**
     * Get persons by status
     */
    public function getByStatus(string $status, ?int $areaId = null): Collection;

    /**
     * Get persons by health status
     */
    public function getByHealthStatus(string $healthStatus, ?int $areaId = null): Collection;

    /**
     * Get incomplete data persons
     */
    public function getIncompleteData(?int $areaId = null): Collection;

    /**
     * Check if ID number exists
     */
    public function idNumberExists(string $idNumber): bool;

    /**
     * Check if phone exists
     */
    public function phoneExists(string $phone): bool;

    /**
     * Check if ID is registered as wife in any record
     */
    public function isRegisteredAsWife(string $idNumber): bool;

    /**
     * Get persons with area relationship
     */
    public function getAllWithArea(?int $areaId = null): Collection;

    /**
     * Search persons by ID number
     */
    public function searchByIdNumber(string $idNumber): ?Person;
}
