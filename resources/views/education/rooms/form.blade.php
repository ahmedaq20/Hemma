@extends('layouts.app')

@php
  $pageTitle = $room->exists ? __('education.edit_classroom') . ': ' . $room->name : __('education.add_classroom');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-10 col-xl-9 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-door text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل وتحديث بيانات الصفوف الدراسية وربطها بالمدارس التابعة لها' : 'Register and manage classrooms, grades, and parent school assignments' }}
          </p>
        </div>
        <a href="{{ route('education.rooms.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST') @method($method) @endif

          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-chalkboard fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('education.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد اسم الصف والمدرسة ونوعه وحالته التشغيلية' : 'Specify classroom grade name, school, educational type and status' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.classroom_name') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="name" value="{{ old('name', $room->name) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: الأول' : 'e.g. Grade 1' }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.schools') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="school_id" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مدرسة --' : '-- Select School --' }}</option>
                @foreach ($schools as $school)
                  <option value="{{ $school->id }}" @selected(old('school_id', $room->school_id) == $school->id)>{{ $school->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.room_type') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="type" id="room-type" required style="border-radius: 8px;">
                @foreach ($roomTypes as $type)
                  <option value="{{ $type }}" @selected(old('type', $room->type ?: 'primary') === $type)>
                    {{ __('education.room_types.' . $type, [], null) !== 'education.room_types.' . $type ? __('education.room_types.' . $type) : ($roomTypeLabels[$type] ?? $type) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4" id="room-track-wrapper">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.track') }}
              </label>
              <select class="form-select" name="track" id="room-track" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر الفرع --' : '-- Select Track --' }}</option>
                @foreach ($tracks as $track)
                  <option value="{{ $track }}" @selected(old('track', $room->track) === $track)>
                    {{ __('education.tracks.' . $track, [], null) !== 'education.tracks.' . $track ? __('education.tracks.' . $track) : ($trackLabels[$track] ?? $track) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('common.status') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="status" required style="border-radius: 8px;">
                @foreach ($roomStatuses as $status)
                  <option value="{{ $status }}" @selected(old('status', $room->status ?: 'open') === $status)>
                    {{ __('education.room_statuses.' . $status, [], null) !== 'education.room_statuses.' . $status ? __('education.room_statuses.' . $status) : ($roomStatusLabels[$status] ?? $status) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.notes') }}</label>
              <textarea class="form-control" name="notes" rows="3" placeholder="{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية...' : 'Additional notes...' }}" style="border-radius: 8px;">{{ old('notes', $room->notes) }}</textarea>
            </div>
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('education.rooms.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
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
      const roomType = document.getElementById('room-type');
      const trackWrapper = document.getElementById('room-track-wrapper');
      const trackInput = document.getElementById('room-track');
      if (!roomType || !trackWrapper || !trackInput) return;
      const toggleTrack = () => {
        const secondary = roomType.value === 'secondary';
        trackWrapper.style.display = secondary ? '' : 'none';
        trackInput.required = secondary;
        if (!secondary) trackInput.value = '';
      };
      roomType.addEventListener('change', toggleTrack);
      toggleTrack();
    })();
  </script>
@endpush
