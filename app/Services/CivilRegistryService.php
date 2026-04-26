<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Service for interacting with Civil Registry (sgaza) database
 *
 * This service centralizes all external database calls to sgaza and gov tables
 */
class CivilRegistryService
{
    /**
     * Lookup person in civil registry by ID number
     *
     * @param string $idNumber
     * @return object|null
     */
    public function lookup(string $idNumber): ?object
    {
        try {
            $person = DB::select("SELECT * FROM sgaza WHERE id = ?", [$idNumber]);

            if (empty($person)) {
                Log::warning('Civil registry lookup failed - person not found', [
                    'id_number' => $idNumber
                ]);
                return null;
            }

            return $person[0];
        } catch (\Exception $e) {
            Log::error('Civil registry lookup error', [
                'id_number' => $idNumber,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get person's address from gov table
     *
     * @param int $govId
     * @param string|null $live
     * @return string
     */
    public function getAddress(int $govId, ?string $live = null): string
    {
        try {
            $govName = DB::table('gov')->where('id_gov', $govId)->value('name_gov');

            return trim(($govName ?? '') . ' - ' . ($live ?? ''));
        } catch (\Exception $e) {
            Log::error('Failed to get address from gov table', [
                'gov_id' => $govId,
                'error' => $e->getMessage()
            ]);

            return '';
        }
    }

    /**
     * Build full name from civil registry record
     *
     * @param object $person
     * @return string
     */
    public function getFullName(object $person): string
    {
        return trim("{$person->fname} {$person->sname} {$person->gname} {$person->lname}");
    }

    /**
     * Check if an ID number is registered as a wife in the local database
     *
     * @param string $idNumber
     * @return bool
     */
    public function isRegisteredAsWife(string $idNumber): bool
    {
        try {
            return DB::table('people')
                ->where(function ($query) use ($idNumber) {
                    $query->where('wife_id_number', $idNumber)
                        ->orWhere('wife_id_number2', $idNumber)
                        ->orWhere('wife_id_number3', $idNumber)
                        ->orWhere('wife_id_number4', $idNumber);
                })
                ->exists();
        } catch (\Exception $e) {
            Log::error('Error checking wife registration', [
                'id_number' => $idNumber,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Validate wife ID number exists in civil registry
     *
     * @param string|null $wifeIdNumber
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public function validateWifeId(?string $wifeIdNumber): array
    {
        if (empty($wifeIdNumber)) {
            return ['valid' => true, 'error' => null];
        }

        $wife = $this->lookup($wifeIdNumber);

        if (!$wife) {
            return [
                'valid' => false,
                'error' => 'رقم هوية الزوجة المدخل غير صحيح'
            ];
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Extract civil registry data for person creation
     *
     * @param string $idNumber
     * @return array|null ['civil_data' => array, 'address' => string] or null if not found
     */
    public function extractPersonData(string $idNumber): ?array
    {
        $person = $this->lookup($idNumber);

        if (!$person) {
            return null;
        }

        return [
            'civil_data' => [
                'f_name' => $person->fname,
                's_name' => $person->sname,
                'g_name' => $person->gname,
                'l_name' => $person->lname,
            ],
            'address' => $this->getAddress($person->gov_id, $person->live),
        ];
    }
}
