<?php

namespace App\Services;

use App\Models\Person;
use App\Repositories\Contracts\PersonRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Service for Person/Beneficiary business logic
 *
 * Centralizes all person-related operations including:
 * - Validation
 * - Creation
 * - Updates
 * - Status management
 */
class PersonService
{
    public function __construct(
        private PersonRepositoryInterface $personRepo,
        private CivilRegistryService $civilRegistry
    ) {}

    /**
     * Validate person data before creation
     *
     * @param array $data
     * @return array ['valid' => bool, 'errors' => array]
     */
    public function validateForCreation(array $data): array
    {
        $errors = [];

        // Check if ID number exists in civil registry
        $civilData = $this->civilRegistry->extractPersonData($data['id_number']);
        if (!$civilData) {
            $errors[] = 'رقم الهوية المدخل غير صحيح';
        }

        // Check if ID number already exists
        if ($this->personRepo->idNumberExists($data['id_number'])) {
            $errors[] = 'هذا المستفيد موجود مسبقاً';
        }

        // Check if phone already exists
        if (!empty($data['phone']) && $this->personRepo->phoneExists($data['phone'])) {
            $errors[] = 'رقم الجوال متكرر';
        }

        // Check if ID is registered as wife
        if ($this->civilRegistry->isRegisteredAsWife($data['id_number'])) {
            $errors[] = 'رقم الهوية هذا مضاف كزوجة لمستفيد مسجل لدينا';
        }

        // Validate wife ID for married status
        if ($data['social_status'] === 'married' && empty($data['wife_id_number'])) {
            $errors[] = 'ادخل رقم هوية الزوجة';
        }

        // Validate wife ID exists in civil registry
        if (!empty($data['wife_id_number'])) {
            $wifeValidation = $this->civilRegistry->validateWifeId($data['wife_id_number']);
            if (!$wifeValidation['valid']) {
                $errors[] = $wifeValidation['error'];
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Create a new person record
     *
     * @param array $data
     * @param int $userId
     * @return Person|null
     */
    public function create(array $data, int $userId): ?Person
    {
        // Validate first
        $validation = $this->validateForCreation($data);
        if (!$validation['valid']) {
            Session::flash('error', $validation['errors'][0]);
            Session::flash('reload_js', true);
            return null;
        }

        return DB::transaction(function () use ($data, $userId) {
            // Get civil registry data
            $civilData = $this->civilRegistry->extractPersonData($data['id_number']);

            // Create person
            return $this->personRepo->create([
                'id_number' => $data['id_number'],
                'f_name' => $civilData['civil_data']['f_name'],
                's_name' => $civilData['civil_data']['s_name'],
                'g_name' => $civilData['civil_data']['g_name'],
                'l_name' => $civilData['civil_data']['l_name'],
                'wife_id_number' => $data['wife_id_number'] ?? null,
                'wife_id_number2' => $data['wife_id_number2'] ?? null,
                'wife_id_number3' => $data['wife_id_number3'] ?? null,
                'wife_id_number4' => $data['wife_id_number4'] ?? null,
                'family_number' => $data['family_number'],
                'number_of_children_0_2' => $data['number_of_children_0_2'],
                'number_of_children_2_6' => $data['number_of_children_2_6'],
                'number_of_children_6_18' => $data['number_of_children_6_18'],
                'older_number' => $data['older_number'],
                'address' => $civilData['address'],
                'phone' => $data['phone'],
                'phone2' => $data['phone2'] ?? null,
                'area_id' => $data['area_id'],
                'class' => 'A',
                'status' => 'not-approved',
                'social_status' => $data['social_status'],
                'health_status' => $data['health_status'],
                'created_by' => $userId,
                'male_number' => $data['male_number'],
                'female_number' => $data['female_number'],
                'zone' => $data['zone'],
                'damage_type' => $data['damage_type'],
            ]);
        });
    }

    /**
     * Update an existing person record
     *
     * @param int $personId
     * @param array $data
     * @return bool
     */
    public function update(int $personId, array $data): bool
    {
        // Validate wife ID if provided
        if (!empty($data['wife_id_number'])) {
            $wifeValidation = $this->civilRegistry->validateWifeId($data['wife_id_number']);
            if (!$wifeValidation['valid']) {
                Session::flash('error', $wifeValidation['error']);
                Session::flash('reload_js', true);
                return false;
            }
        }

        // Validate wife required for married
        if ($data['social_status'] === 'married' && empty($data['wife_id_number'])) {
            Session::flash('error', 'ادخل رقم هوية الزوجة');
            Session::flash('reload_js', true);
            return false;
        }

        return $this->personRepo->update($personId, $data);
    }

    /**
     * Get dashboard statistics
     *
     * @param int|null $areaId
     * @return array
     */
    public function getDashboardStats(?int $areaId = null): array
    {
        if ($areaId === null) {
            // Admin view - all areas
            return [
                'total' => $this->personRepo->all()->count(),
                'approved' => $this->personRepo->getByStatus('approved')->count(),
                'patients' => $this->personRepo->getByHealthStatus('good')->count(),
                'incomplete' => $this->personRepo->getIncompleteData()->count(),
            ];
        }

        // Area-specific view
        return [
            'total' => $this->personRepo->getByArea($areaId)->count(),
            'approved' => $this->personRepo->getByStatus('approved', $areaId)->count(),
            'patients' => $this->personRepo->getByHealthStatus('good', $areaId)->count(),
            'incomplete' => $this->personRepo->getIncompleteData($areaId)->count(),
        ];
    }

    /**
     * Approve a person record
     *
     * @param int $personId
     * @return bool
     */
    public function approve(int $personId): bool
    {
        return $this->personRepo->update($personId, ['status' => 'approved']);
    }

    /**
     * Get all persons with area relationship
     *
     * @param int|null $areaId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithArea(?int $areaId = null)
    {
        return $this->personRepo->getAllWithArea($areaId);
    }
}
