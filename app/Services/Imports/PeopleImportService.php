<?php

namespace App\Services\Imports;

use App\Models\Area;
use App\Models\Person;
use App\Models\Zone;
use App\Services\PersonService;
use App\Services\SgazaLookupService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PeopleImportService
{
    public function __construct(
        private readonly PersonService $personService,
        private readonly SgazaLookupService $sgazaLookupService
    ) {}

    /**
     * @return array<string, string>
     */
    public function fields(): array
    {
        return [
            'id_number' => 'رقم الهوية',
            'full_name' => 'الاسم الكامل - تقسيم تلقائي',
            'first_name' => 'الاسم الأول',
            'second_name' => 'الاسم الثاني',
            'third_name' => 'الاسم الثالث',
            'last_name' => 'اسم العائلة',
            'mother_name' => 'اسم الأم',
            'phone' => 'رقم الهاتف للتواصل',
            'gender' => 'الجنس',
            'marital_status' => 'الحالة الاجتماعية',
            'displacement_place' => 'مكان النزوح',
            'housing_address' => 'عنوان السكن قبل النزوح',
            'origin_gov_id' => 'معرف المحافظة الأصلية',
            'origin_gov_name' => 'المحافظة الأصلية',
            'origin_reg_id' => 'معرف المنطقة الأصلية',
            'origin_reg_name' => 'المنطقة الأصلية',
            'date_of_birth' => 'تاريخ الميلاد',
            'status' => 'حالة الاعتماد',
            'area_id' => 'معرف المنطقة الحالية',
            'area_name' => 'اسم المنطقة الحالية',
            'zone_id' => 'معرف الحي الحالي',
            'zone_name' => 'اسم الحي الحالي',
            'health_status' => 'الوضع الصحي',
            'damage_type' => 'نوع الضرر',
            'wife_1_id_number' => 'رقم هوية الزوجة الأولى',
            'wife_1_full_name' => 'اسم الزوجة الأولى - تقسيم تلقائي',
            'wife_2_id_number' => 'رقم هوية الزوجة الثانية',
            'wife_2_full_name' => 'اسم الزوجة الثانية - تقسيم تلقائي',
            'wife_3_id_number' => 'رقم هوية الزوجة الثالثة',
            'wife_3_full_name' => 'اسم الزوجة الثالثة - تقسيم تلقائي',
            'wife_4_id_number' => 'رقم هوية الزوجة الرابعة',
            'wife_4_full_name' => 'اسم الزوجة الرابعة - تقسيم تلقائي',
            'wife_id_number' => 'رقم هوية الزوجة - قديم',
            'wife_full_name' => 'اسم الزوجة - قديم',
        ];
    }

    /**
     * @param array<int, string> $headers
     * @return array<string, int|null>
     */
    public function suggestMapping(array $headers): array
    {
        $mapping = [];

        foreach ($headers as $index => $header) {
            $field = $this->fieldForHeader($header);
            if ($field && ! array_key_exists($field, $mapping)) {
                $mapping[$field] = $index;
            }
        }

        return $mapping;
    }

    /**
     * @param array<int, array<int, string|null>> $rows
     * @param array<string, mixed> $mapping
     * @return array{rows: array<int, array<string, mixed>>, valid_count: int, invalid_count: int, duplicate_count: int}
     */
    public function preview(array $rows, array $mapping, array $fixedLocation = [], bool $createMissingLocations = false, int $limit = 50): array
    {
        $normalizedMapping = $this->normalizeMapping($mapping);
        $previewRows = [];
        $validCount = 0;
        $invalidCount = 0;
        $duplicateCount = 0;
        $seenIds = [];

        foreach ($rows as $index => $row) {
            $built = $this->buildData($row, $normalizedMapping, $fixedLocation, $createMissingLocations, false);
            $idNumber = $built['data']['id_number'] ?? null;

            if ($idNumber && isset($seenIds[$idNumber])) {
                $built['errors'][] = 'رقم الهوية مكرر داخل الملف.';
            }
            if ($idNumber) {
                $seenIds[$idNumber] = true;
            }

            if ($idNumber && Person::where('id_number', $idNumber)->exists()) {
                $built['errors'][] = 'رقم الهوية موجود مسبقاً في النظام.';
                $duplicateCount++;
            }

            $isValid = empty($built['errors']);
            $isValid ? $validCount++ : $invalidCount++;

            if (count($previewRows) < $limit) {
                $previewRows[] = [
                    'row_number' => $index + 2,
                    'data' => $built['data'],
                    'display_name' => trim(implode(' ', array_filter([
                        $built['data']['first_name'] ?? null,
                        $built['data']['second_name'] ?? null,
                        $built['data']['third_name'] ?? null,
                        $built['data']['last_name'] ?? null,
                    ]))),
                    'errors' => $built['errors'],
                    'is_valid' => $isValid,
                ];
            }
        }

        return [
            'rows' => $previewRows,
            'valid_count' => $validCount,
            'invalid_count' => $invalidCount,
            'duplicate_count' => $duplicateCount,
        ];
    }

    /**
     * @param array<int, array<int, string|null>> $rows
     * @param array<string, mixed> $mapping
     * @return array{total_count: int, created_count: int, skipped_count: int, failed_count: int, errors: array<int, string>, error_rows: array<int, array<string, mixed>>}
     */
    public function import(array $rows, array $mapping, array $fixedLocation = [], bool $createMissingLocations = false): array
    {
        $normalizedMapping = $this->normalizeMapping($mapping);
        $total = count($rows);
        $created = 0;
        $skipped = 0;
        $failed = 0;
        $errors = [];
        $errorRows = [];
        $seenIds = [];

        DB::transaction(function () use ($rows, $normalizedMapping, $fixedLocation, $createMissingLocations, &$created, &$skipped, &$failed, &$errors, &$errorRows, &$seenIds): void {
            foreach ($rows as $index => $row) {
                $built = $this->buildData($row, $normalizedMapping, $fixedLocation, $createMissingLocations, true);
                $idNumber = $built['data']['id_number'] ?? null;
                $rowNumber = $index + 2;

                if ($idNumber && isset($seenIds[$idNumber])) {
                    $built['errors'][] = 'رقم الهوية مكرر داخل الملف.';
                }
                if ($idNumber) {
                    $seenIds[$idNumber] = true;
                }

                if ($idNumber && Person::where('id_number', $idNumber)->exists()) {
                    $skipped++;
                    $message = 'رقم الهوية موجود مسبقاً.';
                    $errors[] = "السطر {$rowNumber}: {$message}";
                    $errorRows[] = $this->errorRow($rowNumber, $idNumber, $message, 'متخطى');

                    continue;
                }

                if ($built['errors'] !== []) {
                    $failed++;
                    $message = implode('، ', $built['errors']);
                    $errors[] = "السطر {$rowNumber}: {$message}";
                    $errorRows[] = $this->errorRow($rowNumber, $idNumber, $message, 'خطأ');

                    continue;
                }

                $this->personService->store($built['data']);
                $created++;
            }
        });

        return [
            'total_count' => $total,
            'created_count' => $created,
            'skipped_count' => $skipped,
            'failed_count' => $failed,
            'errors' => array_slice($errors, 0, 25),
            'error_rows' => $errorRows,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function errorRow(int $rowNumber, mixed $idNumber, string $message, string $status): array
    {
        return [
            'row_number' => $rowNumber,
            'id_number' => $idNumber ?: 'غير متوفر',
            'status' => $status,
            'message' => $message,
        ];
    }

    /**
     * @param array<int, string|null> $row
     * @param array<string, int> $mapping
     * @return array{data: array<string, mixed>, errors: array<int, string>}
     */
    private function buildData(array $row, array $mapping, array $fixedLocation, bool $createMissingLocations, bool $persistLocations): array
    {
        $data = [];
        $errors = [];

        foreach ($mapping as $field => $index) {
            $value = $this->cleanValue($row[$index] ?? null);
            if ($value !== null) {
                $data[$field] = $value;
            }
        }

        if (! empty($data['full_name'])) {
            $parts = preg_split('/\s+/u', trim((string) $data['full_name'])) ?: [];
            $data['first_name'] ??= $parts[0] ?? null;
            $data['second_name'] ??= $parts[1] ?? null;
            $data['third_name'] ??= $parts[2] ?? null;
            $data['last_name'] ??= count($parts) > 3 ? implode(' ', array_slice($parts, 3)) : ($parts[3] ?? null);
            unset($data['full_name']);
        }

        if (isset($data['id_number'])) {
            $data['id_number'] = $this->digits($data['id_number']);
        }

        if (isset($data['phone'])) {
            $data['phone'] = $this->normalizePhone($data['phone']);
        }

        $wives = $this->extractWivesData($data);
        $this->applySgazaData($data);
        $familyMembers = [];
        foreach ($wives as $wife) {
            $this->applySgazaData($wife);
            $wife['gender'] = $this->normalizeGender($wife['gender'] ?? null);
            $wife['date_of_birth'] = $this->normalizeDate($wife['date_of_birth'] ?? null);
            $familyMembers[] = $wife + [
                'relationship' => 'wife',
                'marital_status' => 'married',
            ];
        }

        if ($familyMembers !== []) {
            $data['family_members'] = $familyMembers;
        }

        if (! empty($fixedLocation['area_id'])) {
            $data['area_id'] = $fixedLocation['area_id'];
            unset($data['area_name']);
        }

        if (! empty($fixedLocation['zone_id'])) {
            $data['zone_id'] = $fixedLocation['zone_id'];
            unset($data['zone_name']);
        }

        $data['gender'] = $this->normalizeGender($data['gender'] ?? null);
        $data['marital_status'] = $this->normalizeConfigValue($data['marital_status'] ?? null, 'massar.marital_status_labels');
        $data['health_status'] = $this->normalizeConfigValue($data['health_status'] ?? null, 'massar.health_status_labels');
        $data['damage_type'] = $this->normalizeConfigValue($data['damage_type'] ?? null, 'massar.damage_type_labels');
        $data['status'] = $this->normalizeStatus($data['status'] ?? null);
        $data['date_of_birth'] = $this->normalizeDate($data['date_of_birth'] ?? null);

        $area = $this->resolveArea($data, $createMissingLocations, $persistLocations);
        if ($area) {
            $data['area_id'] = $area->id;
        }

        $zone = $this->resolveZone($data, $area, $createMissingLocations, $persistLocations);
        if ($zone) {
            $data['zone_id'] = $zone->id;
            $data['area_id'] ??= $zone->area_id;
        }

        $canCreateAreaFromName = $createMissingLocations && filled($data['area_name'] ?? null);
        $canCreateZoneFromName = $createMissingLocations && filled($data['zone_name'] ?? null) && ($area || $canCreateAreaFromName);

        $validator = Validator::make($data, [
            'id_number' => ['required', 'digits:9'],
            'first_name' => ['required', 'string', 'max:255'],
            'second_name' => ['nullable', 'string', 'max:255'],
            'third_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[+\d\s\-().]+$/'],
            'gender' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'displacement_place' => ['nullable', 'string', 'max:255'],
            'housing_address' => ['nullable', 'string', 'max:255'],
            'origin_gov_name' => ['nullable', 'string', 'max:255'],
            'origin_gov_id' => ['nullable', 'integer'],
            'origin_reg_name' => ['nullable', 'string', 'max:255'],
            'origin_reg_id' => ['nullable', 'integer'],
            'date_of_birth' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['approved', 'not-approved'])],
            'area_id' => [$canCreateAreaFromName ? 'nullable' : 'required', 'exists:areas,id'],
            'zone_id' => [$canCreateZoneFromName ? 'nullable' : 'required', 'exists:zones,id'],
            'health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'family_members' => ['nullable', 'array'],
            'family_members.*.id_number' => ['nullable', 'digits:9'],
            'family_members.*.first_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.second_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.third_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.last_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.mother_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.relationship' => ['required_with:family_members.*.id_number,family_members.*.first_name', Rule::in(config('massar.family_relationships'))],
            'family_members.*.gender' => ['nullable', 'string', 'max:50'],
            'family_members.*.date_of_birth' => ['nullable', 'date'],
            'family_members.*.marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'family_members.*.housing_address' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_gov_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_reg_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.is_sgaza_matched' => ['nullable', 'boolean'],
        ], $this->validationMessages(), $this->validationAttributes());

        if ($validator->fails()) {
            $errors = array_merge($errors, $validator->errors()->all());
        }

        $data['status'] ??= 'not-approved';
        $data['is_sgaza_matched'] ??= false;

        foreach (['area_name', 'zone_name'] as $virtualField) {
            unset($data[$virtualField]);
        }

        return [
            'data' => Arr::only($data, [
                'id_number',
                'first_name',
                'second_name',
                'third_name',
                'last_name',
                'mother_name',
                'phone',
                'gender',
                'marital_status',
                'displacement_place',
                'housing_address',
                'origin_gov_name',
                'origin_gov_id',
                'origin_reg_name',
                'origin_reg_id',
                'date_of_birth',
                'is_sgaza_matched',
                'status',
                'area_id',
                'zone_id',
                'health_status',
                'damage_type',
                'family_members',
            ]),
            'errors' => $errors,
        ];
    }

    /**
     * @param array<string, mixed> $mapping
     * @return array<string, int>
     */
    private function normalizeMapping(array $mapping): array
    {
        $normalized = [];
        foreach ($mapping as $field => $index) {
            if ($index !== null && $index !== '' && array_key_exists($field, $this->fields())) {
                $normalized[$field] = (int) $index;
            }
        }

        return $normalized;
    }

    private function fieldForHeader(string $header): ?string
    {
        $normalized = $this->normalizeText($header);

        $synonyms = [
            'id_number' => ['رقم الهوية', 'رقم هويه', 'هوية', 'الهويه', 'identity', 'id number'],
            'full_name' => ['الاسم', 'اسم المستفيد', 'الاسم الرباعي', 'full name', 'name'],
            'first_name' => ['الاسم الاول', 'الاسم الأول', 'fname'],
            'second_name' => ['الاسم الثاني', 'sname'],
            'third_name' => ['الاسم الثالث', 'gname'],
            'last_name' => ['اسم العائلة', 'العائلة', 'lname'],
            'mother_name' => ['اسم الام', 'اسم الأم', 'mother'],
            'phone' => ['رقم الجوال', 'رقم الهاتف', 'الجوال', 'هاتف', 'mobile', 'phone'],
            'gender' => ['الجنس', 'gender'],
            'marital_status' => ['الحالة الاجتماعية', 'الحاله الاجتماعيه'],
            'health_status' => ['الحالة الصحية', 'الحاله الصحيه', 'الوضع الصحي'],
            'damage_type' => ['نوع الضرر', 'الضرر'],
            'housing_address' => ['عنوان السكن', 'العنوان', 'السكن'],
            'displacement_place' => ['مكان النزوح', 'النزوح'],
            'area_name' => ['المنطقة الحالية', 'المنطقه الحاليه', 'المنطقة', 'المحافظة الحالية'],
            'zone_name' => ['الحي', 'المربع', 'الحي الحالي'],
            'origin_gov_name' => ['المحافظة', 'المحافظه', 'محافظة السكن'],
            'origin_gov_id' => ['رقم المحافظة', 'معرف المحافظة', 'gov_id'],
            'origin_reg_name' => ['المنطقة الأصلية', 'منطقة السكن', 'المنطقه الاصليه'],
            'origin_reg_id' => ['رقم المنطقة', 'معرف المنطقة', 'reg_id'],
            'date_of_birth' => ['تاريخ الميلاد', 'dob'],
            'status' => ['الحالة', 'حالة الاعتماد'],
            'wife_1_id_number' => ['رقم هوية الزوجة الأولى', 'رقم هوية الزوجة الاولى', 'رقم هويه الزوجه الاولي', 'هوية الزوجة الأولى', 'هوية الزوجة', 'رقم هوية الزوجة'],
            'wife_1_full_name' => ['اسم الزوجة الأولى', 'اسم الزوجة الاولى', 'اسم الزوجه الاولي', 'اسم الزوجة'],
            'wife_2_id_number' => ['رقم هوية الزوجة الثانية', 'رقم هويه الزوجه الثانيه', 'هوية الزوجة الثانية'],
            'wife_2_full_name' => ['اسم الزوجة الثانية', 'اسم الزوجه الثانيه'],
            'wife_3_id_number' => ['رقم هوية الزوجة الثالثة', 'رقم هويه الزوجه الثالثه', 'هوية الزوجة الثالثة'],
            'wife_3_full_name' => ['اسم الزوجة الثالثة', 'اسم الزوجه الثالثه'],
            'wife_4_id_number' => ['رقم هوية الزوجة الرابعة', 'رقم هويه الزوجه الرابعه', 'هوية الزوجة الرابعة'],
            'wife_4_full_name' => ['اسم الزوجة الرابعة', 'اسم الزوجه الرابعه'],
            'wife_id_number' => ['رقم هوية الزوجة - قديم'],
            'wife_full_name' => ['اسم الزوجة - قديم'],
        ];

        foreach ($synonyms as $field => $headers) {
            foreach ($headers as $candidate) {
                if ($normalized === $this->normalizeText($candidate)) {
                    return $field;
                }
            }
        }

        return null;
    }

    private function normalizeText(?string $value): string
    {
        $value = trim((string) $value);
        $value = str_replace(['أ', 'إ', 'آ', 'ة', 'ى'], ['ا', 'ا', 'ا', 'ه', 'ي'], $value);

        return Str::lower(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }

    private function cleanValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);
        $value = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}]/u', '', $value) ?? $value;

        return $value === '' ? null : $this->arabicDigitsToEnglish($value);
    }

    private function arabicDigitsToEnglish(string $value): string
    {
        return strtr($value, [
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);
    }

    private function digits(string $value): string
    {
        $value = $this->arabicDigitsToEnglish(trim($value));
        $value = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}]/u', '', $value) ?? $value;

        if (preg_match('/^\d+\.0+$/', $value)) {
            return (string) preg_replace('/\.0+$/', '', $value);
        }

        if (preg_match('/^\d+(?:\.\d+)?E[+-]?\d+$/i', $value) && is_numeric($value)) {
            return number_format((float) $value, 0, '', '');
        }

        return preg_replace('/\D+/', '', $value) ?? '';
    }

    private function normalizePhone(string $value): ?string
    {
        $value = $this->arabicDigitsToEnglish(trim($value));
        $value = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}]/u', '', $value) ?? $value;

        if (! preg_match('/\d/', $value)) {
            return null;
        }

        $value = preg_replace('/[^\d+]/', '', $value) ?? $value;

        return $value === '' ? null : $value;
    }

    private function normalizeGender(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $normalized = $this->normalizeText($value);

        return match (true) {
            in_array($normalized, ['1', 'ذكر', 'male', 'm'], true) => 'ذكر',
            in_array($normalized, ['2', 'انثي', 'انثى', 'female', 'f'], true) => 'أنثى',
            default => $value,
        };
    }

    private function normalizeStatus(?string $value): ?string
    {
        if (! $value) {
            return 'not-approved';
        }

        $normalized = $this->normalizeText($value);

        return match (true) {
            in_array($normalized, ['approved', 'معتمد', 'مقبول', 'نعم', 'yes'], true) => 'approved',
            in_array($normalized, ['not-approved', 'غير معتمد', 'غير مقبول', 'لا', 'no'], true) => 'not-approved',
            default => $value,
        };
    }

    private function normalizeConfigValue(?string $value, string $labelConfigKey): ?string
    {
        if (! $value) {
            return null;
        }

        $normalized = $this->normalizeText($value);
        $labels = config($labelConfigKey, []);

        foreach ($labels as $key => $label) {
            if ($normalized === $this->normalizeText((string) $label) || $normalized === $this->normalizeText((string) $key)) {
                return (string) $key;
            }
        }

        return $value;
    }

    private function normalizeDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        if (is_numeric($value)) {
            return now()->setDate(1899, 12, 30)->startOfDay()->addDays((int) $value)->toDateString();
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return $value;
        }
    }

    private function resolveArea(array $data, bool $createMissingLocations, bool $persist): ?Area
    {
        if (! empty($data['area_id'])) {
            return Area::find($data['area_id']);
        }

        if (empty($data['area_name'])) {
            return null;
        }

        $name = trim((string) $data['area_name']);
        $area = Area::where('name', $name)->first();

        if (! $area && $createMissingLocations && $persist) {
            $area = Area::create(['name' => $name]);
        }

        return $area;
    }

    private function resolveZone(array $data, ?Area $area, bool $createMissingLocations, bool $persist): ?Zone
    {
        if (! empty($data['zone_id'])) {
            return Zone::find($data['zone_id']);
        }

        if (empty($data['zone_name'])) {
            return null;
        }

        $name = trim((string) $data['zone_name']);
        $query = Zone::where('name', $name);

        if ($area) {
            $query->where('area_id', $area->id);
        }

        $zone = $query->first();

        if (! $zone && $area && $createMissingLocations && $persist) {
            $zone = Zone::create(['name' => $name, 'area_id' => $area->id]);
        }

        return $zone;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<int, array<string, mixed>>
     */
    private function extractWivesData(array &$data): array
    {
        $wives = [];

        for ($index = 1; $index <= 4; $index++) {
            $wife = $this->extractSingleWifeData($data, "wife_{$index}");
            if ($wife !== []) {
                $wives[] = $wife;
            }
        }

        $legacyWife = $this->extractSingleWifeData($data, 'wife');
        if ($legacyWife !== []) {
            $wifeIds = collect($wives)->pluck('id_number')->filter()->all();
            if (empty($legacyWife['id_number']) || ! in_array($legacyWife['id_number'], $wifeIds, true)) {
                $wives[] = $legacyWife;
            }
        }

        foreach (array_keys($this->fields()) as $field) {
            if (str_starts_with($field, 'wife_')) {
                unset($data[$field]);
            }
        }
        unset($data['wife_id_number'], $data['wife_full_name']);

        return $wives;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function extractSingleWifeData(array $data, string $prefix): array
    {
        $wife = [];

        if (! empty($data["{$prefix}_id_number"])) {
            $wife['id_number'] = $this->digits((string) $data["{$prefix}_id_number"]);
        }

        if (! empty($data["{$prefix}_full_name"])) {
            $wife = array_merge($wife, $this->splitFullName((string) $data["{$prefix}_full_name"]));
        }

        return collect($wife)->filter(fn ($value) => filled($value))->isNotEmpty() ? $wife : [];
    }

    /**
     * @return array<string, string|null>
     */
    private function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/u', trim($fullName)) ?: [];

        return [
            'first_name' => $parts[0] ?? null,
            'second_name' => $parts[1] ?? null,
            'third_name' => $parts[2] ?? null,
            'last_name' => count($parts) > 3 ? implode(' ', array_slice($parts, 3)) : ($parts[3] ?? null),
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    private function applySgazaData(array &$data): void
    {
        if (empty($data['id_number'])) {
            return;
        }

        try {
            $sgaza = $this->sgazaLookupService->findByIdentityNumber((string) $data['id_number']);
        } catch (\Throwable) {
            $sgaza = null;
        }

        if (! $sgaza) {
            return;
        }

        foreach ([
            'first_name',
            'second_name',
            'third_name',
            'last_name',
            'mother_name',
            'gender',
            'date_of_birth',
            'origin_gov_id',
            'origin_gov_name',
            'origin_reg_id',
            'origin_reg_name',
            'housing_address',
        ] as $field) {
            if (filled($sgaza[$field] ?? null)) {
                $data[$field] = $sgaza[$field];
            }
        }

        $data['is_sgaza_matched'] = true;
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'id_number.required' => 'رقم هوية المستفيد مطلوب.',
            'id_number.digits' => 'رقم هوية المستفيد يجب أن يتكون من 9 أرقام.',
            'phone.regex' => 'رقم الهاتف يحتوي على أحرف غير مسموحة.',
            'family_members.*.id_number.digits' => 'رقم هوية الزوجة يجب أن يتكون من 9 أرقام.',
            'family_members.*.relationship.required_with' => 'صلة القرابة مطلوبة عند إضافة فرد عائلة.',
            'required' => 'حقل :attribute مطلوب.',
            'required_with' => 'حقل :attribute مطلوب عند إدخال بيانات مرتبطة به.',
            'digits' => 'حقل :attribute يجب أن يتكون من :digits أرقام.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
            'max' => 'حقل :attribute تجاوز الحد المسموح.',
            'date' => 'حقل :attribute يجب أن يكون تاريخاً صالحاً.',
            'exists' => 'القيمة المحددة في :attribute غير موجودة.',
            'in' => 'القيمة المحددة في :attribute غير صحيحة.',
            'array' => 'حقل :attribute يجب أن يكون قائمة بيانات.',
            'boolean' => 'حقل :attribute يجب أن يكون نعم أو لا.',
            'regex' => 'حقل :attribute يحتوي على صيغة غير صحيحة.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationAttributes(): array
    {
        return [
            'id_number' => 'رقم هوية المستفيد',
            'first_name' => 'الاسم الأول',
            'last_name' => 'اسم العائلة',
            'phone' => 'رقم الهاتف',
            'gender' => 'الجنس',
            'marital_status' => 'الحالة الاجتماعية',
            'displacement_place' => 'مكان النزوح',
            'housing_address' => 'عنوان السكن قبل النزوح',
            'origin_gov_id' => 'معرف المحافظة الأصلية',
            'origin_gov_name' => 'المحافظة الأصلية',
            'origin_reg_id' => 'معرف المنطقة الأصلية',
            'origin_reg_name' => 'المنطقة الأصلية',
            'date_of_birth' => 'تاريخ الميلاد',
            'status' => 'حالة الاعتماد',
            'area_id' => 'المنطقة',
            'zone_id' => 'الحي',
            'health_status' => 'الوضع الصحي',
            'damage_type' => 'نوع الضرر',
            'family_members' => 'أفراد العائلة',
            'family_members.*.id_number' => 'رقم هوية الزوجة',
            'family_members.*.first_name' => 'اسم الزوجة الأول',
            'family_members.*.second_name' => 'اسم الزوجة الثاني',
            'family_members.*.third_name' => 'اسم الزوجة الثالث',
            'family_members.*.last_name' => 'اسم عائلة الزوجة',
            'family_members.*.mother_name' => 'اسم أم الزوجة',
            'family_members.*.relationship' => 'صلة القرابة',
            'family_members.*.gender' => 'جنس الزوجة',
            'family_members.*.date_of_birth' => 'تاريخ ميلاد الزوجة',
            'family_members.*.marital_status' => 'الحالة الاجتماعية للزوجة',
            'family_members.*.housing_address' => 'عنوان سكن الزوجة',
            'family_members.*.origin_gov_name' => 'محافظة الزوجة الأصلية',
            'family_members.*.origin_reg_name' => 'منطقة الزوجة الأصلية',
            'family_members.*.is_sgaza_matched' => 'مطابقة الزوجة مع السجل المدني',
        ];
    }
}
