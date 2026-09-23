@extends('layouts.app')

@php
  $existingMembers = old('members', $family->exists ? $family->members->map(fn($member) => ['id_number' => $member->id_number, 'first_name' => $member->first_name, 'second_name' => $member->second_name, 'third_name' => $member->third_name, 'last_name' => $member->last_name, 'relation' => $member->relation])->values()->all() : [['id_number' => '', 'first_name' => '', 'second_name' => '', 'third_name' => '', 'last_name' => '', 'relation' => '']]);
  $pageTitle = $family->exists ? __('relief.edit_family') . ' #' . $family->family_number : __('relief.add_family');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-users text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل وتحديث بيانات الأسر وإسناد رب الأسرة والأفراد التابعين لها' : 'Register and manage family records, head of family and dependents' }}
          </p>
        </div>
        <a href="{{ route('relief.families.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: بيانات الأسرة الأساسية ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-key fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد رقم الأسرة الدليلي وقم بإسناد رب الأسرة' : 'Specify family reference code and assign the head of family' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('relief.family_code') }} <span class="text-danger">*</span>
              </label>
              <input class="form-control" name="family_number" value="{{ old('family_number', $family->family_number) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل رقم الأسرة' : 'Enter family code' }}" style="font-family: monospace; border-radius: 8px;" />
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('relief.family_head') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="head_person_id" required style="border-radius: 8px;">
                @foreach ($people as $person)
                  <option value="{{ $person->id }}" @selected(old('head_person_id', $family->head_person_id) == $person->id)>{{ $person->full_name }}</option>
                @endforeach
              </select>
            </div>
          </div>

          {{-- ── القسم 2: الأفراد والتابعين ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <div class="d-flex align-items-center gap-2">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                  <i class="ti ti-hierarchy fs-5"></i>
                </span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.family_members') }}</h6>
                  <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'سجل بيانات التابعين وصلة قرابتهم برب الأسرة' : 'Record dependents and their relationship to the head of family' }}
                  </p>
                </div>
              </div>
              <button class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 px-3 py-1.5" type="button" onclick="addFamilyMemberRow()" style="border-radius: 8px; font-weight: 600;">
                <i class="ti ti-plus fs-6"></i> {{ __('relief.add_member') }}
              </button>
            </div>
          </div>

          {{-- حاوية الأفراد المنظمة --}}
          <div id="family-members-wrapper" class="mt-3">
            @foreach ($existingMembers as $index => $member)
              <div class="row g-3 align-items-end mb-3 member-row p-3 rounded-3 bg-light border position-relative" style="border-color: var(--ds-border, #e5eaf1) !important; transition: all 0.2s;">
                <div class="col-md-2">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.id_number') }}</label>
                  <input class="form-control" name="members[{{ $index }}][id_number]" value="{{ $member['id_number'] ?? '' }}" placeholder="9 digits" style="font-family: monospace; border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.first_name') }}</label>
                  <input class="form-control" name="members[{{ $index }}][first_name]" value="{{ $member['first_name'] ?? '' }}" style="border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.second_name') }}</label>
                  <input class="form-control" name="members[{{ $index }}][second_name]" value="{{ $member['second_name'] ?? '' }}" style="border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.third_name') }}</label>
                  <input class="form-control" name="members[{{ $index }}][third_name]" value="{{ $member['third_name'] ?? '' }}" style="border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.last_name') }}</label>
                  <input class="form-control" name="members[{{ $index }}][last_name]" value="{{ $member['last_name'] ?? '' }}" style="border-radius: 8px;">
                </div>
                <div class="col-md-1">
                  <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.relationship') }}</label>
                  <input class="form-control" name="members[{{ $index }}][relation]" value="{{ $member['relation'] ?? '' }}" placeholder="Son, Wife..." style="border-radius: 8px;">
                </div>
                <div class="col-md-1">
                  <button class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center" type="button" onclick="this.closest('.member-row').remove()" style="border-radius: 8px; height: 38px;" data-bs-toggle="tooltip" title="{{ __('common.delete') }}">
                    <i class="ti ti-trash fs-5"></i>
                  </button>
                </div>
              </div>
            @endforeach
          </div>

          {{-- أزرار الإجراءات في الأسفل ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.families.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
              <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>
</div>

<script>
let familyMemberIndex = {{ count($existingMembers) }};
function addFamilyMemberRow() {
  const wrapper = document.getElementById('family-members-wrapper');
  wrapper.insertAdjacentHTML('beforeend', `
    <div class="row g-3 align-items-end mb-3 member-row p-3 rounded-3 bg-light border position-relative animate__animated animate__fadeIn" style="border-color: var(--ds-border, #e5eaf1) !important; transition: all 0.2s;">
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.id_number') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][id_number]" placeholder="9 digits" style="font-family: monospace; border-radius: 8px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.first_name') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][first_name]" style="border-radius: 8px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.second_name') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][second_name]" style="border-radius: 8px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.third_name') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][third_name]" style="border-radius: 8px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.last_name') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][last_name]" style="border-radius: 8px;">
      </div>
      <div class="col-md-1">
        <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.relationship') }}</label>
        <input class="form-control" name="members[\${familyMemberIndex}][relation]" placeholder="Son, Wife..." style="border-radius: 8px;">
      </div>
      <div class="col-md-1">
        <button class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center" type="button" onclick="this.closest('.member-row').remove()" style="border-radius: 8px; height: 38px;">
          <i class="ti ti-trash fs-5"></i>
        </button>
      </div>
    </div>
  `);
  familyMemberIndex++;
  
  if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  }
}
</script>
@endsection
