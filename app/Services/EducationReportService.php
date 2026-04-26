<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentTransfer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EducationReportService
{
    public function build(array $filters): array
    {
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $studentsQuery = Student::query()
            ->when($filters['school_id'] ?? null, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($filters['section_id'] ?? null, fn ($query, $sectionId) => $query->where('room_section_id', $sectionId));

        $attendanceQuery = StudentAttendance::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('attendance_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('attendance_date', '<=', $dateTo))
            ->when($filters['school_id'] ?? null, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($filters['section_id'] ?? null, fn ($query, $sectionId) => $query->where('room_section_id', $sectionId));

        $transferQuery = StudentTransfer::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('transferred_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('transferred_at', '<=', $dateTo))
            ->when($filters['school_id'] ?? null, function ($query, $schoolId) {
                $query->where(function ($inner) use ($schoolId) {
                    $inner->where('from_school_id', $schoolId)->orWhere('to_school_id', $schoolId);
                });
            })
            ->when($filters['room_id'] ?? null, function ($query, $roomId) {
                $query->where(function ($inner) use ($roomId) {
                    $inner->where('from_room_id', $roomId)->orWhere('to_room_id', $roomId);
                });
            })
            ->when($filters['section_id'] ?? null, function ($query, $sectionId) {
                $query->where(function ($inner) use ($sectionId) {
                    $inner->where('from_room_section_id', $sectionId)->orWhere('to_room_section_id', $sectionId);
                });
            });

        $totalStudents = (clone $studentsQuery)->count();
        $attendanceByStatus = (clone $attendanceQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $presentCount = (int) ($attendanceByStatus['present'] ?? 0);
        $absentCount = (int) ($attendanceByStatus['absent'] ?? 0);
        $excusedCount = (int) ($attendanceByStatus['excused'] ?? 0);
        $attendanceRecords = $presentCount + $absentCount + $excusedCount;
        $presentRate = $attendanceRecords > 0 ? round(($presentCount / $attendanceRecords) * 100, 2) : 0;

        $attendanceTimeline = (clone $attendanceQuery)
            ->selectRaw('DATE(attendance_date) as date')
            ->selectRaw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count")
            ->selectRaw("SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count")
            ->selectRaw("SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused_count")
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $roomDensity = $this->roomDensityReport($filters);
        $sectionDensity = $this->sectionDensityReport($filters);

        $transferSummary = [
            'total' => (clone $transferQuery)->count(),
            'incoming' => (clone $transferQuery)->whereNotNull('to_room_id')->count(),
            'outgoing' => (clone $transferQuery)->whereNotNull('from_room_id')->count(),
        ];

        $recentTransfers = (clone $transferQuery)
            ->with(['student', 'fromRoom', 'toRoom', 'fromSection', 'toSection'])
            ->latest('transferred_at')
            ->limit(20)
            ->get();

        $transfersByRoom = (clone $transferQuery)
            ->join('rooms as to_rooms', 'to_rooms.id', '=', 'student_transfers.to_room_id')
            ->selectRaw('to_rooms.name as room_name, COUNT(*) as total')
            ->groupBy('to_rooms.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return [
            'summary' => [
                'students' => $totalStudents,
                'attendance_records' => $attendanceRecords,
                'present_count' => $presentCount,
                'absent_count' => $absentCount,
                'excused_count' => $excusedCount,
                'present_rate' => $presentRate,
                'transfers' => $transferSummary['total'],
            ],
            'attendance_timeline' => $attendanceTimeline,
            'room_density' => $roomDensity,
            'section_density' => $sectionDensity,
            'recent_transfers' => $recentTransfers,
            'transfers_by_room' => $transfersByRoom,
            'charts' => [
                'attendance' => [
                    'labels' => $attendanceTimeline->pluck('date')->values()->all(),
                    'present' => $attendanceTimeline->pluck('present_count')->map(fn ($value) => (int) $value)->values()->all(),
                    'absent' => $attendanceTimeline->pluck('absent_count')->map(fn ($value) => (int) $value)->values()->all(),
                    'excused' => $attendanceTimeline->pluck('excused_count')->map(fn ($value) => (int) $value)->values()->all(),
                ],
                'density' => [
                    'labels' => $roomDensity->pluck('name')->values()->all(),
                    'rates' => $roomDensity->pluck('occupancy_rate')->map(fn ($value) => (float) $value)->values()->all(),
                ],
                'transfers' => [
                    'labels' => $transfersByRoom->pluck('room_name')->values()->all(),
                    'totals' => $transfersByRoom->pluck('total')->map(fn ($value) => (int) $value)->values()->all(),
                ],
            ],
        ];
    }

    private function roomDensityReport(array $filters): Collection
    {
        return Room::query()
            ->with(['school.setting'])
            ->withCount('students')
            ->when($filters['school_id'] ?? null, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('id', $roomId))
            ->get()
            ->map(function (Room $room) {
                $capacity = (int) ($room->school?->setting?->max_students_per_room ?? 35);
                $occupancy = $capacity > 0 ? round(($room->students_count / $capacity) * 100, 2) : 0;
                $room->setAttribute('capacity', $capacity);
                $room->setAttribute('occupancy_rate', $occupancy);
                $room->setAttribute('available_slots', max($capacity - $room->students_count, 0));

                return $room;
            })
            ->sortByDesc('occupancy_rate')
            ->values();
    }

    private function sectionDensityReport(array $filters): Collection
    {
        return RoomSection::query()
            ->with(['room.school.setting'])
            ->withCount('students')
            ->when($filters['school_id'] ?? null, fn ($query, $schoolId) => $query->whereHas('room', fn ($roomQ) => $roomQ->where('school_id', $schoolId)))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($filters['section_id'] ?? null, fn ($query, $sectionId) => $query->where('id', $sectionId))
            ->get()
            ->map(function (RoomSection $section) {
                $fallbackRoomCapacity = (int) ($section->room?->school?->setting?->max_students_per_room ?? 35);
                $capacity = (int) ($section->capacity ?: $fallbackRoomCapacity);
                $occupancy = $capacity > 0 ? round(($section->students_count / $capacity) * 100, 2) : 0;
                $section->setAttribute('effective_capacity', $capacity);
                $section->setAttribute('occupancy_rate', $occupancy);
                $section->setAttribute('available_slots', max($capacity - $section->students_count, 0));

                return $section;
            })
            ->sortByDesc('occupancy_rate')
            ->values();
    }
}

