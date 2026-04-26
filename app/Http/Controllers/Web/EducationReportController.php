<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Services\EducationReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EducationReportController extends Controller
{
    public function __construct(private readonly EducationReportService $educationReportService) {}

    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.education.index', [
            'pageTitle' => 'تقارير التعليم',
            'filters' => $filters,
            'schools' => School::query()->orderBy('name')->get(),
            'rooms' => Room::query()->with('school')->orderBy('name')->get(),
            'sections' => RoomSection::query()->with('room')->orderBy('name')->get(),
            'attendanceStatusLabels' => config('massar.attendance_status_labels'),
            ...$this->educationReportService->build($filters),
        ]);
    }

    public function print(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.education.print', [
            'pageTitle' => 'طباعة تقرير التعليم',
            'filters' => $filters,
            'attendanceStatusLabels' => config('massar.attendance_status_labels'),
            ...$this->educationReportService->build($filters),
        ]);
    }

    public function exportAttendance(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->educationReportService->build($filters);
        $rows = $report['attendance_timeline'];

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['التاريخ', 'حاضر', 'غائب', 'غياب بعذر']);

            foreach ($rows as $row) {
                fputcsv($handle, [$row->date, $row->present_count, $row->absent_count, $row->excused_count]);
            }

            fclose($handle);
        }, 'education-attendance-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportTransfers(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->educationReportService->build($filters);
        $rows = $report['recent_transfers'];

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['الطالب', 'من صف', 'إلى صف', 'من شعبة', 'إلى شعبة', 'التاريخ', 'السبب']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->student?->name_ar ?: $row->student?->name,
                    $row->fromRoom?->name,
                    $row->toRoom?->name,
                    $row->fromSection?->name,
                    $row->toSection?->name,
                    optional($row->transferred_at)->format('Y-m-d H:i'),
                    $row->reason,
                ]);
            }

            fclose($handle);
        }, 'education-transfers-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportDensity(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->educationReportService->build($filters);
        $rooms = $report['room_density'];

        return response()->streamDownload(function () use ($rooms) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['المدرسة', 'الصف', 'السعة', 'عدد الطلاب', 'المقاعد المتاحة', 'نسبة الإشغال']);

            foreach ($rooms as $room) {
                fputcsv($handle, [
                    $room->school?->name,
                    $room->name,
                    $room->capacity,
                    $room->students_count,
                    $room->available_slots,
                    $room->occupancy_rate.'%',
                ]);
            }

            fclose($handle);
        }, 'education-density-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'school_id' => ['nullable', 'exists:schools,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'section_id' => ['nullable', 'exists:room_sections,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }
}

