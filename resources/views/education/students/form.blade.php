@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
    <a href="{{ route('education.students.bulk.create') }}" class="btn btn-outline-primary">إضافة جماعية</a>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <input type="hidden" name="is_sgaza_matched" id="student-is-sgaza-matched" value="{{ old('is_sgaza_matched', $student->is_sgaza_matched ? 1 : 0) }}">

      <div class="row g-4">
        <div class="col-md-4">
          <label class="form-label">رقم الهوية</label>
          <input type="text" class="form-control" name="id_number" id="student-id-number" inputmode="numeric" maxlength="9" value="{{ old('id_number', $student->id_number) }}" required>
          <small class="text-muted">يتم الجلب تلقائيًا عند اكتمال 9 أرقام.</small>
          <div id="student-lookup-message" class="mt-2"></div>
        </div>
        <div class="col-md-8">
          <label class="form-label">الاسم بالعربية</label>
          <input type="text" class="form-control student-name-ar" name="name_ar" id="student-name-ar" value="{{ old('name_ar', $student->name_ar ?: $student->name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">الاسم بالإنجليزية</label>
          <input type="text" class="form-control" name="name_en" value="{{ old('name_en', $student->name_en) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">تاريخ الميلاد</label>
          <input type="date" class="form-control" name="date_of_birth" id="student-dob" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">الجنس</label>
          <input type="text" class="form-control" name="gender" id="student-gender" value="{{ old('gender', $student->gender) }}" readonly>
        </div>
        <div class="col-md-4">
          <label class="form-label">المدرسة</label>
          <select class="form-select" name="school_id" id="student-school-id" required>
            <option value="">-- اختر مدرسة --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected(old('school_id', $student->school_id) == $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الصف</label>
          <select class="form-select" name="room_id" id="student-room-id">
            <option value="">-- بدون صف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}"
                data-school-id="{{ $room->school_id }}"
                data-room-type="{{ $room->type ?? '' }}"
                data-room-track="{{ $room->track ?? '' }}"
                @selected(old('room_id', $student->room_id) == $room->id)>
                {{ $room->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الشعبة (اختياري)</label>
          <select class="form-select" name="room_section_id" id="student-section-id">
            <option value="">-- بدون شعبة --</option>
            @foreach ($sections as $section)
              <option value="{{ $section->id }}"
                data-room-id="{{ $section->room_id }}"
                @selected(old('room_section_id', $student->room_section_id) == $section->id)>
                {{ $section->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">المرحلة / الصف الدراسي</label>
          <select class="form-select" name="grade_level">
            <option value="">-- اختر المرحلة --</option>
            @foreach ($gradeLevels as $level)
              <option value="{{ $level }}" @selected(old('grade_level', $student->grade_level) == $level)>{{ $gradeLevelLabels[$level] ?? $level }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4" id="student-track-wrapper">
          <label class="form-label">الفرع</label>
          <select class="form-select" name="academic_track" id="student-track">
            <option value="">-- اختر الفرع --</option>
            @foreach ($tracks as $track)
              <option value="{{ $track }}" @selected(old('academic_track', $student->academic_track) == $track)>{{ $trackLabels[$track] ?? $track }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">رقم التواصل</label>
          <input type="text" class="form-control" name="phone" value="{{ old('phone', $student->phone) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">المدرسة السابقة</label>
          <input type="text" class="form-control" name="previous_school" value="{{ old('previous_school', $student->previous_school) }}">
        </div>
        <div class="col-12">
          <label class="form-label">العنوان</label>
          <input type="text" class="form-control" name="address" id="student-address" value="{{ old('address', $student->address) }}">
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('education.students.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const sgazaLookupUrl = @json($sgazaLookupUrl);
      const idInput = document.getElementById('student-id-number');
      const nameArInput = document.getElementById('student-name-ar');
      const dobInput = document.getElementById('student-dob');
      const genderInput = document.getElementById('student-gender');
      const addressInput = document.getElementById('student-address');
      const matchedInput = document.getElementById('student-is-sgaza-matched');
      const lookupMessage = document.getElementById('student-lookup-message');
      const schoolSelect = document.getElementById('student-school-id');
      const roomSelect = document.getElementById('student-room-id');
      const sectionSelect = document.getElementById('student-section-id');
      const trackWrapper = document.getElementById('student-track-wrapper');
      const trackSelect = document.getElementById('student-track');
      let lastFetchedValue = '';

      const digitsOnly = value => (value || '').replace(/\D+/g, '');
      const setLookupMessage = (type, text) => {
        lookupMessage.innerHTML = text ? `<div class="alert alert-${type} py-2 px-3 mb-0">${text}</div>` : '';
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
        const selectedSchoolId = schoolSelect.value;
        let selectedStillVisible = false;

        Array.from(roomSelect.options).forEach(option => {
          const roomSchoolId = option.getAttribute('data-school-id');
          if (!roomSchoolId) {
            option.hidden = false;
            return;
          }

          const visible = selectedSchoolId === '' || roomSchoolId === selectedSchoolId;
          option.hidden = !visible;
          if (visible && option.value === roomSelect.value) selectedStillVisible = true;
        });

        if (!selectedStillVisible) roomSelect.value = '';
        syncSectionsByRoom();
        syncTrackByRoom();
      }

      function syncSectionsByRoom() {
        const selectedRoomId = roomSelect.value;
        let selectedStillVisible = false;

        Array.from(sectionSelect.options).forEach(option => {
          const sectionRoomId = option.getAttribute('data-room-id');
          if (!sectionRoomId) {
            option.hidden = false;
            return;
          }

          const visible = selectedRoomId === '' || sectionRoomId === selectedRoomId;
          option.hidden = !visible;
          if (visible && option.value === sectionSelect.value) selectedStillVisible = true;
        });

        if (!selectedStillVisible) sectionSelect.value = '';
      }

      function syncTrackByRoom() {
        const selectedRoom = roomSelect.options[roomSelect.selectedIndex];
        const roomType = selectedRoom?.getAttribute('data-room-type') || '';
        const roomTrack = selectedRoom?.getAttribute('data-room-track') || '';
        const showTrack = roomType === 'secondary';

        trackWrapper.style.display = showTrack ? '' : 'none';
        trackSelect.required = showTrack;
        if (showTrack && roomTrack) {
          trackSelect.value = roomTrack;
        }
        if (!showTrack) {
          trackSelect.value = '';
        }
      }

      async function handleLookup() {
        const normalized = digitsOnly(idInput.value);
        idInput.value = normalized;

        if (normalized.length < 9) {
          lastFetchedValue = '';
          matchedInput.value = '0';
          setLookupMessage('', '');
          return;
        }

        if (normalized.length !== 9 || normalized === lastFetchedValue) return;
        lastFetchedValue = normalized;

        try {
          const data = await lookupSgaza(normalized);
          nameArInput.value = data.full_name || '';
          dobInput.value = data.date_of_birth || '';
          genderInput.value = data.gender || '';
          addressInput.value = data.housing_address || '';
          matchedInput.value = '1';
          nameArInput.readOnly = true;
          setLookupMessage('success', 'تم جلب بيانات الطالب تلقائيًا من سجل sgaza.');
        } catch (error) {
          matchedInput.value = '0';
          nameArInput.readOnly = false;
          setLookupMessage('warning', error.message || 'لم يتم العثور على بيانات.');
        }
      }

      idInput.addEventListener('input', handleLookup);
      schoolSelect.addEventListener('change', syncRoomsBySchool);
      roomSelect.addEventListener('change', () => {
        syncSectionsByRoom();
        syncTrackByRoom();
      });

      if (Number(matchedInput.value) === 1) {
        nameArInput.readOnly = true;
      }

      syncRoomsBySchool();
      syncSectionsByRoom();
      syncTrackByRoom();
    })();
  </script>
@endpush
