<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentTransfer;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class EducationService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function storeSchool(array $data): School
    {
        return DB::transaction(function () use ($data) {
            $settingValue = $data['max_students_per_room'] ?? null;
            unset($data['max_students_per_room']);

            $logo = $data['logo'] ?? null;
            unset($data['logo']);

            if ($logo instanceof UploadedFile) {
                $data['logo_path'] = $logo->store('education/schools/logos', 'public');
            }

            $school = School::create($data);

            $school->setting()->updateOrCreate([], [
                'max_students_per_room' => $settingValue ?? 35,
            ]);

            $this->activityLog->log('education.school.created', $school, null, $school->load('setting')->toArray());

            return $school->fresh(['manager', 'setting']);
        });
    }

    public function updateSchool(School $school, array $data): School
    {
        return DB::transaction(function () use ($school, $data) {
            $old = $school->load('setting')->toArray();

            $settingValue = $data['max_students_per_room'] ?? null;
            unset($data['max_students_per_room']);

            $logo = $data['logo'] ?? null;
            unset($data['logo']);

            if ($logo instanceof UploadedFile) {
                if ($school->logo_path) {
                    Storage::disk('public')->delete($school->logo_path);
                }

                $data['logo_path'] = $logo->store('education/schools/logos', 'public');
            }

            $school->update($data);
            $school->setting()->updateOrCreate([], [
                'max_students_per_room' => $settingValue ?? ($school->setting?->max_students_per_room ?? 35),
            ]);

            $this->activityLog->log('education.school.updated', $school, $old, $school->fresh(['manager', 'setting'])->toArray());

            return $school->fresh(['manager', 'setting']);
        });
    }

    public function deleteSchool(School $school): void
    {
        $old = $school->load('setting')->toArray();
        if ($school->logo_path) {
            Storage::disk('public')->delete($school->logo_path);
        }
        $school->delete();
        $this->activityLog->log('education.school.deleted', null, $old, null);
    }

    public function storeRoom(array $data): Room
    {
        $room = Room::create($data);
        $this->activityLog->log('education.room.created', $room, null, $room->toArray());

        return $room->fresh(['school']);
    }

    public function updateRoom(Room $room, array $data): Room
    {
        $old = $room->toArray();
        $room->update($data);
        $this->activityLog->log('education.room.updated', $room, $old, $room->toArray());

        return $room->fresh(['school']);
    }

    public function deleteRoom(Room $room): void
    {
        $old = $room->toArray();
        $room->delete();
        $this->activityLog->log('education.room.deleted', null, $old, null);
    }

    public function storeStudent(array $data): Student
    {
        $data['sgaza_synced_at'] = ! empty($data['is_sgaza_matched']) ? now() : null;
        $student = Student::create($data);
        $this->activityLog->log('education.student.created', $student, null, $student->toArray());

        return $student->fresh(['school', 'room', 'section']);
    }

    public function storeStudentsBulk(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $schoolId = (int) ($data['school_id'] ?? 0);
            $roomId = (int) ($data['room_id'] ?? 0);
            $students = $data['students'] ?? [];

            $room = Room::query()
                ->with(['school.setting'])
                ->whereKey($roomId)
                ->where('school_id', $schoolId)
                ->lockForUpdate()
                ->first();

            if (! $room) {
                throw ValidationException::withMessages([
                    'room_id' => __('الصف المحدد غير صالح أو لا يتبع المدرسة المختارة.'),
                ]);
            }

            $maxStudentsPerRoom = (int) ($room->school?->setting?->max_students_per_room ?? 35);
            $currentStudentsCount = Student::query()
                ->where('room_id', $room->id)
                ->lockForUpdate()
                ->count();
            $remainingCapacity = max($maxStudentsPerRoom - $currentStudentsCount, 0);

            if (count($students) > $remainingCapacity) {
                throw ValidationException::withMessages([
                    'students' => __('العدد المتبقي في الصف :remaining فقط، لا يمكن إضافة :requested طالب/ة.', [
                        'remaining' => $remainingCapacity,
                        'requested' => count($students),
                    ]),
                ]);
            }

            $created = [];

            foreach ($students as $studentData) {
                $studentData['school_id'] = $schoolId;
                $studentData['room_id'] = $room->id;
                $studentData['room_section_id'] = null;
                $studentData['academic_track'] = $room->type === 'secondary'
                    ? $room->track
                    : null;
                $studentData['sgaza_synced_at'] = ! empty($studentData['is_sgaza_matched']) ? now() : null;
                $student = Student::create($studentData);
                $this->activityLog->log('education.student.created.bulk', $student, null, $student->toArray());
                $created[] = $student->id;
            }

            return [
                'created_count' => count($created),
                'created_ids' => $created,
            ];
        });
    }

    public function updateStudent(Student $student, array $data): Student
    {
        $old = $student->toArray();
        $data['sgaza_synced_at'] = ! empty($data['is_sgaza_matched']) ? now() : null;
        $student->update($data);
        $this->activityLog->log('education.student.updated', $student, $old, $student->toArray());

        return $student->fresh(['school', 'room', 'section']);
    }

    public function deleteStudent(Student $student): void
    {
        $old = $student->toArray();
        $student->delete();
        $this->activityLog->log('education.student.deleted', null, $old, null);
    }

    public function storeEmployee(array $data): Employee
    {
        $data['sgaza_synced_at'] = ! empty($data['is_sgaza_matched']) ? now() : null;
        $employee = Employee::create($data);
        $this->activityLog->log('education.employee.created', $employee, null, $employee->toArray());

        return $employee->fresh(['school']);
    }

    public function updateEmployee(Employee $employee, array $data): Employee
    {
        $old = $employee->toArray();
        $data['sgaza_synced_at'] = ! empty($data['is_sgaza_matched']) ? now() : null;
        $employee->update($data);
        $this->activityLog->log('education.employee.updated', $employee, $old, $employee->toArray());

        return $employee->fresh(['school']);
    }

    public function deleteEmployee(Employee $employee): void
    {
        $old = $employee->toArray();
        $employee->delete();
        $this->activityLog->log('education.employee.deleted', null, $old, null);
    }

    public function storeSection(array $data): RoomSection
    {
        $section = RoomSection::create($data);
        $this->activityLog->log('education.section.created', $section, null, $section->toArray());

        return $section->fresh(['room']);
    }

    public function updateSection(RoomSection $section, array $data): RoomSection
    {
        $old = $section->toArray();
        $section->update($data);
        $this->activityLog->log('education.section.updated', $section, $old, $section->toArray());

        return $section->fresh(['room']);
    }

    public function deleteSection(RoomSection $section): void
    {
        $old = $section->toArray();
        $section->delete();
        $this->activityLog->log('education.section.deleted', null, $old, null);
    }

    public function transferStudents(array $data, ?User $actor = null): array
    {
        return DB::transaction(function () use ($data, $actor) {
            $studentIds = collect($data['student_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->unique()->values();
            $toSchoolId = (int) ($data['to_school_id'] ?? 0);
            $toRoomId = (int) ($data['to_room_id'] ?? 0);
            $toSectionId = ! empty($data['to_room_section_id']) ? (int) $data['to_room_section_id'] : null;
            $reason = $data['reason'] ?? null;

            $room = Room::query()
                ->with(['school.setting'])
                ->whereKey($toRoomId)
                ->where('school_id', $toSchoolId)
                ->lockForUpdate()
                ->first();

            if (! $room) {
                throw ValidationException::withMessages([
                    'to_room_id' => 'الصف الهدف غير صالح أو لا يتبع المدرسة المختارة.',
                ]);
            }

            $section = null;
            if ($toSectionId) {
                $section = RoomSection::query()
                    ->whereKey($toSectionId)
                    ->where('room_id', $room->id)
                    ->lockForUpdate()
                    ->first();

                if (! $section) {
                    throw ValidationException::withMessages([
                        'to_room_section_id' => 'الشعبة الهدف غير صالحة أو لا تتبع الصف الهدف.',
                    ]);
                }
            }

            $students = Student::query()
                ->whereIn('id', $studentIds)
                ->lockForUpdate()
                ->get();

            $eligibleStudents = $students
                ->filter(fn ($student) => ! ((int) $student->school_id === $toSchoolId
                    && (int) $student->room_id === $room->id
                    && (int) ($student->room_section_id ?? 0) === (int) ($toSectionId ?? 0)))
                ->values();

            $maxStudentsPerRoom = (int) ($room->school?->setting?->max_students_per_room ?? 35);
            $currentStudentsCount = Student::query()
                ->where('room_id', $room->id)
                ->lockForUpdate()
                ->count();
            $remainingCapacity = max($maxStudentsPerRoom - $currentStudentsCount, 0);

            $incomingFromOtherRooms = $eligibleStudents
                ->filter(fn ($student) => (int) $student->room_id !== $room->id)
                ->count();

            if ($incomingFromOtherRooms > $remainingCapacity) {
                throw ValidationException::withMessages([
                    'student_ids' => "السعة المتبقية في الصف الهدف {$remainingCapacity} فقط.",
                ]);
            }

            $transferredIds = [];

            foreach ($eligibleStudents as $student) {
                $old = $student->toArray();

                StudentTransfer::create([
                    'student_id' => $student->id,
                    'from_school_id' => $student->school_id,
                    'from_room_id' => $student->room_id,
                    'from_room_section_id' => $student->room_section_id,
                    'to_school_id' => $toSchoolId,
                    'to_room_id' => $room->id,
                    'to_room_section_id' => $toSectionId,
                    'reason' => $reason,
                    'transferred_at' => now(),
                    'transferred_by' => $actor?->id,
                ]);

                $student->update([
                    'school_id' => $toSchoolId,
                    'room_id' => $room->id,
                    'room_section_id' => $toSectionId,
                    'academic_track' => $room->type === 'secondary' ? $room->track : null,
                ]);

                $this->activityLog->log('education.student.transferred', $student, $old, $student->fresh()->toArray());
                $transferredIds[] = $student->id;
            }

            return [
                'transferred_count' => count($transferredIds),
                'transferred_ids' => $transferredIds,
            ];
        });
    }

    public function storeAttendanceBulk(array $data, ?User $actor = null): array
    {
        return DB::transaction(function () use ($data, $actor) {
            $attendanceDate = $data['attendance_date'];
            $schoolId = (int) $data['school_id'];
            $roomId = (int) $data['room_id'];
            $sectionId = $data['room_section_id'] ? (int) $data['room_section_id'] : null;

            $saved = [];

            foreach ($data['students'] as $entry) {
                $attendance = StudentAttendance::query()->updateOrCreate(
                    [
                        'student_id' => (int) $entry['student_id'],
                        'attendance_date' => $attendanceDate,
                    ],
                    [
                        'school_id' => $schoolId,
                        'room_id' => $roomId,
                        'room_section_id' => $sectionId,
                        'status' => $entry['status'],
                        'notes' => $entry['notes'] ?? null,
                        'recorded_by' => $actor?->id,
                    ]
                );

                $saved[] = $attendance->id;
            }

            $this->activityLog->log('education.attendance.bulk.saved', null, null, [
                'attendance_date' => $attendanceDate,
                'school_id' => $schoolId,
                'room_id' => $roomId,
                'room_section_id' => $sectionId,
                'saved_count' => count($saved),
            ]);

            return [
                'saved_count' => count($saved),
                'saved_ids' => $saved,
            ];
        });
    }
}
