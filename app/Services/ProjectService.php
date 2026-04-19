<?php

namespace App\Services;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Support\Facades\DB;

/**
 * Service for Project business logic
 */
class ProjectService
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepo
    ) {}

    /**
     * Validate project data
     *
     * @param array $data
     * @return array ['valid' => bool, 'errors' => array]
     */
    public function validate(array $data): array
    {
        $errors = [];

        // Validate beneficiaries distribution
        if (isset($data['beneficiaries_number_for_area']) && is_array($data['beneficiaries_number_for_area'])) {
            $sum = array_sum($data['beneficiaries_number_for_area']);
            $total = $data['beneficiaries_number'] ?? 0;

            if ($sum > $total) {
                $errors[] = 'يجب أن يكون مجموع المستفيدين في كافة المناطق أقل من أو يساوي إجمالي عدد المستفيدين.';
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Create a new project
     *
     * @param array $data
     * @return Project|null
     */
    public function create(array $data): ?Project
    {
        $validation = $this->validate($data);
        if (!$validation['valid']) {
            Session::flash('error', $validation['errors'][0]);
            return null;
        }

        return $this->projectRepo->create($data);
    }

    /**
     * Update an existing project
     *
     * @param int $projectId
     * @param array $data
     * @return bool
     */
    public function update(int $projectId, array $data): bool
    {
        $validation = $this->validate($data);
        if (!$validation['valid']) {
            Session::flash('error', $validation['errors'][0]);
            return false;
        }

        return $this->projectRepo->update($projectId, $data);
    }

    /**
     * Add persons to a project
     *
     * @param int $projectId
     * @param array $personIds
     * @return bool
     */
    public function addPersonstoProject(int $projectId, array $personIds): bool
    {
        return $this->projectRepo->addPersons($projectId, $personIds);
    }

    /**
     * Get projects by cycle
     *
     * @param int $cycleId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getProjectsByCycle(int $cycleId)
    {
        return $this->projectRepo->getByCycle($cycleId);
    }

    /**
     * Get project with persons
     *
     * @param int $projectId
     * @param int|null $areaId
     * @return Project|null
     */
    public function getProjectWithPersons(int $projectId, ?int $areaId = null): ?Project
    {
        return $this->projectRepo->getWithPersons($projectId, $areaId);
    }
}
