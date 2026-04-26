<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AidHistory;
use App\Models\Area;
use App\Models\Cycle;
use App\Models\Employee;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\FoodItem;
use App\Models\InventoryLog;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\KitchenResource;
use App\Models\Message;
use App\Models\MessageRecipient;
use App\Models\Person;
use App\Models\PersonHealth;
use App\Models\Project;
use App\Models\ProjectAreaLimit;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentTransfer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $areas = $this->seedAreas();
            $zones = $this->seedZones($areas);
            $users = $this->seedUsers($areas);
            $people = $this->seedRelief($areas, $zones, $users);
            $this->seedEducation($users);
            $this->seedKitchens($users);
            $this->seedMessages($users);
            $this->seedNotifications($users);
            $this->seedActivityLogs($users, $people);
        });
    }

    /**
     * @return array<string, Area>
     */
    private function seedAreas(): array
    {
        $data = [
            'غزة' => [
                'center_lat' => 31.5017,
                'center_lng' => 34.4668,
                'boundary_coordinates' => [
                    [31.5350, 34.4300],
                    [31.5350, 34.5050],
                    [31.4700, 34.5100],
                    [31.4650, 34.4350],
                ],
            ],
            'شمال غزة' => [
                'center_lat' => 31.5500,
                'center_lng' => 34.5000,
                'boundary_coordinates' => [
                    [31.5900, 34.4550],
                    [31.5900, 34.5450],
                    [31.5250, 34.5450],
                    [31.5250, 34.4550],
                ],
            ],
            'الوسطى' => [
                'center_lat' => 31.4170,
                'center_lng' => 34.3500,
                'boundary_coordinates' => [
                    [31.4550, 34.3200],
                    [31.4550, 34.4050],
                    [31.3750, 34.4050],
                    [31.3750, 34.3200],
                ],
            ],
            'خان يونس' => [
                'center_lat' => 31.3462,
                'center_lng' => 34.3030,
                'boundary_coordinates' => [
                    [31.3800, 34.2600],
                    [31.3800, 34.3450],
                    [31.3050, 34.3450],
                    [31.3050, 34.2600],
                ],
            ],
            'رفح' => [
                'center_lat' => 31.2870,
                'center_lng' => 34.2595,
                'boundary_coordinates' => [
                    [31.3150, 34.2200],
                    [31.3150, 34.2950],
                    [31.2500, 34.2950],
                    [31.2500, 34.2200],
                ],
            ],
        ];

        $areas = [];

        foreach ($data as $name => $attributes) {
            $areas[$name] = Area::updateOrCreate(['name' => $name], $attributes);
        }

        return $areas;
    }

    /**
     * @param array<string, Area> $areas
     * @return array<string, \App\Models\Zone>
     */
    private function seedZones(array $areas): array
    {
        $data = [
            'غزة' => ['الرمال', 'تل الهوا', 'الشجاعية', 'الدرج'],
            'شمال غزة' => ['جباليا البلد', 'بيت لاهيا', 'بيت حانون'],
            'الوسطى' => ['النصيرات', 'دير البلح', 'المغازي', 'البريج'],
            'خان يونس' => ['البلد', 'بني سهيلا', 'عبسان الكبيرة'],
            'رفح' => ['تل السلطان', 'الشابورة', 'الجنينة'],
        ];

        $zones = [];

        foreach ($data as $areaName => $zoneNames) {
            foreach ($zoneNames as $zoneName) {
                $zones[$zoneName] = $areas[$areaName]->zones()->updateOrCreate(
                    ['name' => $zoneName],
                    ['name' => $zoneName]
                );
            }
        }

        return $zones;
    }

    /**
     * @param array<string, Area> $areas
     * @return array<string, User>
     */
    private function seedUsers(array $areas): array
    {
        $users = [
            'admin' => ['Massar Admin', 'admin', 'admin@massar.test', 'غزة', 'super-admin'],
            'relief' => ['مدير الإغاثة', 'relief.manager', 'relief@massar.test', 'غزة', 'relief-manager'],
            'field' => ['موظف ميداني', 'field.officer', 'field@massar.test', 'خان يونس', 'field-officer'],
            'education' => ['منسق التعليم', 'education.manager', 'education@massar.test', 'الوسطى', 'relief-manager'],
            'kitchen' => ['مسؤول المطابخ', 'kitchen.manager', 'kitchen@massar.test', 'رفح', 'relief-manager'],
            'viewer' => ['مستخدم عرض', 'viewer', 'viewer@massar.test', 'شمال غزة', 'viewer'],
        ];

        $created = [];

        foreach ($users as $key => [$name, $username, $email, $areaName, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'username' => $username,
                    'password' => Hash::make('password'),
                    'area_id' => $areas[$areaName]->id,
                ]
            );

            method_exists($user, 'syncRoles') && $user->syncRoles([$role]);
            $created[$key] = $user;
        }

        return $created;
    }

    /**
     * @param array<string, Area> $areas
     * @param array<string, \App\Models\Zone> $zones
     * @param array<string, User> $users
     * @return array<int, Person>
     */
    private function seedRelief(array $areas, array $zones, array $users): array
    {
        $rows = [
            ['401234501', 'أحمد', 'محمود', 'سالم', 'النجار', 'ذكر', 'married', 'خان يونس - مواصي القرارة', 'غزة - الرمال - شارع عمر المختار', 'غزة', 'الرمال', 'approved', 'good', 'partial'],
            ['401234502', 'سعاد', 'خليل', 'محمد', 'أبو شمالة', 'أنثى', 'widow', 'رفح - مدرسة الرافدين', 'شمال غزة - جباليا البلد - بلوك 2', 'شمال غزة', 'جباليا البلد', 'approved', 'kidney', 'total'],
            ['401234503', 'محمد', 'يوسف', 'عبدالله', 'العطار', 'ذكر', 'married', 'دير البلح - مخيم مؤقت', 'الوسطى - النصيرات - السوق', 'الوسطى', 'النصيرات', 'approved', 'disabled', 'partial'],
            ['401234504', 'هبة', 'إبراهيم', 'حسن', 'القدرة', 'أنثى', 'married', 'خان يونس - مركز إيواء', 'خان يونس - البلد - شارع البحر', 'خان يونس', 'البلد', 'approved', 'good', 'partial'],
            ['401234505', 'خالد', 'عمر', 'سعيد', 'الشيخ', 'ذكر', 'unmarried', 'رفح - تل السلطان', 'رفح - الشابورة - مسجد العودة', 'رفح', 'الشابورة', 'not-approved', 'open_heart', 'total'],
            ['401234506', 'إيمان', 'محمد', 'فؤاد', 'حمدان', 'أنثى', 'divorced', 'غزة - تل الهوا', 'غزة - تل الهوا - شارع الصناعة', 'غزة', 'تل الهوا', 'approved', 'cancer', 'partial'],
            ['401234507', 'يوسف', 'رامي', 'محمود', 'الدلو', 'ذكر', 'married', 'النصيرات - مدرسة ذكور', 'الوسطى - البريج - المخيم', 'الوسطى', 'البريج', 'approved', 'good', 'total'],
            ['401234508', 'مريم', 'ناصر', 'خالد', 'البطة', 'أنثى', 'widow', 'خان يونس - بني سهيلا', 'خان يونس - بني سهيلا - الحي الشرقي', 'خان يونس', 'بني سهيلا', 'approved', 'kidney', 'partial'],
            ['401234509', 'رامي', 'جمال', 'أحمد', 'الحداد', 'ذكر', 'married', 'رفح - الجنينة', 'رفح - الجنينة - الحارة الغربية', 'رفح', 'الجنينة', 'not-approved', 'good', 'partial'],
            ['401234510', 'دعاء', 'سامي', 'فارس', 'أبو عودة', 'أنثى', 'unmarried', 'غزة - الشجاعية', 'غزة - الشجاعية - شارع بغداد', 'غزة', 'الشجاعية', 'approved', 'disabled', 'total'],
            ['401234511', 'علي', 'حسين', 'مروان', 'الزعنون', 'ذكر', 'married', 'بيت لاهيا - مركز إيواء', 'شمال غزة - بيت لاهيا - شارع السوق', 'شمال غزة', 'بيت لاهيا', 'approved', 'good', 'partial'],
            ['401234512', 'نسرين', 'فايز', 'أكرم', 'المصري', 'أنثى', 'married', 'دير البلح - منطقة البركة', 'الوسطى - دير البلح - البركة', 'الوسطى', 'دير البلح', 'approved', 'good', 'partial'],
        ];

        $people = [];

        foreach ($rows as $index => [$idNumber, $first, $second, $third, $last, $gender, $marital, $displacement, $housing, $areaName, $zoneName, $status, $health, $damage]) {
            $person = Person::updateOrCreate(
                ['id_number' => $idNumber],
                [
                    'first_name' => $first,
                    'second_name' => $second,
                    'third_name' => $third,
                    'last_name' => $last,
                    'mother_name' => ['أمينة', 'فاطمة', 'نوال', 'سميرة'][$index % 4],
                    'gender' => $gender,
                    'marital_status' => $marital,
                    'displacement_place' => $displacement,
                    'housing_address' => $housing,
                    'origin_gov_id' => $areas[$areaName]->id,
                    'origin_gov_name' => $areaName,
                    'origin_reg_id' => $zones[$zoneName]->id,
                    'origin_reg_name' => $zoneName,
                    'date_of_birth' => now()->subYears(24 + ($index % 38))->subMonths($index)->toDateString(),
                    'is_sgaza_matched' => true,
                    'sgaza_synced_at' => now()->subDays($index),
                    'status' => $status,
                    'area_id' => $areas[$areaName]->id,
                    'zone_id' => $zones[$zoneName]->id,
                ]
            );

            PersonHealth::updateOrCreate(
                ['person_id' => $person->id],
                ['health_status' => $health, 'damage_type' => $damage]
            );

            $people[] = $person;
        }

        foreach (array_slice($people, 0, 6) as $index => $person) {
            $family = Family::updateOrCreate(
                ['family_number' => 'FAM-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                ['head_person_id' => $person->id]
            );

            foreach ($this->familyMembersFor($person, $index) as $member) {
                FamilyMember::updateOrCreate(
                    [
                        'family_id' => $family->id,
                        'id_number' => $member['id_number'],
                    ],
                    array_merge($member, [
                        'beneficiary_id' => $person->id,
                        'housing_address' => $person->housing_address,
                        'origin_gov_name' => $person->origin_gov_name,
                        'origin_reg_name' => $person->origin_reg_name,
                        'is_sgaza_matched' => true,
                        'sgaza_synced_at' => now()->subDays($index),
                    ])
                );
            }
        }

        $cycle = Cycle::updateOrCreate(['name' => 'دورة رمضان 1447'], ['name' => 'دورة رمضان 1447']);
        $winterCycle = Cycle::updateOrCreate(['name' => 'دورة الشتاء 2026'], ['name' => 'دورة الشتاء 2026']);

        $ramadanProject = Project::updateOrCreate(
            ['name' => 'توزيع طرود رمضان الغذائية', 'cycle_id' => $cycle->id],
            ['beneficiaries_number' => 8, 'status' => 'open']
        );
        $cashProject = Project::updateOrCreate(
            ['name' => 'قسائم شرائية للأسر النازحة', 'cycle_id' => $cycle->id],
            ['beneficiaries_number' => 5, 'status' => 'open']
        );
        $blanketsProject = Project::updateOrCreate(
            ['name' => 'بطانيات ومواد تدفئة', 'cycle_id' => $winterCycle->id],
            [
                'beneficiaries_number' => 4,
                'status' => 'closed',
                'closed_at' => now()->subDays(2),
                'closed_by' => $users['admin']->id,
                'closed_reason' => 'completed',
            ]
        );

        foreach ([$ramadanProject, $cashProject, $blanketsProject] as $project) {
            foreach ($areas as $area) {
                ProjectAreaLimit::updateOrCreate(
                    ['project_id' => $project->id, 'area_id' => $area->id],
                    ['max_people' => $project->beneficiaries_number]
                );
            }
        }

        $this->assignProjectPeople($cycle, $ramadanProject, array_slice($people, 0, 8));
        $this->assignProjectPeople($cycle, $cashProject, array_slice($people, 3, 5));
        $this->assignProjectPeople($winterCycle, $blanketsProject, array_slice($people, 6, 4));

        foreach (array_slice($people, 0, 5) as $index => $person) {
            AidHistory::updateOrCreate(
                ['person_id' => $person->id, 'project_id' => $ramadanProject->id, 'aid_type' => 'طرد غذائي رمضاني'],
                ['quantity' => 1, 'delivered_at' => now()->subDays(5 - $index)]
            );
        }

        foreach (array_slice($people, 6, 4) as $index => $person) {
            AidHistory::updateOrCreate(
                ['person_id' => $person->id, 'project_id' => $blanketsProject->id, 'aid_type' => 'بطانية شتوية'],
                ['quantity' => 2, 'delivered_at' => now()->subDays(9 - $index)]
            );
        }

        return $people;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function familyMembersFor(Person $person, int $familyIndex): array
    {
        $base = 501000000 + ($familyIndex * 10);

        return [
            [
                'id_number' => (string) ($base + 1),
                'first_name' => 'زوجة',
                'second_name' => $person->second_name,
                'third_name' => $person->third_name,
                'last_name' => $person->last_name,
                'mother_name' => 'فاطمة',
                'relation' => 'wife',
                'gender' => 'أنثى',
                'date_of_birth' => now()->subYears(25 + $familyIndex)->toDateString(),
                'marital_status' => 'married',
                'health_status' => 'good',
                'damage_type' => 'partial',
            ],
            [
                'id_number' => (string) ($base + 2),
                'first_name' => 'طفل',
                'second_name' => $person->first_name,
                'third_name' => $person->second_name,
                'last_name' => $person->last_name,
                'mother_name' => 'فاطمة',
                'relation' => 'son',
                'gender' => 'ذكر',
                'date_of_birth' => now()->subYears(8 + $familyIndex)->toDateString(),
                'marital_status' => 'unmarried',
                'health_status' => $familyIndex % 2 === 0 ? 'good' : 'disabled',
                'damage_type' => 'partial',
            ],
            [
                'id_number' => (string) ($base + 3),
                'first_name' => 'طفلة',
                'second_name' => $person->first_name,
                'third_name' => $person->second_name,
                'last_name' => $person->last_name,
                'mother_name' => 'فاطمة',
                'relation' => 'daughter',
                'gender' => 'أنثى',
                'date_of_birth' => now()->subYears(5 + $familyIndex)->toDateString(),
                'marital_status' => 'unmarried',
                'health_status' => 'good',
                'damage_type' => 'partial',
            ],
        ];
    }

    /**
     * @param array<int, Person> $people
     */
    private function assignProjectPeople(Cycle $cycle, Project $project, array $people): void
    {
        foreach ($people as $person) {
            DB::table('cycle_person')->insertOrIgnore([
                'cycle_id' => $cycle->id,
                'person_id' => $person->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('project_person')->insertOrIgnore([
                'project_id' => $project->id,
                'person_id' => $person->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * @param array<string, User> $users
     */
    private function seedEducation(array $users): void
    {
        $schoolA = School::updateOrCreate(
            ['name' => 'مدرسة الأمل التعليمية'],
            [
                'address' => 'دير البلح - شارع صلاح الدين',
                'notes' => 'مدرسة ديمو لاستعراض إدارة التعليم والطلاب والحضور.',
                'status' => 'active',
                'user_id' => $users['education']->id,
            ]
        );
        SchoolSetting::updateOrCreate(['school_id' => $schoolA->id], ['max_students_per_room' => 35]);

        $schoolB = School::updateOrCreate(
            ['name' => 'مدرسة العودة الأساسية'],
            [
                'address' => 'خان يونس - بني سهيلا',
                'notes' => 'تعمل بنظام الفترتين للطلاب النازحين.',
                'status' => 'active',
                'user_id' => $users['education']->id,
            ]
        );
        SchoolSetting::updateOrCreate(['school_id' => $schoolB->id], ['max_students_per_room' => 30]);

        $rooms = [
            ['الصف الثالث الأساسي', $schoolA, 'primary', null],
            ['الصف السابع الإعدادي', $schoolA, 'preparatory', null],
            ['الصف الحادي عشر العلمي', $schoolA, 'secondary', 'scientific'],
            ['التمهيدي', $schoolB, 'kindergarten', null],
            ['الصف العاشر الأدبي', $schoolB, 'secondary', 'literary'],
        ];

        $roomModels = [];
        foreach ($rooms as [$name, $school, $type, $track]) {
            $room = Room::updateOrCreate(
                ['school_id' => $school->id, 'name' => $name],
                ['type' => $type, 'track' => $track, 'status' => 'open', 'notes' => 'صف تجريبي ضمن بيانات العرض.']
            );
            $roomModels[] = $room;

            foreach (['أ', 'ب'] as $sectionName) {
                RoomSection::updateOrCreate(
                    ['room_id' => $room->id, 'name' => $sectionName],
                    ['capacity' => 18, 'status' => 'active', 'notes' => 'شعبة ديمو']
                );
            }
        }

        $students = [
            ['601234501', 'ليان أحمد سالم', 'Layan Ahmad Salem', $schoolA, $roomModels[0], 'أ', 'أنثى', '3'],
            ['601234502', 'كريم يوسف العطار', 'Kareem Yousef Alattar', $schoolA, $roomModels[0], 'ب', 'ذكر', '3'],
            ['601234503', 'جنى محمود النجار', 'Jana Mahmoud Alnajjar', $schoolA, $roomModels[1], 'أ', 'أنثى', '7'],
            ['601234504', 'آدم سامي حمدان', 'Adam Sami Hamdan', $schoolA, $roomModels[2], 'أ', 'ذكر', '11'],
            ['601234505', 'سارة خالد المصري', 'Sarah Khaled Almasri', $schoolB, $roomModels[3], 'أ', 'أنثى', 'kg2'],
            ['601234506', 'معتز رامي القدرة', 'Moataz Rami Alqudra', $schoolB, $roomModels[4], 'ب', 'ذكر', '10'],
        ];

        foreach ($students as $index => [$idNumber, $nameAr, $nameEn, $school, $room, $sectionName, $gender, $grade]) {
            $section = $room->sections()->where('name', $sectionName)->first();
            $student = Student::updateOrCreate(
                ['id_number' => $idNumber],
                [
                    'name' => $nameAr,
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'date_of_birth' => now()->subYears($grade === 'kg2' ? 5 : (6 + (int) $grade))->subMonths($index)->toDateString(),
                    'previous_school' => 'مدرسة حكومية قبل النزوح',
                    'phone' => '059'.str_pad((string) (7000000 + $index), 7, '0', STR_PAD_LEFT),
                    'address' => 'قطاع غزة - مركز إيواء تعليمي',
                    'gender' => $gender,
                    'grade_level' => $grade,
                    'academic_track' => in_array($grade, ['10', '11', '12'], true) ? ($room->track ?? 'scientific') : null,
                    'is_sgaza_matched' => true,
                    'sgaza_synced_at' => now()->subDays($index),
                    'room_id' => $room->id,
                    'room_section_id' => $section?->id,
                    'school_id' => $school->id,
                ]
            );

            foreach ([0, 1, 2] as $day) {
                StudentAttendance::updateOrCreate(
                    ['student_id' => $student->id, 'attendance_date' => now()->subDays($day)->toDateString()],
                    [
                        'school_id' => $school->id,
                        'room_id' => $room->id,
                        'room_section_id' => $section?->id,
                        'status' => $day === 2 && $index % 3 === 0 ? 'excused' : 'present',
                        'notes' => $day === 2 && $index % 3 === 0 ? 'غياب بعذر صحي' : null,
                        'recorded_by' => $users['education']->id,
                    ]
                );
            }
        }

        StudentTransfer::updateOrCreate(
            ['student_id' => Student::where('id_number', '601234506')->value('id'), 'transferred_at' => now()->subDays(4)->startOfDay()],
            [
                'from_school_id' => $schoolA->id,
                'from_room_id' => $roomModels[1]->id,
                'from_room_section_id' => $roomModels[1]->sections()->where('name', 'أ')->value('id'),
                'to_school_id' => $schoolB->id,
                'to_room_id' => $roomModels[4]->id,
                'to_room_section_id' => $roomModels[4]->sections()->where('name', 'ب')->value('id'),
                'reason' => 'قرب السكن الجديد من المدرسة.',
                'transferred_by' => $users['education']->id,
            ]
        );

        $employees = [
            ['701234501', 'نادر', 'مصطفى', 'سليم', 'العجلة', $schoolA, 'مدير مدرسة', 'master'],
            ['701234502', 'بيان', 'أحمد', 'خالد', 'الحلو', $schoolA, 'معلمة رياضيات', 'bachelor'],
            ['701234503', 'سامي', 'محمد', 'حسن', 'أبو الخير', $schoolB, 'مرشد تربوي', 'diploma'],
        ];

        foreach ($employees as $index => [$idNumber, $first, $second, $third, $last, $school, $jobTitle, $degree]) {
            Employee::updateOrCreate(
                ['id_number' => $idNumber],
                [
                    'name' => trim("$first $second $third $last"),
                    'first_name' => $first,
                    'second_name' => $second,
                    'third_name' => $third,
                    'last_name' => $last,
                    'school_id' => $school->id,
                    'job_title' => $jobTitle,
                    'scientific_degree' => $degree,
                    'previous_school' => 'مدرسة حكومية',
                    'old_housing_address' => 'غزة - عنوان سابق',
                    'new_housing_address' => $school->address,
                    'is_sgaza_matched' => true,
                    'sgaza_synced_at' => now()->subDays($index),
                ]
            );
        }
    }

    /**
     * @param array<string, User> $users
     */
    private function seedKitchens(array $users): void
    {
        $kitchenA = Kitchen::updateOrCreate(['name' => 'مطبخ الرحمة المركزي'], ['chef_id' => $users['kitchen']->id]);
        $kitchenB = Kitchen::updateOrCreate(['name' => 'مطبخ الأمل الميداني'], ['chef_id' => $users['field']->id]);

        $resources = [
            ['أرز', 'food', 'كغم', 850, 120],
            ['عدس', 'food', 'كغم', 420, 80],
            ['زيت نباتي', 'food', 'لتر', 260, 60],
            ['غاز طبخ', 'fuel', 'أسطوانة', 34, 8],
            ['عبوات تغليف', 'tools', 'قطعة', 3500, 700],
        ];

        foreach ($resources as [$name, $type, $unit, $quantity, $minimum]) {
            $resource = KitchenResource::updateOrCreate(['name' => $name, 'type' => $type], ['unit' => $unit]);

            foreach ([$kitchenA, $kitchenB] as $kitchen) {
                DB::table('kitchen_resources')->updateOrInsert(
                    ['kitchen_id' => $kitchen->id, 'resource_id' => $resource->id],
                    [
                        'quantity' => $kitchen->is($kitchenA) ? $quantity : round($quantity * 0.45, 2),
                        'minimum_quantity' => $minimum,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                InventoryLog::updateOrCreate(
                    [
                        'kitchen_id' => $kitchen->id,
                        'resource_id' => $resource->id,
                        'type' => 'in',
                        'notes' => 'رصيد افتتاحي للديمو',
                    ],
                    ['quantity' => $kitchen->is($kitchenA) ? $quantity : round($quantity * 0.45, 2), 'created_by' => $users['kitchen']->id]
                );
            }
        }

        $rice = KitchenResource::where('name', 'أرز')->first();
        $oil = KitchenResource::where('name', 'زيت نباتي')->first();
        $packaging = KitchenResource::where('name', 'عبوات تغليف')->first();

        $orders = [
            [$kitchenA, 'delivered', 'وجبات ساخنة لمركز إيواء دير البلح', now()->subDays(1)],
            [$kitchenA, 'approved', 'تحضير 300 وجبة لمركز النصيرات', null],
            [$kitchenB, 'pending', 'طلب مواد تشغيل يومية', null],
        ];

        foreach ($orders as $index => [$kitchen, $status, $notes, $deliveredAt]) {
            $order = KitchenOrder::updateOrCreate(
                ['kitchen_id' => $kitchen->id, 'notes' => $notes],
                [
                    'status' => $status,
                    'created_by' => $users['kitchen']->id,
                    'delivered_by' => $status === 'delivered' ? $users['field']->id : null,
                    'delivered_at' => $deliveredAt,
                ]
            );

            foreach ([[$rice, 75 + $index * 10], [$oil, 18 + $index * 3], [$packaging, 300 + $index * 50]] as [$resource, $quantity]) {
                if ($resource) {
                    FoodItem::updateOrCreate(
                        ['order_id' => $order->id, 'resource_id' => $resource->id],
                        ['quantity' => $quantity]
                    );
                }
            }
        }
    }

    /**
     * @param array<string, User> $users
     */
    private function seedMessages(array $users): void
    {
        $messages = [
            ['relief', 'admin', 'تقرير توزيع طرود رمضان', 'تم تنسيب الدفعة الأولى من المستفيدين لمشروع طرود رمضان، ونحتاج اعتماد خطة التسليم الميداني.'],
            ['field', 'relief', 'تأكيد تسليم ميداني', 'تم تسليم 5 طرود في خان يونس، ويوجد مستفيد واحد بحاجة إلى مراجعة العنوان.'],
            ['education', 'admin', 'احتياجات مدرسة الأمل', 'تحتاج مدرسة الأمل إلى قرطاسية إضافية للصفوف الأساسية خلال الأسبوع القادم.'],
            ['kitchen', 'relief', 'تنبيه مخزون', 'رصيد الغاز في مطبخ الأمل الميداني يقترب من الحد الأدنى.'],
        ];

        foreach ($messages as $index => [$senderKey, $recipientKey, $subject, $content]) {
            $message = Message::updateOrCreate(
                ['sender_id' => $users[$senderKey]->id, 'subject' => $subject],
                ['content' => $content, 'parent_id' => null, 'sender_deleted_at' => null]
            );

            MessageRecipient::updateOrCreate(
                ['message_id' => $message->id, 'recipient_id' => $users[$recipientKey]->id],
                ['read_at' => $index % 2 === 0 ? now()->subHours($index + 1) : null, 'deleted_at' => null]
            );
        }
    }

    /**
     * @param array<string, User> $users
     */
    private function seedNotifications(array $users): void
    {
        $items = [
            [$users['admin'], 'system.alert', 'تم تجهيز بيانات الديمو', 'النظام يحتوي الآن على بيانات عرض متكاملة.'],
            [$users['relief'], 'message.received', 'رسالة جديدة', 'وصلتك رسالة حول خطة توزيع رمضان.'],
            [$users['field'], 'system.alert', 'مهمة تسليم اليوم', 'لديك 5 حالات تسليم بانتظار التأكيد.'],
        ];

        foreach ($items as [$user, $type, $title, $body]) {
            $existingNotificationId = DB::table('notifications')
                ->where('type', $type)
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->where('data->title', $title)
                ->value('id');

            $payload = [
                'data' => json_encode(['title' => $title, 'body' => $body], JSON_UNESCAPED_UNICODE),
                'read_at' => null,
                'updated_at' => now(),
            ];

            if ($existingNotificationId) {
                DB::table('notifications')->where('id', $existingNotificationId)->update($payload);

                continue;
            }

            DB::table('notifications')->insert(array_merge($payload, [
                'id' => (string) Str::uuid(),
                'type' => $type,
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'created_at' => now(),
            ]));
        }
    }

    /**
     * @param array<string, User> $users
     * @param array<int, Person> $people
     */
    private function seedActivityLogs(array $users, array $people): void
    {
        $logs = [
            ['auth.login', 'User', $users['admin']->id, $users['admin']->id, [], ['username' => 'admin']],
            ['person.created.web', 'Person', $people[0]->id, $users['relief']->id, [], ['id_number' => $people[0]->id_number, 'name' => $people[0]->full_name]],
            ['person.approved.web', 'Person', $people[1]->id, $users['relief']->id, ['status' => 'not-approved'], ['status' => 'approved']],
            ['project.assignment.bulk.web', 'Project', Project::where('name', 'توزيع طرود رمضان الغذائية')->value('id'), $users['relief']->id, [], ['assigned_count' => 8]],
            ['aid.delivered.web', 'AidHistory', AidHistory::latest('id')->value('id'), $users['field']->id, [], ['aid_type' => 'طرد غذائي رمضاني']],
            ['kitchen.order.delivered.web', 'KitchenOrder', KitchenOrder::where('status', 'delivered')->value('id'), $users['kitchen']->id, ['status' => 'approved'], ['status' => 'delivered']],
        ];

        foreach ($logs as [$action, $modelType, $modelId, $userId, $old, $new]) {
            ActivityLog::updateOrCreate(
                ['action' => $action, 'model_type' => $modelType, 'model_id' => $modelId],
                [
                    'user_id' => $userId,
                    'old_values' => $old,
                    'new_values' => $new,
                    'ip' => '127.0.0.1',
                    'user_agent' => 'Massar Demo Seeder',
                    'created_at' => Carbon::now()->subMinutes(random_int(10, 240)),
                ]
            );
        }
    }
}
