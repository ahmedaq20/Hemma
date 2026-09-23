@extends('layouts.app')

@php
  $pageTitle = $student->exists ? __('education.edit_student') . ': ' . ($student->name_ar ?: $student->name) : __('education.add_student');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-school text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل بيانات الطلاب وتحديد المدرسة والصف والشعبة مع سحب تلقائي من sgaza' : 'Register student details, link to school, grade room, and section with sgaza auto-lookup' }}
          </p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('education.students.bulk.create') }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" style="border-radius: 8px; font-weight: 600;">
            <i class="ti ti-users-plus fs-6"></i>{{ __('education.bulk_add_students') }}
          </a>
          <a href="{{ route('education.students.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
            <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
          </a>
        </div>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST') @method($method) @endif
          <input type="hidden" name="is_sgaza_matched" id="student-is-sgaza-matched" value="{{ old('is_sgaza_matched', $student->is_sgaza_matched ? 1 : 0) }}">

          {{-- ── القسم 1: بيانات التعريف ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-id-badge-2 fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('education.personal_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'أدخل رقم الهوية لسحب البيانات تلقائياً من sgaza أو أدخلها يدوياً' : 'Enter national ID for automated census lookup or enter data manually' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.id_number') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="id_number" id="student-id-number" inputmode="numeric" maxlength="9" value="{{ old('id_number', $student->id_number) }}" required placeholder="9 digits" style="font-family: monospace; border-radius: 8px;">
              <small class="text-muted" style="font-size: 0.8rem;">{{ app()->getLocale() === 'ar' ? 'يتم الجلب تلقائيًا عند اكتمال 9 أرقام.' : 'Auto-fetches upon 9 digits.' }}</small>
              <div id="student-lookup-message" class="mt-2"></div>
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.name_ar') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control student-name-ar" name="name_ar" id="student-name-ar" value="{{ old('name_ar', $student->name_ar ?: $student->name) }}" required style="border-radius: 8px;">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.name_en') }}
              </label>
              <input type="text" class="form-control" name="name_en" value="{{ old('name_en', $student->name_en) }}" placeholder="Full Name in English" style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.birth_date') }}
              </label>
              <input type="date" class="form-control" name="date_of_birth" id="student-dob" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}" style="font-family: monospace; border-radius: 8px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.gender') }}
              </label>
              <input type="text" class="form-control" name="gender" id="student-gender" value="{{ old('gender', $student->gender) }}" readonly style="border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);">
            </div>
          </div>

          {{-- ── القسم 2: البيانات الأكاديمية ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-books fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('education.academic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد المدرسة والصف والشعبة والمرحلة الدراسية ورقم التواصل' : 'Specify school, classroom, section, grade level, and contact info' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.schools') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="school_id" id="student-school-id" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مدرسة --' : '-- Select School --' }}</option>
                @foreach ($schools as $school)
                  <option value="{{ $school->id }}" @selected(old('school_id', $student->school_id) == $school->id)>{{ $school->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.classrooms') }}
              </label>
              <select class="form-select" name="room_id" id="student-room-id" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- بدون صف --' : '-- No Classroom --' }}</option>
                @foreach ($rooms as $room)
                  <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" data-room-type="{{ $room->type ?? '' }}" data-room-track="{{ $room->track ?? '' }}" @selected(old('room_id', $student->room_id) == $room->id)>{{ $room->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.sections') }}
              </label>
              <select class="form-select" name="room_section_id" id="student-section-id" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- بدون شعبة --' : '-- No Section --' }}</option>
                @foreach ($sections as $section)
                  <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}" @selected(old('room_section_id', $student->room_section_id) == $section->id)>{{ $section->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.grade_level') }}
              </label>
              <select class="form-select" name="grade_level" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر المرحلة --' : '-- Select Grade Level --' }}</option>
                @foreach ($gradeLevels as $level)
                  <option value="{{ $level }}" @selected(old('grade_level', $student->grade_level) == $level)>
                    {{ __('education.grade_levels.' . $level, [], null) !== 'education.grade_levels.' . $level ? __('education.grade_levels.' . $level) : ($gradeLevelLabels[$level] ?? $level) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4" id="student-track-wrapper">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.track') }}
              </label>
              <select class="form-select" name="academic_track" id="student-track" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر الفرع --' : '-- Select Track --' }}</option>
                @foreach ($tracks as $track)
                  <option value="{{ $track }}" @selected(old('academic_track', $student->academic_track) == $track)>
                    {{ __('education.tracks.' . $track, [], null) !== 'education.tracks.' . $track ? __('education.tracks.' . $track) : ($trackLabels[$track] ?? $track) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.phone') }}
              </label>
              <input type="text" class="form-control" name="phone" value="{{ old('phone', $student->phone) }}" placeholder="0590000000" style="font-family: monospace; border-radius: 8px;">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.previous_school') }}
              </label>
              <input type="text" class="form-control" name="previous_school" value="{{ old('previous_school', $student->previous_school) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'إن وجدت' : 'If applicable' }}" style="border-radius: 8px;">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.address') }}</label>
              <input type="text" class="form-control" name="address" id="student-address" value="{{ old('address', $student->address) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'عنوان سكن الطالب' : 'Student home address' }}" style="border-radius: 8px;">
            </div>
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('education.students.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
              <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; background: var(--ds-blue-600, #2563eb); color: #fff; box-shadow: 0 4px 12px rgba(37,99,235,0.2);">
              <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const sgazaLookupUrl = @json($sgazaLookupUrl);
      const isAr = @json(app()->getLocale() === 'ar');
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
        lookupMessage.innerHTML = text ? `<div class="alert bg-label-${type === 'success' ? 'success' : 'warning'} border-0 d-flex align-items-center gap-2 py-2 px-3 mb-0" style="border-radius:8px;font-size:0.85rem;"><i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-triangle'} fs-5"></i>${text}</div>` : '';
      };

      async function lookupSgaza(idNumber) {
        const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, { headers: { Accept: 'application/json' } });
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(body.message || (isAr ? 'لم يتم العثور على بيانات.' : 'No records found.'));
        return body.data;
      }

      function syncRoomsBySchool() {
        const selectedSchoolId = schoolSelect.value;
        let selectedStillVisible = false;
        Array.from(roomSelect.options).forEach(option => {
          const roomSchoolId = option.getAttribute('data-school-id');
          if (!roomSchoolId) { option.hidden = false; return; }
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
          if (!sectionRoomId) { option.hidden = false; return; }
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
        if (showTrack && roomTrack) trackSelect.value = roomTrack;
        if (!showTrack) trackSelect.value = '';
      }

      async function handleLookup() {
        const normalized = digitsOnly(idInput.value);
        idInput.value = normalized;
        if (normalized.length < 9) { lastFetchedValue = ''; matchedInput.value = '0'; setLookupMessage('', ''); return; }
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
          setLookupMessage('success', isAr ? 'تم جلب بيانات الطالب تلقائيًا من سجل sgaza.' : 'Student data auto-populated from sgaza census.');
        } catch (error) {
          matchedInput.value = '0';
          nameArInput.readOnly = false;
          setLookupMessage('warning', error.message || (isAr ? 'لم يتم العثور على بيانات.' : 'No records found.'));
        }
      }

      idInput.addEventListener('input', handleLookup);
      schoolSelect.addEventListener('change', syncRoomsBySchool);
      roomSelect.addEventListener('change', () => { syncSectionsByRoom(); syncTrackByRoom(); });
      if (Number(matchedInput.value) === 1) { nameArInput.readOnly = true; }
      syncRoomsBySchool();
      syncSectionsByRoom();
      syncTrackByRoom();
    })();
  </script>
@endpush
