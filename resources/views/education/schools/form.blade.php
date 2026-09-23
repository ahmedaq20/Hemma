@extends('layouts.app')

@php
  $pageTitle = $school->exists ? __('education.edit_school') . ': ' . $school->name : __('education.add_school');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-10 col-xl-9 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-building text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل وتحديث بيانات المدارس وإسناد المديرين وتحديد الإعدادات التشغيلية' : 'Register and manage schools, assign principals, and configure operational settings' }}
          </p>
        </div>
        <a href="{{ route('education.schools.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
          @csrf
          @if ($method !== 'POST') @method($method) @endif

          {{-- ── القسم 1: بيانات المدرسة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-school fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('education.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد اسم المدرسة ومديرها وحالتها التشغيلية والإعدادات' : 'Specify school name, principal manager, operational status and parameters' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.school_name') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="name" value="{{ old('name', $school->name) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: مدرسة الأمل' : 'e.g. Al-Amal School' }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.manager') }}
              </label>
              <select class="form-select" name="user_id" style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- بدون تحديد --' : '-- Not Assigned --' }}</option>
                @foreach ($managers as $manager)
                  <option value="{{ $manager->id }}" @selected(old('user_id', $school->user_id) == $manager->id)>{{ $manager->name }} ({{ $manager->email }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('common.status') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="status" required style="border-radius: 8px;">
                @foreach ($schoolStatuses as $status)
                  <option value="{{ $status }}" @selected(old('status', $school->status ?: 'active') === $status)>
                    {{ __('education.school_statuses.' . $status, [], null) !== 'education.school_statuses.' . $status ? __('education.school_statuses.' . $status) : ($schoolStatusLabels[$status] ?? $status) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ app()->getLocale() === 'ar' ? 'الحد الأقصى للطلاب في الصف' : 'Max Students Per Classroom' }}
              </label>
              <input type="number" min="1" max="200" class="form-control" name="max_students_per_room" value="{{ old('max_students_per_room', $school->setting?->max_students_per_room ?? 35) }}" style="font-family: monospace; border-radius: 8px;" />
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ app()->getLocale() === 'ar' ? 'شعار المدرسة' : 'School Logo' }}
              </label>
              <input type="file" class="form-control" name="logo" accept=".jpg,.jpeg,.png,.webp" style="border-radius: 8px;">
              @if ($school->logo_path)
                <div class="mt-2">
                  <img src="{{ asset('storage/'.$school->logo_path) }}" alt="logo" style="height:48px;width:48px;object-fit:cover;border-radius:8px;">
                </div>
              @endif
            </div>

            {{-- ── القسم 2: العنوان والملاحظات ── --}}
            <div class="col-12 mt-5 pt-3 mb-2">
              <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-map-pin fs-5"></i></span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('common.address') }} & {{ __('common.notes') }}</h6>
                  <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'سجل عنوان المدرسة وأي ملاحظات إدارية إضافية' : 'School physical address and administrative notes' }}
                  </p>
                </div>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.address') }}</label>
              <input type="text" class="form-control" name="address" value="{{ old('address', $school->address) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'عنوان المدرسة بالتفصيل' : 'Detailed address...' }}" style="border-radius: 8px;" />
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.notes') }}</label>
              <textarea class="form-control" name="notes" rows="4" placeholder="{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية...' : 'Additional notes...' }}" style="border-radius: 8px;">{{ old('notes', $school->notes) }}</textarea>
            </div>
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('education.schools.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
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
