@extends('layouts.app')

@php
  $pageTitle = $resource->exists ? __('kitchens.edit_resource') . ': ' . $resource->name : __('kitchens.add_resource');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-md-10 col-lg-8 mx-auto">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-meat text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل وتحديث بيانات المواد الخام والمستلزمات المستخدمة في المطابخ' : 'Register and manage raw food materials and kitchen supply resources' }}
          </p>
        </div>
        <a href="{{ route('kitchens.resources.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: بيانات المادة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-box fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('kitchens.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد اسم المادة ونوعها ووحدة القياس المستخدمة' : 'Specify material name, category type and unit of measure' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            {{-- اسم المادة --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.resource_name') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="name" value="{{ old('name', $resource->name) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: طحين أبيض' : 'e.g. White Flour' }}" style="border-radius: 8px;">
            </div>

            {{-- النوع --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.type') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="type" required style="border-radius: 8px;">
                @foreach ($resourceTypes as $type)
                  <option value="{{ $type }}" @selected(old('type', $resource->type ?: 'food') === $type)>
                    {{ __('kitchens.resource_types.' . $type, [], null) !== 'kitchens.resource_types.' . $type ? __('kitchens.resource_types.' . $type) : ($resourceTypeLabels[$type] ?? $type) }}
                  </option>
                @endforeach
              </select>
            </div>

            {{-- الوحدة --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.unit') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="unit" value="{{ old('unit', $resource->unit) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'كغم / صندوق / لتر' : 'kg / box / liter' }}" required style="border-radius: 8px;">
            </div>
          </div>

          {{-- أزرار الإجراءات ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('kitchens.resources.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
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
@endsection
