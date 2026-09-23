@extends('layouts.app')

@php
  $familyMembers = old('family_members', ($family?->members ?? collect())->map(fn($member) => [
    'id_number' => $member->id_number,
    'first_name' => $member->first_name,
    'second_name' => $member->second_name,
    'third_name' => $member->third_name,
    'last_name' => $member->last_name,
    'mother_name' => $member->mother_name,
    'relationship' => $member->relation,
    'gender' => $member->gender,
    'date_of_birth' => optional($member->date_of_birth)->format('Y-m-d'),
    'marital_status' => $member->marital_status,
    'health_status' => $member->health_status,
    'damage_type' => $member->damage_type,
    'housing_address' => $member->housing_address,
    'origin_gov_name' => $member->origin_gov_name,
    'origin_reg_name' => $member->origin_reg_name,
    'is_sgaza_matched' => $member->is_sgaza_matched,
  ])->values()->all());

  $pageTitle = $person->exists ? __('relief.edit_person') : __('relief.add_person');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-user-plus text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ $person->exists ? (app()->getLocale() === 'ar' ? 'تعديل بيانات المستفيد الأساسية وأفراد عائلته وتفاصيل سكنه وحالته الصحية' : 'Edit beneficiary profile, family dependents, housing and health status') : (app()->getLocale() === 'ar' ? 'تسجيل وإدارة بيانات المستفيد الأساسية وأفراد عائلته وتفاصيل سكنه وحالته الصحية' : 'Register and manage beneficiary details, family dependents, address and health records') }}
          </p>
        </div>
        <a href="{{ route('relief.people.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST" class="row g-4" id="beneficiary-form">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: البيانات الأساسية للبطاقة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-id-badge fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'أدخل رقم الهوية أولاً ليتم التحقق وجلب البيانات تلقائياً' : 'Enter national ID number to automatically query and populate data' }}
                </p>
              </div>
            </div>
          </div>

          {{-- رقم الهوية والبحث الفوري --}}
          <div class="col-md-4">
            <label class="form-label fw-semibold" for="beneficiary-id-number" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
              {{ __('relief.id_number') }} <span class="text-danger">*</span>
            </label>
            <input class="form-control" 
                   name="id_number" 
                   id="beneficiary-id-number" 
                   inputmode="numeric" 
                   maxlength="9" 
                   value="{{ old('id_number', $person->id_number) }}" 
                   placeholder="e.g. 900000000"
                   required
                   style="font-family: monospace; font-size: 1rem; border-radius: 8px;">
            <small class="text-muted mt-1 d-block" style="font-size: 0.8rem;">
              {{ app()->getLocale() === 'ar' ? 'يتم الاستعلام التلقائي عند كتابة 9 أرقام.' : 'Auto query triggers once 9 digits are entered.' }}
            </small>
            <div id="beneficiary-lookup-message" class="mt-2"></div>
          </div>

          {{-- الاسم الرباعي المجمع المعروض --}}
          <div class="col-md-8">
            <label class="form-label fw-semibold" for="beneficiary-full-name" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
              {{ __('relief.full_name') }}
            </label>
            <input class="form-control" 
                   id="beneficiary-full-name" 
                   value="{{ trim(implode(' ', array_filter([old('first_name', $person->first_name), old('second_name', $person->second_name), old('third_name', $person->third_name), old('last_name', $person->last_name)]))) }}" 
                   readonly
                   style="font-weight: 700; border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc); color: var(--ds-text, #0f172a);">
          </div>

          {{-- حقول مخفية للحفظ والربط --}}
          <input type="hidden" name="is_sgaza_matched" id="beneficiary-is-sgaza-matched" value="{{ old('is_sgaza_matched', $person->is_sgaza_matched ? 1 : 0) }}">
          <input type="hidden" name="origin_gov_id" id="beneficiary-origin-gov-id" value="{{ old('origin_gov_id', $person->origin_gov_id) }}">
          <input type="hidden" name="origin_reg_id" id="beneficiary-origin-reg-id" value="{{ old('origin_reg_id', $person->origin_reg_id) }}">

          {{-- الاسم مقسماً لأربعة أجزاء --}}
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.first_name') }} <span class="text-danger">*</span></label>
            <input class="form-control beneficiary-name" name="first_name" id="beneficiary-first-name" value="{{ old('first_name', $person->first_name) }}" required style="border-radius: 8px;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.second_name') }}</label>
            <input class="form-control beneficiary-name" name="second_name" id="beneficiary-second-name" value="{{ old('second_name', $person->second_name) }}" style="border-radius: 8px;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.third_name') }}</label>
            <input class="form-control beneficiary-name" name="third_name" id="beneficiary-third-name" value="{{ old('third_name', $person->third_name) }}" style="border-radius: 8px;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.last_name') }} <span class="text-danger">*</span></label>
            <input class="form-control beneficiary-name" name="last_name" id="beneficiary-last-name" value="{{ old('last_name', $person->last_name) }}" required style="border-radius: 8px;">
          </div>

          {{-- تفاصيل البطاقة الأساسية --}}
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? 'اسم الأم' : 'Mother Name' }}</label>
            <input class="form-control" name="mother_name" id="beneficiary-mother-name" value="{{ old('mother_name', $person->mother_name) }}" style="border-radius: 8px;">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.phone') }}</label>
            <input class="form-control" name="phone" inputmode="tel" value="{{ old('phone', $person->phone) }}" placeholder="e.g. 0590000000" style="font-family: monospace; border-radius: 8px;">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.gender') }}</label>
            <input class="form-control" name="gender" id="beneficiary-gender" value="{{ old('gender', $person->gender) }}" readonly style="border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);">
          </div>

          {{-- ── القسم 2: السكن والعنوان الحالي ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-map-pin fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">
                  {{ app()->getLocale() === 'ar' ? 'العنوان الحالي ومكان النزوح' : 'Current Location & Address' }}
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد المنطقة والحي وتفاصيل عنوان السكن ومكان النزوح الحالي' : 'Select area, zone and specify displacement location' }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.areas') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="area_id" required style="border-radius: 8px;">
              @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(old('area_id', $person->area_id) == $area->id)>{{ $area->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.zones') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="zone_id" required style="border-radius: 8px;">
              @foreach ($zones as $zone)
                <option value="{{ $zone->id }}" @selected(old('zone_id', $person->zone_id) == $zone->id)>{{ $zone->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.status') }}</label>
            <select class="form-select" name="status" style="border-radius: 8px;">
              @foreach ($personStatusLabels as $status => $label)
                <option value="{{ $status }}" @selected(old('status', $person->status?->value ?? $person->status ?? 'not-approved') === $status)>
                  {{ __('relief.statuses.' . $status, [], null) !== 'relief.statuses.' . $status ? __('relief.statuses.' . $status) : $label }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-8">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.housing_address') }}</label>
            <input class="form-control" name="housing_address" id="beneficiary-housing-address" value="{{ old('housing_address', $person->housing_address) }}" readonly style="border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? 'مكان النزوح الحالي' : 'Displacement Place' }}</label>
            <input class="form-control" name="displacement_place" value="{{ old('displacement_place', $person->displacement_place) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: مخيم رقم 5' : 'e.g. Camp 5' }}" style="border-radius: 8px;">
          </div>

          {{-- ── القسم 3: الحالة الصحية والاجتماعية ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-warning rounded-2 text-warning" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-activity fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.health_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'سجل الحالة الاجتماعية، وتاريخ الميلاد، والوضع الصحي وأضرار الحرب' : 'Record marital status, date of birth, health condition, and housing damage' }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.marital_status') }}</label>
            <select class="form-select" name="marital_status" style="border-radius: 8px;">
              <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحالة الاجتماعية' : 'Select Marital Status' }}</option>
              @foreach ($maritalStatuses as $status)
                <option value="{{ $status }}" @selected(old('marital_status', $person->marital_status) === $status)>
                  {{ __('relief.marital_statuses.' . $status, [], null) !== 'relief.marital_statuses.' . $status ? __('relief.marital_statuses.' . $status) : ($maritalStatusLabels[$status] ?? $status) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.dob') }}</label>
            <input class="form-control" type="date" name="date_of_birth" id="beneficiary-date-of-birth" value="{{ old('date_of_birth', optional($person->date_of_birth)->format('Y-m-d')) }}" style="font-family: monospace; border-radius: 8px;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.health_status') }}</label>
            <select class="form-select" name="health_status" style="border-radius: 8px;">
              <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الوضع الصحي' : 'Select Health Condition' }}</option>
              @foreach ($healthStatuses as $status)
                <option value="{{ $status }}" @selected(old('health_status', $person->health?->health_status) === $status)>
                  {{ __('relief.health_statuses.' . $status, [], null) !== 'relief.health_statuses.' . $status ? __('relief.health_statuses.' . $status) : ($healthStatusLabels[$status] ?? $status) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('relief.damage_type') }}</label>
            <select class="form-select" name="damage_type" style="border-radius: 8px;">
              <option value="">{{ app()->getLocale() === 'ar' ? 'اختر نوع الضرر' : 'Select Damage Type' }}</option>
              @foreach ($damageTypes as $type)
                <option value="{{ $type }}" @selected(old('damage_type', $person->health?->damage_type) === $type)>
                  {{ __('relief.damage_types.' . $type, [], null) !== 'relief.damage_types.' . $type ? __('relief.damage_types.' . $type) : ($damageTypeLabels[$type] ?? $type) }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- ── القسم 4: أفراد العائلة ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <div class="d-flex align-items-center gap-2">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                  <i class="ti ti-users-group fs-5"></i>
                </span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.family_members') }}</h6>
                  <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'يمكنك تسجيل الزوجات والأبناء التابعين للمستفيد وسحب بياناتهم تلقائياً' : 'Register family dependents and query their data automatically' }}
                  </p>
                </div>
              </div>
              <button class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 px-3 py-1.5" type="button" id="add-family-member-btn" style="border-radius: 8px; font-weight: 600;">
                <i class="ti ti-plus fs-6"></i> {{ __('relief.add_member') }}
              </button>
            </div>
          </div>

          <div class="col-12" id="family-members-wrapper"></div>

          {{-- أزرار حفظ وإلغاء الفورم --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.people.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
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

{{-- ── قالب فرعي لإضافة فرد عائلة ديناميكياً ── --}}
<template id="family-member-template">
  <div class="card border member-card mb-4" style="border-radius: 12px !important; border: 1px solid var(--ds-border, #e5eaf1) !important; background: #fafbfc; box-shadow: 0 4px 12px rgba(15,23,42,0.02); overflow: hidden;">
    <div class="card-body p-4">
      
      {{-- ترويسة بطاقة الفرد --}}
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom" style="border-color: #e5eaf1;">
        <h6 class="mb-0 fw-bold d-flex align-items-center gap-2" style="color: var(--ds-text, #0f172a); font-size: 0.9rem;">
          <span class="badge bg-primary rounded-pill px-2.5 py-1">{{ app()->getLocale() === 'ar' ? 'تابع جديد' : 'New Dependent' }}</span>
          {{ app()->getLocale() === 'ar' ? 'أدخل رقم هوية الفرد المكون من 9 أرقام لجلب بياناته تلقائياً' : 'Enter 9-digit national ID to query dependent info' }}
        </h6>
        <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 remove-member-btn" style="border-radius: 6px;">
          <i class="ti ti-trash fs-6"></i>{{ __('relief.remove_member') }}
        </button>
      </div>

      <div class="row g-3">
        
        {{-- رقم الهوية والاستعلام التلقائي --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.id_number') }} <span class="text-danger">*</span></label>
          <input class="form-control member-id-number" data-field="id_number" inputmode="numeric" maxlength="9" placeholder="9 digits" style="font-family: monospace; border-radius: 8px;">
          <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'يتم الاستعلام التلقائي عند اكتمال 9 أرقام.' : 'Auto queries upon 9 digits.' }}</small>
          <div class="lookup-message mt-2"></div>
        </div>
        
        {{-- الاسم الكامل للتابع --}}
        <div class="col-md-8">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.full_name') }}</label>
          <input class="form-control member-full-name" readonly style="font-weight: 700; border-radius: 8px; background-color: #f1f5f9;">
        </div>

        <input type="hidden" class="member-sgaza-matched" data-field="is_sgaza_matched" value="0">

        {{-- الاسم المفصل للتابع --}}
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.first_name') }}</label>
          <input class="form-control member-name" data-field="first_name" style="border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.second_name') }}</label>
          <input class="form-control member-name" data-field="second_name" style="border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.third_name') }}</label>
          <input class="form-control member-name" data-field="third_name" style="border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.last_name') }}</label>
          <input class="form-control member-name" data-field="last_name" style="border-radius: 8px;">
        </div>

        {{-- تفاصيل إضافية للتابع --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ app()->getLocale() === 'ar' ? 'اسم الأم' : 'Mother Name' }}</label>
          <input class="form-control" data-field="mother_name" style="border-radius: 8px;">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.relationship') }} <span class="text-danger">*</span></label>
          <select class="form-select" data-field="relationship" style="border-radius: 8px;">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر صلة القرابة' : 'Select Relationship' }}</option>
            @foreach ($familyRelationships as $relationship)
              <option value="{{ $relationship }}">
                {{ __('relief.relationships.' . $relationship, [], null) !== 'relief.relationships.' . $relationship ? __('relief.relationships.' . $relationship) : ($familyRelationshipLabels[$relationship] ?? $relationship) }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.gender') }}</label>
          <input class="form-control" data-field="gender" readonly style="border-radius: 8px; background-color: #f1f5f9;">
        </div>

        {{-- تفاصيل ديموغرافية للتابع --}}
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.dob') }}</label>
          <input class="form-control" type="date" data-field="date_of_birth" style="font-family: monospace; border-radius: 8px;">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.marital_status') }}</label>
          <select class="form-select" data-field="marital_status" style="border-radius: 8px;">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحالة الاجتماعية' : 'Select Marital Status' }}</option>
            @foreach ($maritalStatuses as $status)
              <option value="{{ $status }}">
                {{ __('relief.marital_statuses.' . $status, [], null) !== 'relief.marital_statuses.' . $status ? __('relief.marital_statuses.' . $status) : ($maritalStatusLabels[$status] ?? $status) }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.health_status') }}</label>
          <select class="form-select" data-field="health_status" style="border-radius: 8px;">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الوضع الصحي' : 'Select Health Condition' }}</option>
            @foreach ($healthStatuses as $status)
              <option value="{{ $status }}">
                {{ __('relief.health_statuses.' . $status, [], null) !== 'relief.health_statuses.' . $status ? __('relief.health_statuses.' . $status) : ($healthStatusLabels[$status] ?? $status) }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.damage_type') }}</label>
          <select class="form-select" data-field="damage_type" style="border-radius: 8px;">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر نوع الضرر' : 'Select Damage Type' }}</option>
            @foreach ($damageTypes as $type)
              <option value="{{ $type }}">
                {{ __('relief.damage_types.' . $type, [], null) !== 'relief.damage_types.' . $type ? __('relief.damage_types.' . $type) : ($damageTypeLabels[$type] ?? $type) }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-12">
          <label class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--ds-text-soft, #334155);">{{ __('relief.housing_address') }}</label>
          <input class="form-control" data-field="housing_address" readonly style="border-radius: 8px; background-color: #f1f5f9;">
        </div>
      </div>

    </div>
  </div>
</template>

<script>
const sgazaLookupUrl = @json(route('relief.sgaza.lookup'));
const initialFamilyMembers = @json($familyMembers);
const isArLocale = @json(app()->getLocale() === 'ar');
let familyMemberIndex = 0;

function digitsOnly(value) {
  return (value || '').replace(/\D+/g, '');
}

function updateFullName(parts, target) {
  target.value = [parts.first_name, parts.second_name, parts.third_name, parts.last_name].filter(Boolean).join(' ');
}

function renderLookupMessage(container, type, text) {
  container.innerHTML = text ? `<div class="alert alert-${type} d-flex align-items-center gap-2 py-2 px-3 mb-0" style="border-radius: 8px; font-size: 0.85rem;"><i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-circle'} fs-5"></i><span>${text}</span></div>` : '';
}

function setNameLockState(container, selector, matched) {
  container.querySelectorAll(selector).forEach((input) => {
    input.readOnly = matched;
  });
}

async function lookupSgaza(idNumber) {
  const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, {
    headers: { 'Accept': 'application/json' }
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(data.message || (isArLocale ? 'لم يتم العثور على بيانات في سجل sgaza.' : 'No record found in lookup registry.'));
  }

  return data.data;
}

function attachAutoLookup(input, handler) {
  let lastFetchedValue = '';

  input.addEventListener('input', async () => {
    const normalized = digitsOnly(input.value);
    input.value = normalized;

    if (normalized.length < 9) {
      lastFetchedValue = '';
      handler.reset();
      return;
    }

    if (normalized.length > 9) {
      return;
    }

    if (normalized === lastFetchedValue) {
      return;
    }

    lastFetchedValue = normalized;
    await handler.lookup(normalized);
  });
}

function updateBeneficiaryFullName() {
  updateFullName({
    first_name: document.getElementById('beneficiary-first-name').value,
    second_name: document.getElementById('beneficiary-second-name').value,
    third_name: document.getElementById('beneficiary-third-name').value,
    last_name: document.getElementById('beneficiary-last-name').value,
  }, document.getElementById('beneficiary-full-name'));
}

function clearBeneficiaryLookupMessage() {
  renderLookupMessage(document.getElementById('beneficiary-lookup-message'), '', '');
}

function setBeneficiaryLockState(matched) {
  setNameLockState(document, '.beneficiary-name', matched);
}

function resetBeneficiaryLookupState() {
  document.getElementById('beneficiary-is-sgaza-matched').value = '0';
  document.getElementById('beneficiary-origin-gov-id').value = '';
  document.getElementById('beneficiary-origin-reg-id').value = '';
  clearBeneficiaryLookupMessage();
  setBeneficiaryLockState(false);
}

function setBeneficiaryLookupSuccess(message) {
  renderLookupMessage(document.getElementById('beneficiary-lookup-message'), 'success', message);
}

function setBeneficiaryLookupWarning(message) {
  renderLookupMessage(document.getElementById('beneficiary-lookup-message'), 'warning', message);
}

function applyBeneficiaryLookupData(data) {
  document.getElementById('beneficiary-first-name').value = data.first_name || '';
  document.getElementById('beneficiary-second-name').value = data.second_name || '';
  document.getElementById('beneficiary-third-name').value = data.third_name || '';
  document.getElementById('beneficiary-last-name').value = data.last_name || '';
  document.getElementById('beneficiary-mother-name').value = data.mother_name || '';
  document.getElementById('beneficiary-gender').value = data.gender || '';
  document.getElementById('beneficiary-date-of-birth').value = data.date_of_birth || '';
  document.getElementById('beneficiary-housing-address').value = data.housing_address || '';
  document.getElementById('beneficiary-is-sgaza-matched').value = '1';
  document.getElementById('beneficiary-origin-gov-id').value = data.origin_gov_id || '';
  document.getElementById('beneficiary-origin-reg-id').value = data.origin_reg_id || '';

  const maritalSelect = document.querySelector('select[name="marital_status"]');
  if (maritalSelect && data.marital_status) {
    maritalSelect.value = data.marital_status;
  }

  setBeneficiaryLockState(true);
  updateBeneficiaryFullName();
  setBeneficiaryLookupSuccess(isArLocale ? 'تم استيراد بيانات المستفيد من السجل بنجاح.' : 'Beneficiary records retrieved successfully.');
}

function buildFamilyMemberCard(data, index) {
  const template = document.getElementById('family-member-template');
  const clone = template.content.cloneNode(true);
  const card = clone.querySelector('.member-card');

  card.dataset.index = index;

  card.querySelectorAll('[data-field]').forEach((input) => {
    const field = input.dataset.field;
    input.name = `family_members[${index}][${field}]`;
    if (data[field] !== undefined && data[field] !== null) {
      input.value = data[field];
    }
  });

  const fullNameInput = card.querySelector('.member-full-name');
  const idNumberInput = card.querySelector('.member-id-number');
  const messageBox = card.querySelector('.lookup-message');

  const updateCardFullName = () => {
    updateFullName({
      first_name: card.querySelector('[data-field="first_name"]').value,
      second_name: card.querySelector('[data-field="second_name"]').value,
      third_name: card.querySelector('[data-field="third_name"]').value,
      last_name: card.querySelector('[data-field="last_name"]').value,
    }, fullNameInput);
  };

  card.querySelectorAll('.member-name').forEach((input) => {
    input.addEventListener('input', updateCardFullName);
  });

  const resetLookupState = () => {
    card.querySelector('[data-field="is_sgaza_matched"]').value = '0';
    renderLookupMessage(messageBox, '', '');
    setNameLockState(card, '.member-name', false);
  };

  attachAutoLookup(idNumberInput, {
    reset: resetLookupState,
    lookup: async (idNumber) => {
      try {
        const result = await lookupSgaza(idNumber);
        card.querySelector('[data-field="first_name"]').value = result.first_name || '';
        card.querySelector('[data-field="second_name"]').value = result.second_name || '';
        card.querySelector('[data-field="third_name"]').value = result.third_name || '';
        card.querySelector('[data-field="last_name"]').value = result.last_name || '';
        card.querySelector('[data-field="mother_name"]').value = result.mother_name || '';
        card.querySelector('[data-field="gender"]').value = result.gender || '';
        card.querySelector('[data-field="date_of_birth"]').value = result.date_of_birth || '';
        card.querySelector('[data-field="housing_address"]').value = result.housing_address || '';
        card.querySelector('[data-field="is_sgaza_matched"]').value = '1';

        const maritalStatusSelect = card.querySelector('[data-field="marital_status"]');
        if (maritalStatusSelect && result.marital_status) {
          maritalStatusSelect.value = result.marital_status;
        }

        setNameLockState(card, '.member-name', true);
        updateCardFullName();
        renderLookupMessage(messageBox, 'success', isArLocale ? 'تم استيراد بيانات التابع بنجاح.' : 'Dependent data retrieved successfully.');
      } catch (error) {
        resetLookupState();
        renderLookupMessage(messageBox, 'warning', error.message);
      }
    }
  });

  card.querySelector('.remove-member-btn').addEventListener('click', () => {
    card.remove();
  });

  updateCardFullName();
  if (data.is_sgaza_matched) {
    setNameLockState(card, '.member-name', true);
  }

  return card;
}

function addFamilyMember(data = {}) {
  const container = document.getElementById('family-members-wrapper');
  container.appendChild(buildFamilyMemberCard(data, familyMemberIndex));
  familyMemberIndex++;
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.beneficiary-name').forEach((input) => {
    input.addEventListener('input', updateBeneficiaryFullName);
  });

  const beneficiaryIdInput = document.getElementById('beneficiary-id-number');
  if (beneficiaryIdInput) {
    attachAutoLookup(beneficiaryIdInput, {
      reset: resetBeneficiaryLookupState,
      lookup: async (idNumber) => {
        try {
          const data = await lookupSgaza(idNumber);
          applyBeneficiaryLookupData(data);
        } catch (error) {
          resetBeneficiaryLookupState();
          setBeneficiaryLookupWarning(error.message);
        }
      }
    });
  }

  const addMemberButton = document.getElementById('add-family-member-btn');
  if (addMemberButton) {
    addMemberButton.addEventListener('click', () => addFamilyMember());
  }

  if (Array.isArray(initialFamilyMembers) && initialFamilyMembers.length > 0) {
    initialFamilyMembers.forEach((member) => addFamilyMember(member));
  }

  if (document.getElementById('beneficiary-is-sgaza-matched').value === '1') {
    setBeneficiaryLockState(true);
  }

  updateBeneficiaryFullName();
});
</script>
@endsection
