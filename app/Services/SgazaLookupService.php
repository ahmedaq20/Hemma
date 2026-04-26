<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SgazaLookupService
{
    public function findByIdentityNumber(string $idNumber): ?array
    {
        $normalizedId = preg_replace('/\D+/', '', $idNumber) ?: $idNumber;
        $cacheKey = 'sgaza:v2:lookup:'.$normalizedId;
        $ttl = now()->addMinutes((int) config('massar.sgaza.cache_ttl_minutes', 60));

        return Cache::remember($cacheKey, $ttl, function () use ($normalizedId) {
            $peopleTable = config('massar.sgaza.tables.people', 'sgaza');
            $govTable = config('massar.sgaza.tables.gov', 'gov');
            $regTable = config('massar.sgaza.tables.reg', 'reg');

            $query = DB::connection(config('massar.sgaza.connection'))
                ->table($peopleTable.' as sgaza')
                ->leftJoin($govTable.' as gov', 'sgaza.gov_id', '=', 'gov.id_gov')
                ->leftJoin($regTable.' as reg', 'sgaza.reg_id', '=', 'reg.id_reg')
                ->select([
                    'sgaza.id',
                    'sgaza.fname',
                    'sgaza.sname',
                    'sgaza.gname',
                    'sgaza.lname',
                    'sgaza.mother',
                    'sgaza.gender',
                    'sgaza.dob',
                    'sgaza.live',
                    'sgaza.gov_id',
                    'sgaza.reg_id',
                    'gov.name_gov',
                    'reg.name_reg',
                ]);

            $record = (clone $query)
                ->where('sgaza.id', $normalizedId)
                ->first();

            if (! $record) {
                $record = (clone $query)
                    ->where('sgaza.CI_PERSONAL_CD', $normalizedId)
                    ->first();
            }

            if (! $record) {
                return null;
            }

            $gender = $this->mapGender($record->gender);
            $housingAddress = collect([
                $record->name_gov,
                $record->name_reg,
                $record->live,
            ])->filter(fn ($value) => filled($value))->implode(' - ');

            return [
                'id' => $record->id,
                'first_name' => $record->fname,
                'second_name' => $record->sname,
                'third_name' => $record->gname,
                'last_name' => $record->lname,
                'mother_name' => $record->mother,
                'gender' => $gender,
                'date_of_birth' => $record->dob,
                'origin_gov_id' => $record->gov_id,
                'origin_gov_name' => $record->name_gov,
                'origin_reg_id' => $record->reg_id,
                'origin_reg_name' => $record->name_reg,
                'housing_address' => $housingAddress,
                'full_name' => trim(implode(' ', array_filter([
                    $record->fname,
                    $record->sname,
                    $record->gname,
                    $record->lname,
                ]))),
            ];
        });
    }

    private function mapGender(mixed $gender): ?string
    {
        return match ((string) $gender) {
            '1' => 'ذكر',
            '2' => 'أنثى',
            default => null,
        };
    }
}
