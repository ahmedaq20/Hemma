<?php

namespace App\Services;

use App\Models\Family;
use Illuminate\Support\Facades\DB;

class FamilyService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function store(array $data): Family
    {
        return DB::transaction(function () use ($data) {
            $family = Family::create([
                'family_number' => $data['family_number'],
                'head_person_id' => $data['head_person_id'],
            ]);

            foreach ($data['members'] ?? [] as $member) {
                if (! filled($member['first_name'] ?? null) && ! filled($member['id_number'] ?? null)) {
                    continue;
                }

                $family->members()->create([
                    'beneficiary_id' => $data['head_person_id'],
                    'id_number' => $member['id_number'] ?? null,
                    'first_name' => $member['first_name'] ?? null,
                    'second_name' => $member['second_name'] ?? null,
                    'third_name' => $member['third_name'] ?? null,
                    'last_name' => $member['last_name'] ?? null,
                    'relation' => $member['relation'],
                ]);
            }

            $this->activityLog->log('family.created', $family, null, $family->load('members')->toArray());

            return $family->load(['headPerson', 'members']);
        });
    }
}
