@extends('layouts.app')

@php($pageTitle = 'حضور الطلاب')

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">تسجيل حضور الطلاب</h5>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('education.attendance.index') }}">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label">المدرسة</label>
          <select class="form-select" name="school_id" id="attendance-school">
            <option value="">-- اختر مدرسة --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected($selectedSchoolId === $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">الصف</label>
          <select class="form-select" name="room_id" id="attendance-room">
            <option value="">-- اختر صف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" @selected($selectedRoomId === $room->id)>{{ $room->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">الشعبة</label>
          <select class="form-select" name="room_section_id" id="attendance-section">
            <option value="">-- كل الشعب --</option>
            @foreach ($sections as $section)
              <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}" @selected($selectedSectionId === $section->id)>{{ $section->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">التاريخ</label>
          <input type="date" class="form-control" name="attendance_date" value="{{ $attendanceDate }}">
        </div>
        <div class="col-md-1 d-grid">
          <button class="btn btn-primary" type="submit">عرض</button>
        </div>
      </div>
    </form>
  </div>
</div>

@if ($students->isNotEmpty())
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div>
        <h5 class="card-title mb-0">قائمة الحضور</h5>
        <small class="text-muted">تاريخ: {{ $attendanceDate }}</small>
      </div>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('education.attendance.store') }}">
        @csrf
        <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">
        <input type="hidden" name="school_id" value="{{ $selectedSchoolId }}">
        <input type="hidden" name="room_id" value="{{ $selectedRoomId }}">
        <input type="hidden" name="room_section_id" value="{{ $selectedSectionId }}">

        <div class="table-responsive">
          <table class="table border-top massar-datatable" data-page-length="25" data-search-placeholder="ابحث عن طالب" data-head-label="طلاب الصف">
            <thead>
              <tr>
                <th>#</th>
                <th>رقم الهوية</th>
                <th>الاسم</th>
                <th>الحالة</th>
                <th>ملاحظة</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($students as $index => $student)
                @php($current = $attendanceMap->get($student->id))
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $student->id_number }}</td>
                  <td>{{ $student->name_ar ?: $student->name }}</td>
                  <td>
                    <input type="hidden" name="students[{{ $index }}][student_id]" value="{{ $student->id }}">
                    <select class="form-select form-select-sm" name="students[{{ $index }}][status]" required>
                      @foreach ($attendanceStatuses as $status)
                        <option value="{{ $status }}" @selected(($current?->status ?? 'present') === $status)>
                          {{ $attendanceStatusLabels[$status] ?? $status }}
                        </option>
                      @endforeach
                    </select>
                  </td>
                  <td>
                    <input type="text" class="form-control form-control-sm" name="students[{{ $index }}][notes]" value="{{ $current?->notes }}">
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button class="btn btn-primary" type="submit">حفظ الحضور</button>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection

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

