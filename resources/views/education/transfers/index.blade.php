@extends('layouts.app')

@php($pageTitle = 'النقل بين الصفوف')

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">النقل بين الصفوف</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">إدارة نقل الطلاب بين المدارس والصفوف المختلفة بسلاسة.</p>
  </div>
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">تحديد مصدر النقل (البحث عن طلاب)</h6>
    </div>
    <form method="GET" action="{{ route('education.transfers.index') }}">
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label fw-bold text-dark mb-2">المدرسة الحالية</label>
          <select class="form-select" name="school_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
            <option value="">-- جميع المدارس --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected($selectedSchoolId === $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold text-dark mb-2">الصف الحالي</label>
          <select class="form-select" name="room_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
            <option value="">-- جميع الصفوف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" @selected($selectedRoomId === $room->id)>{{ $room->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold text-dark mb-2">بحث سريع</label>
          <input class="form-control" type="text" name="search" value="{{ request('search') }}" placeholder="رقم الهوية أو الاسم..." style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
        </div>
        <div class="col-md-1 d-grid">
          <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
            <i class="ti ti-search fs-5"></i>فلترة
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="premium-table-container mb-4">
  <div class="px-4 pt-3 pb-2 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
        <i class="ti ti-arrows-right-left fs-4 text-primary"></i>
      </div>
      <div>
        <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">إعدادات النقل واختيار الطلاب</h5>
        <small class="text-muted">حدد الوجهة المطلوبة، ثم اختر الطلاب من الجدول واضغط على تنفيذ.</small>
      </div>
    </div>
    <div>
      <button form="transfer-form" class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #28c76f; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(40, 199, 111, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
        <i class="ti ti-check fs-5"></i> تنفيذ النقل
      </button>
    </div>
  </div>

  <div class="card-body p-0">
    <form method="POST" action="{{ route('education.transfers.store') }}" id="transfer-form">
      @csrf
      <div class="p-4 border-bottom" style="background-color: #f8fafc;">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark mb-2">المدرسة الهدف</label>
            <select class="form-select" name="to_school_id" id="to-school" required style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 0.6rem 1rem;">
              <option value="">-- اختر مدرسة --</option>
              @foreach ($schools as $school)
                <option value="{{ $school->id }}">{{ $school->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark mb-2">الصف الهدف</label>
            <select class="form-select" name="to_room_id" id="to-room" required style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 0.6rem 1rem;">
              <option value="">-- اختر صف --</option>
              @foreach ($rooms as $room)
                <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" data-room-type="{{ $room->type }}" data-room-track="{{ $room->track }}">
                  {{ $room->name }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark mb-2">الشعبة الهدف (اختياري)</label>
            <select class="form-select" name="to_room_section_id" id="to-section" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 0.6rem 1rem;">
              <option value="">-- بدون شعبة --</option>
              @foreach ($sections as $section)
                <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}">{{ $section->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-bold text-dark mb-2">سبب النقل (اختياري)</label>
            <textarea class="form-control" name="reason" rows="2" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 0.6rem 1rem;" placeholder="أدخل سبب النقل إن وجد..."></textarea>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="25" data-search-placeholder="ابحث عن طالب للنقل">
          <thead>
            <tr>
              <th class="no-sort text-center" style="width: 50px;">
                <input class="form-check-input" type="checkbox" id="select-all-students" style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
              </th>
              <th><span class="th-content">رقم الهوية</span></th>
              <th><span class="th-content">الاسم</span></th>
              <th><span class="th-content">المدرسة الحالية</span></th>
              <th><span class="th-content">الصف الحالي</span></th>
              <th><span class="th-content">الشعبة الحالية</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($students as $student)
              <tr>
                <td class="text-center">
                  <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="{{ $student->id }}" style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                </td>
                <td><span class="fw-semibold text-primary" style="letter-spacing: 0.5px;">{{ $student->id_number }}</span></td>
                <td><span class="fw-bold text-dark">{{ $student->name_ar ?: $student->name }}</span></td>
                <td><span class="text-secondary">{{ $student->school?->name ?? '-' }}</span></td>
                <td><span class="text-secondary">{{ $student->room?->name ?? '-' }}</span></td>
                <td><span class="text-secondary">{{ $student->section?->name ?? '-' }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </form>
  </div>
</div>

<div class="premium-table-container mt-4 mb-4">
  <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3">
    <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
      <i class="ti ti-history fs-4 text-primary"></i>
    </div>
    <div>
      <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">آخر عمليات النقل</h5>
      <small class="text-muted">سجل الحركات وعمليات النقل السابقة التي تمت في النظام.</small>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث في سجل النقل">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">الطالب</span></th>
          <th><span class="th-content">من</span></th>
          <th><span class="th-content">إلى</span></th>
          <th><span class="th-content">التاريخ</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($recentTransfers as $transfer)
          <tr>
            <td>{{ $transfer->id }}</td>
            <td><span class="fw-bold text-dark">{{ $transfer->student?->name_ar ?: $transfer->student?->name }}</span></td>
            <td><span class="text-secondary">{{ $transfer->fromRoom?->name ?? '-' }}</span></td>
            <td><span class="fw-semibold text-primary">{{ $transfer->toRoom?->name ?? '-' }}</span></td>
            <td><span class="text-muted" dir="ltr" style="font-size: 0.9rem;">{{ optional($transfer->transferred_at)->format('Y-m-d H:i') }}</span></td>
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

