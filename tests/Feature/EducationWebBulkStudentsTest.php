<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\School;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class EducationWebBulkStudentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_bulk_create_page_requires_manage_students_permission(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education']);

        $response = $this->actingAs($user)->get(route('education.students.bulk.create'));

        $response->assertForbidden();
    }

    public function test_bulk_store_forces_all_students_to_selected_school_and_room(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'manage-students']);

        $schoolA = School::create(['name' => 'School A', 'status' => 'active']);
        SchoolSetting::create(['school_id' => $schoolA->id, 'max_students_per_room' => 50]);
        $roomA = Room::create([
            'name' => 'A1',
            'school_id' => $schoolA->id,
            'type' => 'secondary',
            'track' => 'scientific',
            'status' => 'open',
        ]);

        $schoolB = School::create(['name' => 'School B', 'status' => 'active']);
        SchoolSetting::create(['school_id' => $schoolB->id, 'max_students_per_room' => 50]);
        $roomB = Room::create([
            'name' => 'B1',
            'school_id' => $schoolB->id,
            'type' => 'secondary',
            'track' => 'literary',
            'status' => 'open',
        ]);

        $response = $this->actingAs($user)->post(route('education.students.bulk.store'), [
            'school_id' => $schoolA->id,
            'room_id' => $roomA->id,
            'students' => [
                [
                    'id_number' => '900000101',
                    'name_ar' => 'طالب أول',
                    'school_id' => $schoolB->id,
                    'room_id' => $roomB->id,
                    'academic_track' => 'literary',
                ],
                [
                    'id_number' => '900000102',
                    'name_ar' => 'طالب ثاني',
                    'school_id' => $schoolB->id,
                    'room_id' => $roomB->id,
                    'academic_track' => null,
                ],
            ],
        ]);

        $response->assertRedirect(route('education.students.index'));

        $this->assertDatabaseHas('students', [
            'id_number' => '900000101',
            'school_id' => $schoolA->id,
            'room_id' => $roomA->id,
            'academic_track' => 'scientific',
        ]);

        $this->assertDatabaseHas('students', [
            'id_number' => '900000102',
            'school_id' => $schoolA->id,
            'room_id' => $roomA->id,
            'academic_track' => 'scientific',
        ]);
    }

    public function test_bulk_store_rejects_when_requested_students_exceed_room_capacity(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'manage-students']);

        $school = School::create(['name' => 'School C', 'status' => 'active']);
        SchoolSetting::create(['school_id' => $school->id, 'max_students_per_room' => 2]);
        $room = Room::create([
            'name' => 'C1',
            'school_id' => $school->id,
            'type' => 'primary',
            'status' => 'open',
        ]);

        Student::create([
            'id_number' => '900000201',
            'name' => 'طالب موجود',
            'name_ar' => 'طالب موجود',
            'school_id' => $school->id,
            'room_id' => $room->id,
        ]);

        $response = $this->actingAs($user)
            ->from(route('education.students.bulk.create'))
            ->post(route('education.students.bulk.store'), [
                'school_id' => $school->id,
                'room_id' => $room->id,
                'students' => [
                    ['id_number' => '900000202', 'name_ar' => 'طالب جديد 1'],
                    ['id_number' => '900000203', 'name_ar' => 'طالب جديد 2'],
                ],
            ]);

        $response->assertRedirect(route('education.students.bulk.create'));
        $response->assertSessionHasErrors('students');

        $this->assertDatabaseCount('students', 1);
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}

