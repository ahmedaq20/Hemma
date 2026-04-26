<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class EducationOperationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_sections_index_requires_manage_rooms_permission(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education']);

        $response = $this->actingAs($user)->get(route('education.sections.create'));
        $response->assertForbidden();
    }

    public function test_transfer_students_rejects_when_target_room_capacity_is_full(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'manage-students']);

        $school = School::create(['name' => 'School One', 'status' => 'active']);
        SchoolSetting::create(['school_id' => $school->id, 'max_students_per_room' => 2]);
        $fromRoom = Room::create(['name' => 'A', 'school_id' => $school->id, 'type' => 'primary', 'status' => 'open']);
        $toRoom = Room::create(['name' => 'B', 'school_id' => $school->id, 'type' => 'primary', 'status' => 'open']);

        Student::create(['id_number' => '900100001', 'name' => 's1', 'name_ar' => 'طالب 1', 'school_id' => $school->id, 'room_id' => $toRoom->id]);
        Student::create(['id_number' => '900100002', 'name' => 's2', 'name_ar' => 'طالب 2', 'school_id' => $school->id, 'room_id' => $toRoom->id]);
        $movingStudent = Student::create(['id_number' => '900100003', 'name' => 's3', 'name_ar' => 'طالب 3', 'school_id' => $school->id, 'room_id' => $fromRoom->id]);

        $response = $this->actingAs($user)
            ->from(route('education.transfers.index'))
            ->post(route('education.transfers.store'), [
                'student_ids' => [$movingStudent->id],
                'to_school_id' => $school->id,
                'to_room_id' => $toRoom->id,
            ]);

        $response->assertRedirect(route('education.transfers.index'));
        $response->assertSessionHasErrors('student_ids');
    }

    public function test_attendance_bulk_store_saves_rows(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'manage-students']);

        $school = School::create(['name' => 'School Two', 'status' => 'active']);
        SchoolSetting::create(['school_id' => $school->id, 'max_students_per_room' => 30]);
        $room = Room::create(['name' => 'R1', 'school_id' => $school->id, 'type' => 'primary', 'status' => 'open']);
        $section = RoomSection::create(['room_id' => $room->id, 'name' => 'شعبة أ', 'status' => 'active']);
        $student = Student::create([
            'id_number' => '900200001',
            'name' => 'student',
            'name_ar' => 'طالب',
            'school_id' => $school->id,
            'room_id' => $room->id,
            'room_section_id' => $section->id,
        ]);

        $date = now()->toDateString();
        $response = $this->actingAs($user)
            ->post(route('education.attendance.store'), [
                'attendance_date' => $date,
                'school_id' => $school->id,
                'room_id' => $room->id,
                'room_section_id' => $section->id,
                'students' => [
                    [
                        'student_id' => $student->id,
                        'status' => 'present',
                        'notes' => 'on time',
                    ],
                ],
            ]);

        $response->assertRedirect();
        $this->assertTrue(
            StudentAttendance::query()
                ->where('student_id', $student->id)
                ->whereDate('attendance_date', $date)
                ->where('status', 'present')
                ->exists()
        );
        $this->assertSame(1, StudentAttendance::count());
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}
