<?php

namespace App\Services;

use App\Enums\PersonStatus;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\Person;
use App\Models\PersonHealth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PersonService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function store(array $data): Person
    {
        return DB::transaction(function () use ($data) {
            $person = Person::create(Arr::except($data, ['health_status', 'damage_type', 'family_members']));

            PersonHealth::updateOrCreate(
                ['person_id' => $person->id],
                [
                    'health_status' => $data['health_status'] ?? null,
                    'damage_type' => $data['damage_type'] ?? null,
                ]
            );

            $this->syncFamily($person, $data);

            $this->activityLog->log('person.created', $person, null, $person->fresh()->toArray());

            return $person->fresh(['area', 'zone', 'health']);
        });
    }

    public function update(Person $person, array $data): Person
    {
        return DB::transaction(function () use ($person, $data) {
            $old = $person->toArray();

            $person->update(Arr::except($data, ['health_status', 'damage_type', 'family_members']));

            PersonHealth::updateOrCreate(
                ['person_id' => $person->id],
                [
                    'health_status' => $data['health_status'] ?? null,
                    'damage_type' => $data['damage_type'] ?? null,
                ]
            );

            $this->syncFamily($person, $data);

            $this->activityLog->log('person.updated', $person, $old, $person->fresh()->toArray());

            return $person->fresh(['area', 'zone', 'health']);
        });
    }

    public function approve(Person $person, bool $approved): Person
    {
        $old = $person->toArray();
        $person->update([
            'status' => $approved ? PersonStatus::Approved : PersonStatus::NotApproved,
        ]);

        $this->activityLog->log('person.approved', $person, $old, $person->toArray());

        return $person;
    }

    private function syncFamily(Person $person, array $data): void
    {
        $familyMembers = collect($data['family_members'] ?? [])
            ->filter(fn ($member) => filled($member['first_name'] ?? null) || filled($member['id_number'] ?? null))
            ->values();

        if ($familyMembers->isEmpty()) {
            return;
        }

        $family = Family::firstOrCreate(
            ['head_person_id' => $person->id],
            ['family_number' => 'FAM-'.$person->id.'-'.Str::upper(Str::random(5))]
        );

        $family->members()->delete();

        foreach ($familyMembers as $member) {
            $family->members()->create([
                'beneficiary_id' => $person->id,
                'id_number' => $member['id_number'] ?? null,
                'first_name' => $member['first_name'] ?? null,
                'second_name' => $member['second_name'] ?? null,
                'third_name' => $member['third_name'] ?? null,
                'last_name' => $member['last_name'] ?? null,
                'mother_name' => $member['mother_name'] ?? null,
                'relation' => $member['relationship'] ?? $member['relation'] ?? 'other',
                'gender' => $member['gender'] ?? null,
                'date_of_birth' => $member['date_of_birth'] ?? null,
                'marital_status' => $member['marital_status'] ?? null,
                'health_status' => $member['health_status'] ?? null,
                'damage_type' => $member['damage_type'] ?? null,
                'housing_address' => $member['housing_address'] ?? null,
                'origin_gov_name' => $member['origin_gov_name'] ?? null,
                'origin_reg_name' => $member['origin_reg_name'] ?? null,
                'is_sgaza_matched' => (bool) ($member['is_sgaza_matched'] ?? false),
                'sgaza_synced_at' => ! empty($member['is_sgaza_matched']) ? now() : null,
            ]);
        }
    }
}
