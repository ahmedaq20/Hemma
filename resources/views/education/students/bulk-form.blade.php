@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-users-plus text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">إدخال بيانات مجموعة طلاب دفعة واحدة على نفس المدرسة والصف مع سحب تلقائي من sgaza</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" id="add-student-row-btn" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
            <i class="ti ti-plus fs-6"></i>إضافة طالب
          </button>
          <a href="{{ route('education.students.index') }}" class="btn btn-sm btn-label-secondary" style="font-family: 'Cairo', sans-serif; font-weight: 600;">
            <i class="ti ti-arrow-right me-1"></i>العودة للطلاب
          </a>
        </div>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST" id="bulk-students-form">
          @csrf

          {{-- ── القسم 1: تثبيت المدرسة والصف ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-pin fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">تثبيت المدرسة والصف</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">جميع الطلاب المضافين سيتم حفظهم تلقائياً على هذه المدرسة والصف المحددين</p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">المدرسة (ثابتة لكل الطلاب) <span class="text-danger">*</span></label>
              <select class="form-select" id="bulk-school-id" name="school_id" {{ $lockRoomSelection ? 'disabled' : '' }} required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                <option value="">-- اختر مدرسة --</option>
                @foreach ($schools as $school)
                  <option value="{{ $school->id }}" @selected((int) old('school_id', $selectedSchoolId) === (int) $school->id)>{{ $school->name }}</option>
                @endforeach
              </select>
              @if ($lockRoomSelection)
                <input type="hidden" name="school_id" value="{{ old('school_id', $selectedSchoolId) }}">
              @endif
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">الصف (ثابت لكل الطلاب) <span class="text-danger">*</span></label>
              <select class="form-select" id="bulk-room-id" name="room_id" {{ $lockRoomSelection ? 'disabled' : '' }} required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                <option value="">-- اختر صف --</option>
                @foreach ($rooms as $room)
                  <option
                    value="{{ $room->id }}"
                    data-school-id="{{ $room->school_id }}"
                    data-room-type="{{ $room->type }}"
                    data-room-track="{{ $room->track }}"
                    data-current-count="{{ $room->students_count }}"
                    data-max-students="{{ $room->school?->setting?->max_students_per_room ?? 35 }}"
                    @selected((int) old('room_id', $selectedRoomId) === (int) $room->id)>
                    {{ $room->name }}
                  </option>
                @endforeach
              </select>
              @if ($lockRoomSelection)
                <input type="hidden" name="room_id" value="{{ old('room_id', $selectedRoomId) }}">
              @endif
            </div>
          </div>

          <div id="capacity-indicator" class="mt-3 py-2 px-3 rounded-2 small" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; background: var(--ds-surface-muted, #f8fafc); border: 1px solid var(--ds-border, #e5eaf1); border-radius: 8px !important;"></div>

          {{-- ── القسم 2: قائمة الطلاب ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-list-details fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">بيانات الطلاب المراد إضافتهم</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">أدخل رقم الهوية لكل طالب لسحب البيانات تلقائياً أو أدخلها يدوياً</p>
              </div>
            </div>
          </div>

          <div id="students-repeater" class="mt-3"></div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('education.students.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;"><i class="ti ti-x me-1"></i>إلغاء</a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 140px; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #fff; box-shadow: 0 4px 12px rgba(37,99,235,0.2);"><i class="ti ti-device-floppy me-1"></i>حفظ جميع الطلاب</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<template id="student-row-template">
  <div class="card mb-3 student-row" style="border: 1px solid var(--ds-border, #e5eaf1) !important; border-radius: 10px !important; background: var(--ds-surface-muted, #f8fafc); box-shadow: none;">
    <div class="card-body p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
          <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px;"><i class="ti ti-user fs-5"></i></span>
          <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.9rem; color: var(--ds-text, #0f172a);">طالب جديد</h6>
        </div>
        <button type="button" class="btn btn-label-danger btn-sm d-flex align-items-center gap-1 remove-student-btn" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;"><i class="ti ti-trash fs-5"></i>حذف</button>
      </div>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">رقم الهوية <span class="text-danger">*</span></label>
          <input class="form-control student-id-number" data-field="id_number" maxlength="9" inputmode="numeric" required placeholder="9 أرقام" style="font-family: monospace; border-radius: 8px;">
          <div class="lookup-message mt-2"></div>
          <input type="hidden" data-field="is_sgaza_matched" value="0">
        </div>
        <div class="col-md-5">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الاسم بالعربية <span class="text-danger">*</span></label>
          <input class="form-control student-name-ar" data-field="name_ar" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الاسم بالإنجليزية</label>
          <input class="form-control" data-field="name_en" placeholder="English Name" style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المرحلة</label>
          <select class="form-select" data-field="grade_level" style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
            <option value="">-- اختر --</option>
            @foreach ($gradeLevels as $level)
              <option value="{{ $level }}">{{ $gradeLevelLabels[$level] ?? $level }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">تاريخ الميلاد</label>
          <input type="date" class="form-control" data-field="date_of_birth" style="font-family: monospace; border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الجنس</label>
          <input type="text" class="form-control student-gender" data-field="gender" readonly style="font-family: 'Cairo', sans-serif; border-radius: 8px; background-color: var(--ds-surface-muted, #f1f5f9);">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">رقم التواصل</label>
          <input class="form-control" data-field="phone" placeholder="0590000000" style="font-family: monospace; border-radius: 8px;">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المدرسة السابقة</label>
          <input class="form-control" data-field="previous_school" placeholder="إن وجدت" style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
        </div>
        <div class="col-8">
          <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">العنوان</label>
          <input class="form-control student-address" data-field="address" placeholder="عنوان سكن الطالب" style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
        </div>
      </div>
    </div>
  </div>
</template>
@endsection

@push('scripts')
<script>
  (function () {
    const sgazaLookupUrl = @json($sgazaLookupUrl);
    const template = document.getElementById('student-row-template');
    const repeater = document.getElementById('students-repeater');
    const addBtn = document.getElementById('add-student-row-btn');
    const schoolSelect = document.getElementById('bulk-school-id');
    const roomSelect = document.getElementById('bulk-room-id');
    const capacityIndicator = document.getElementById('capacity-indicator');
    let index = 0;
    let remainingCapacity = 0;

    const digitsOnly = v => (v || '').replace(/\D+/g, '');
    const setMessage = (el, type, text) => {
      el.innerHTML = text ? `<div class="alert bg-label-${type === 'success' ? 'success' : 'warning'} border-0 d-flex align-items-center gap-2 py-2 px-3 mb-0" style="border-radius:8px;font-family:'Cairo',sans-serif;font-size:0.85rem;"><i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-triangle'} fs-5"></i>${text}</div>` : '';
    };

    async function lookupSgaza(idNumber) {
      const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, { headers: { Accept: 'application/json' } });
      const body = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(body.message || 'لم يتم العثور على بيانات.');
      return body.data;
    }

    function syncRoomsBySchool() {
      const schoolId = schoolSelect.value;
      let selectedVisible = false;
      Array.from(roomSelect.options).forEach(option => {
        const roomSchoolId = option.getAttribute('data-school-id');
        if (!roomSchoolId) { option.hidden = false; return; }
        const visible = schoolId === '' || roomSchoolId === schoolId;
        option.hidden = !visible;
        if (visible && option.value === roomSelect.value) selectedVisible = true;
      });
      if (!selectedVisible) roomSelect.value = '';
      refreshCapacityState();
    }

    function updateAddButtonState() {
      const currentRows = repeater.querySelectorAll('.student-row').length;
      const canAdd = roomSelect.value && remainingCapacity > 0 && currentRows < remainingCapacity;
      addBtn.disabled = !canAdd;
    }

    function updateCapacityIndicator() {
      const selected = roomSelect.options[roomSelect.selectedIndex];
      if (!roomSelect.value || !selected) {
        capacityIndicator.innerHTML = '<i class="ti ti-info-circle me-1 text-primary"></i>اختر صفًا لعرض السعة المتبقية.';
        capacityIndicator.className = 'mt-3 py-2 px-3 rounded-2 small text-muted';
        return;
      }
      const currentRows = repeater.querySelectorAll('.student-row').length;
      const availableForAdd = Math.max(remainingCapacity - currentRows, 0);
      capacityIndicator.innerHTML = `<i class="ti ti-chart-bar me-1"></i>المقاعد المتبقية: <strong>${remainingCapacity}</strong> | الصفوف المضافة: <strong>${currentRows}</strong> | المتاح للإضافة: <strong>${availableForAdd}</strong>`;
      capacityIndicator.className = `mt-3 py-2 px-3 rounded-2 small ${availableForAdd === 0 ? 'text-danger' : 'text-muted'}`;
    }

    function refreshCapacityState() {
      const selected = roomSelect.options[roomSelect.selectedIndex];
      if (!selected || !roomSelect.value) { remainingCapacity = 0; updateAddButtonState(); updateCapacityIndicator(); return; }
      const currentCount = Number(selected.getAttribute('data-current-count') || 0);
      const maxStudents = Number(selected.getAttribute('data-max-students') || 35);
      remainingCapacity = Math.max(maxStudents - currentCount, 0);
      updateAddButtonState();
      updateCapacityIndicator();
    }

    function bindRow(row) {
      row.querySelectorAll('[data-field]').forEach(field => { field.name = `students[${index}][${field.dataset.field}]`; });
      const idInput = row.querySelector('.student-id-number');
      const nameArInput = row.querySelector('.student-name-ar');
      const dobInput = row.querySelector('[data-field="date_of_birth"]');
      const genderInput = row.querySelector('.student-gender');
      const addressInput = row.querySelector('.student-address');
      const matchedInput = row.querySelector('[data-field="is_sgaza_matched"]');
      const lookupMsg = row.querySelector('.lookup-message');
      let lastFetched = '';

      idInput.addEventListener('input', async () => {
        const normalized = digitsOnly(idInput.value);
        idInput.value = normalized;
        if (normalized.length < 9) { lastFetched = ''; matchedInput.value = '0'; nameArInput.readOnly = false; setMessage(lookupMsg, '', ''); return; }
        if (normalized.length !== 9 || normalized === lastFetched) return;
        lastFetched = normalized;
        try {
          const data = await lookupSgaza(normalized);
          nameArInput.value = data.full_name || '';
          dobInput.value = data.date_of_birth || '';
          genderInput.value = data.gender || '';
          addressInput.value = data.housing_address || '';
          matchedInput.value = '1';
          nameArInput.readOnly = true;
          setMessage(lookupMsg, 'success', 'تم جلب بيانات الطالب من sgaza.');
        } catch (error) {
          matchedInput.value = '0';
          nameArInput.readOnly = false;
          setMessage(lookupMsg, 'warning', error.message || 'لم يتم العثور على بيانات.');
        }
      });

      row.querySelector('.remove-student-btn').addEventListener('click', () => { row.remove(); refreshCapacityState(); });
      index++;
    }

    addBtn.addEventListener('click', () => {
      if (addBtn.disabled) return;
      const fragment = template.content.cloneNode(true);
      const row = fragment.querySelector('.student-row');
      bindRow(row);
      repeater.appendChild(fragment);
      refreshCapacityState();
    });

    schoolSelect?.addEventListener('change', syncRoomsBySchool);
    roomSelect?.addEventListener('change', refreshCapacityState);
    syncRoomsBySchool();
    if (!addBtn.disabled) addBtn.click();
  })();
</script>
@endpush
