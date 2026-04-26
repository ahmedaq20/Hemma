@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
    <button type="button" class="btn btn-outline-primary" id="add-student-row-btn">إضافة طالب</button>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" id="bulk-students-form">
      @csrf

      <div class="card border mb-4">
        <div class="card-body">
          <h6 class="mb-3">تثبيت المدرسة والصف</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">المدرسة (ثابتة لكل الطلاب)</label>
              <select class="form-select" id="bulk-school-id" name="school_id" {{ $lockRoomSelection ? 'disabled' : '' }} required>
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
              <label class="form-label">الصف (ثابت لكل الطلاب)</label>
              <select class="form-select" id="bulk-room-id" name="room_id" {{ $lockRoomSelection ? 'disabled' : '' }} required>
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
          <small class="text-muted d-block mt-2">كل الطلاب المضافين هنا سيتم حفظهم مباشرة على هذه المدرسة والصف.</small>
          <div id="capacity-indicator" class="mt-2 small text-muted"></div>
        </div>
      </div>

      <div id="students-repeater"></div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ جميع الطلاب</button>
        <a href="{{ route('education.students.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>

<template id="student-row-template">
  <div class="card border mb-4 student-row">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="mb-0">طالب</h6>
        <button type="button" class="btn btn-sm btn-outline-danger remove-student-btn">حذف</button>
      </div>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">رقم الهوية</label>
          <input class="form-control student-id-number" data-field="id_number" maxlength="9" inputmode="numeric" required>
          <div class="lookup-message mt-2"></div>
          <input type="hidden" data-field="is_sgaza_matched" value="0">
        </div>
        <div class="col-md-5">
          <label class="form-label">الاسم بالعربية</label>
          <input class="form-control student-name-ar" data-field="name_ar" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">الاسم بالإنجليزية</label>
          <input class="form-control" data-field="name_en">
        </div>
        <div class="col-md-3">
          <label class="form-label">المرحلة</label>
          <select class="form-select" data-field="grade_level">
            <option value="">-- اختر المرحلة --</option>
            @foreach ($gradeLevels as $level)
              <option value="{{ $level }}">{{ $gradeLevelLabels[$level] ?? $level }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">تاريخ الميلاد</label>
          <input type="date" class="form-control" data-field="date_of_birth">
        </div>
        <div class="col-md-3">
          <label class="form-label">الجنس</label>
          <input type="text" class="form-control student-gender" data-field="gender" readonly>
        </div>
        <div class="col-md-3">
          <label class="form-label">رقم التواصل</label>
          <input class="form-control" data-field="phone">
        </div>
        <div class="col-md-4">
          <label class="form-label">المدرسة السابقة</label>
          <input class="form-control" data-field="previous_school">
        </div>
        <div class="col-8">
          <label class="form-label">العنوان</label>
          <input class="form-control student-address" data-field="address">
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
      el.innerHTML = text ? `<div class="alert alert-${type} py-2 px-3 mb-0">${text}</div>` : '';
    };

    async function lookupSgaza(idNumber) {
      const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, {
        headers: { Accept: 'application/json' }
      });
      const body = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(body.message || 'لم يتم العثور على بيانات.');
      return body.data;
    }

    function syncRoomsBySchool() {
      const schoolId = schoolSelect.value;
      let selectedVisible = false;

      Array.from(roomSelect.options).forEach(option => {
        const roomSchoolId = option.getAttribute('data-school-id');
        if (!roomSchoolId) {
          option.hidden = false;
          return;
        }

        const visible = schoolId === '' || roomSchoolId === schoolId;
        option.hidden = !visible;
        if (visible && option.value === roomSelect.value) {
          selectedVisible = true;
        }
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
        capacityIndicator.textContent = 'اختر صفًا لعرض السعة المتبقية.';
        return;
      }

      const currentRows = repeater.querySelectorAll('.student-row').length;
      const availableForAdd = Math.max(remainingCapacity - currentRows, 0);
      capacityIndicator.textContent = `المقاعد المتبقية في الصف: ${remainingCapacity} | عدد الصفوف المضافة حاليًا: ${currentRows} | المتاح للإضافة: ${availableForAdd}`;
      capacityIndicator.className = `mt-2 small ${availableForAdd === 0 ? 'text-danger' : 'text-muted'}`;
    }

    function refreshCapacityState() {
      const selected = roomSelect.options[roomSelect.selectedIndex];
      if (!selected || !roomSelect.value) {
        remainingCapacity = 0;
        updateAddButtonState();
        updateCapacityIndicator();
        return;
      }

      const currentCount = Number(selected.getAttribute('data-current-count') || 0);
      const maxStudents = Number(selected.getAttribute('data-max-students') || 35);
      remainingCapacity = Math.max(maxStudents - currentCount, 0);

      updateAddButtonState();
      updateCapacityIndicator();
    }

    function bindRow(row) {
      row.querySelectorAll('[data-field]').forEach(field => {
        field.name = `students[${index}][${field.dataset.field}]`;
      });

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

        if (normalized.length < 9) {
          lastFetched = '';
          matchedInput.value = '0';
          nameArInput.readOnly = false;
          setMessage(lookupMsg, '', '');
          return;
        }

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

      row.querySelector('.remove-student-btn').addEventListener('click', () => row.remove());
      row.querySelector('.remove-student-btn').addEventListener('click', () => {
        refreshCapacityState();
      });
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
    if (!addBtn.disabled) {
      addBtn.click();
    }
  })();
</script>
@endpush
