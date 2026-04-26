@extends('layouts.app')

@php($pageTitle = 'النقل بين الصفوف')

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">نقل الطلاب بين الصفوف</h5>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('education.transfers.index') }}">
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">المدرسة الحالية</label>
          <select class="form-select" name="school_id">
            <option value="">-- جميع المدارس --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected($selectedSchoolId === $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الصف الحالي</label>
          <select class="form-select" name="room_id">
            <option value="">-- جميع الصفوف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" @selected($selectedRoomId === $room->id)>{{ $room->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">بحث</label>
          <input class="form-control" type="text" name="search" value="{{ request('search') }}" placeholder="رقم الهوية أو الاسم">
        </div>
        <div class="col-md-1 d-grid">
          <button class="btn btn-primary" type="submit">فلترة</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">تنفيذ النقل</h5>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('education.transfers.store') }}" id="transfer-form">
      @csrf
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <label class="form-label">المدرسة الهدف</label>
          <select class="form-select" name="to_school_id" id="to-school" required>
            <option value="">-- اختر مدرسة --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}">{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الصف الهدف</label>
          <select class="form-select" name="to_room_id" id="to-room" required>
            <option value="">-- اختر صف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" data-room-type="{{ $room->type }}" data-room-track="{{ $room->track }}">
                {{ $room->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الشعبة الهدف (اختياري)</label>
          <select class="form-select" name="to_room_section_id" id="to-section">
            <option value="">-- بدون شعبة --</option>
            @foreach ($sections as $section)
              <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}">{{ $section->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">سبب النقل (اختياري)</label>
          <textarea class="form-control" name="reason" rows="2"></textarea>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="25" data-search-placeholder="ابحث عن طالب للنقل" data-head-label="اختيار الطلاب">
          <thead>
            <tr>
              <th class="no-sort">
                <input class="form-check-input" type="checkbox" id="select-all-students">
              </th>
              <th>رقم الهوية</th>
              <th>الاسم</th>
              <th>المدرسة الحالية</th>
              <th>الصف الحالي</th>
              <th>الشعبة الحالية</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($students as $student)
              <tr>
                <td>
                  <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                </td>
                <td>{{ $student->id_number }}</td>
                <td>{{ $student->name_ar ?: $student->name }}</td>
                <td>{{ $student->school?->name ?? '-' }}</td>
                <td>{{ $student->room?->name ?? '-' }}</td>
                <td>{{ $student->section?->name ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-end mt-4">
        <button class="btn btn-primary" type="submit">تنفيذ النقل</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">آخر عمليات النقل</h5>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في سجل النقل">
      <thead>
        <tr>
          <th>#</th>
          <th>الطالب</th>
          <th>من</th>
          <th>إلى</th>
          <th>التاريخ</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($recentTransfers as $transfer)
          <tr>
            <td>{{ $transfer->id }}</td>
            <td>{{ $transfer->student?->name_ar ?: $transfer->student?->name }}</td>
            <td>{{ $transfer->fromRoom?->name ?? '-' }}</td>
            <td>{{ $transfer->toRoom?->name ?? '-' }}</td>
            <td>{{ optional($transfer->transferred_at)->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const selectAll = document.getElementById('select-all-students');
      const checkboxes = Array.from(document.querySelectorAll('.student-checkbox'));
      const toSchool = document.getElementById('to-school');
      const toRoom = document.getElementById('to-room');
      const toSection = document.getElementById('to-section');

      if (selectAll) {
        selectAll.addEventListener('change', () => {
          checkboxes.forEach((checkbox) => {
            checkbox.checked = selectAll.checked;
          });
        });
      }

      const filterTargetRooms = () => {
        const schoolId = toSchool.value;
        let keepSelected = false;

        Array.from(toRoom.options).forEach((option) => {
          const optionSchoolId = option.getAttribute('data-school-id');
          if (!optionSchoolId) {
            option.hidden = false;
            return;
          }
          const visible = schoolId === '' || optionSchoolId === schoolId;
          option.hidden = !visible;
          if (visible && option.value === toRoom.value) keepSelected = true;
        });

        if (!keepSelected) toRoom.value = '';
        filterTargetSections();
      };

      const filterTargetSections = () => {
        const roomId = toRoom.value;
        let keepSelected = false;

        Array.from(toSection.options).forEach((option) => {
          const optionRoomId = option.getAttribute('data-room-id');
          if (!optionRoomId) {
            option.hidden = false;
            return;
          }
          const visible = roomId === '' || optionRoomId === roomId;
          option.hidden = !visible;
          if (visible && option.value === toSection.value) keepSelected = true;
        });

        if (!keepSelected) toSection.value = '';
      };

      toSchool?.addEventListener('change', filterTargetRooms);
      toRoom?.addEventListener('change', filterTargetSections);
      filterTargetRooms();
    })();
  </script>
@endpush

