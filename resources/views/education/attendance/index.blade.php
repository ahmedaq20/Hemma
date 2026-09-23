@extends('layouts.app')

@php($pageTitle = __('sidebar.student_attendance'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.student_attendance') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'تتبع وتسجيل الحضور والغياب اليومي للطلاب.' : 'Track and record daily student attendance and absenteeism.' }}
    </p>
  </div>
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">{{ app()->getLocale() === 'ar' ? 'تحديد الصف واليوم' : 'Select Classroom & Date' }}</h6>
    </div>
    <form method="GET" action="{{ route('education.attendance.index') }}">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label fw-bold text-dark mb-2">{{ __('education.schools') }}</label>
          <select class="form-select" name="school_id" id="attendance-school" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
            <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مدرسة --' : '-- Select School --' }}</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected($selectedSchoolId === $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold text-dark mb-2">{{ __('education.classrooms') }}</label>
          <select class="form-select" name="room_id" id="attendance-room" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
            <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر صف --' : '-- Select Classroom --' }}</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" @selected($selectedRoomId === $room->id)>{{ $room->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold text-dark mb-2">{{ __('education.sections') }}</label>
          <select class="form-select" name="room_section_id" id="attendance-section" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
            <option value="">{{ app()->getLocale() === 'ar' ? '-- كل الشعب --' : '-- All Sections --' }}</option>
            @foreach ($sections as $section)
              <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}" @selected($selectedSectionId === $section->id)>{{ $section->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label fw-bold text-dark mb-2">{{ __('common.date') }}</label>
          <input type="date" class="form-control" name="attendance_date" value="{{ $attendanceDate }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
        </div>
        <div class="col-md-1 d-grid">
          <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
            <i class="ti ti-search fs-5"></i>{{ __('common.search') }}
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

@if ($students->isNotEmpty())
  <div class="premium-table-container">
    <div class="px-4 pt-3 pb-1 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-users fs-4 text-primary"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'قائمة الحضور' : 'Attendance Sheet' }}</h5>
          <small class="text-muted">{{ __('common.date') }}: <span class="fw-semibold text-primary" dir="ltr">{{ $attendanceDate }}</span></small>
        </div>
      </div>
      <div>
        <button form="attendance-form" class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #28c76f; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(40, 199, 111, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
          <i class="ti ti-device-floppy fs-5"></i> {{ __('common.save_changes') }}
        </button>
      </div>
    </div>
    <div class="card-body p-0">
      <form id="attendance-form" method="POST" action="{{ route('education.attendance.store') }}">
        @csrf
        <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">
        <input type="hidden" name="school_id" value="{{ $selectedSchoolId }}">
        <input type="hidden" name="room_id" value="{{ $selectedRoomId }}">
        <input type="hidden" name="room_section_id" value="{{ $selectedSectionId }}">

        <div class="table-responsive">
          <table class="table massar-premium-table border-top massar-datatable" data-page-length="25" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن طالب' : 'Search students' }}">
            <thead>
              <tr>
                <th><span class="th-content">#</span></th>
                <th><span class="th-content">{{ __('education.id_number') }}</span></th>
                <th><span class="th-content">{{ __('education.name_ar') }}</span></th>
                <th><span class="th-content">{{ __('common.status') }}</span></th>
                <th><span class="th-content">{{ __('common.notes') }}</span></th>
              </tr>
            </thead>
            <tbody>
              @foreach ($students as $index => $student)
                @php($current = $attendanceMap->get($student->id))
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td><span class="fw-semibold text-primary" style="letter-spacing: 0.5px;">{{ $student->id_number }}</span></td>
                  <td><span class="fw-bold text-dark">{{ $student->name_ar ?: $student->name }}</span></td>
                  <td style="width: 200px;">
                    <input type="hidden" name="students[{{ $index }}][student_id]" value="{{ $student->id }}">
                    <select class="form-select form-select-sm" name="students[{{ $index }}][status]" required style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc;">
                      @foreach ($attendanceStatuses as $status)
                        <option value="{{ $status }}" @selected(($current?->status ?? 'present') === $status)>
                          {{ __('education.attendance_statuses.' . $status, [], null) !== 'education.attendance_statuses.' . $status ? __('education.attendance_statuses.' . $status) : ($attendanceStatusLabels[$status] ?? $status) }}
                        </option>
                      @endforeach
                    </select>
                  </td>
                  <td>
                    <input type="text" class="form-control form-control-sm" name="students[{{ $index }}][notes]" value="{{ $current?->notes }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc;" placeholder="{{ app()->getLocale() === 'ar' ? 'إضافة ملاحظة...' : 'Add note...' }}">
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection

@push('styles')
<style>
  .premium-table-container .dataTables_wrapper .row:first-child {
      margin-top: 0 !important;
      margin-bottom: 0 !important;
      padding-top: 8px !important;
      padding-bottom: 4px !important;
  }
</style>
@endpush

@push('scripts')
  <script>
    (function () {
      const schoolSelect = document.getElementById('attendance-school');
      const roomSelect = document.getElementById('attendance-room');
      const sectionSelect = document.getElementById('attendance-section');

      if (!schoolSelect || !roomSelect || !sectionSelect) return;

      const filterRooms = () => {
        const schoolId = schoolSelect.value;
        let keepSelected = false;

        Array.from(roomSelect.options).forEach((option) => {
          const roomSchoolId = option.getAttribute('data-school-id');
          if (!roomSchoolId) {
            option.hidden = false;
            return;
          }

          const visible = schoolId === '' || roomSchoolId === schoolId;
          option.hidden = !visible;
          if (visible && option.value === roomSelect.value) keepSelected = true;
        });

        if (!keepSelected) roomSelect.value = '';
        filterSections();
      };

      const filterSections = () => {
        const roomId = roomSelect.value;
        let keepSelected = false;

        Array.from(sectionSelect.options).forEach((option) => {
          const sectionRoomId = option.getAttribute('data-room-id');
          if (!sectionRoomId) {
            option.hidden = false;
            return;
          }

          const visible = roomId === '' || sectionRoomId === roomId;
          option.hidden = !visible;
          if (visible && option.value === sectionSelect.value) keepSelected = true;
        });

        if (!keepSelected) sectionSelect.value = '';
      };

      schoolSelect.addEventListener('change', filterRooms);
      roomSelect.addEventListener('change', filterSections);
      filterRooms();
    })();
  </script>
@endpush
