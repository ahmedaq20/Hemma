@extends('layouts.app')

@php
  $pageTitle = __('kitchens.add_inventory_log');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-10 col-xl-9 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-archive text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل حركات المخزون من إدخال وإخراج للمواد في المطابخ' : 'Record inventory inbound and outbound material transactions for kitchens' }}
          </p>
        </div>
        <a href="{{ route('kitchens.inventory-logs.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf

          {{-- ── القسم 1: تفاصيل الحركة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-transfer-in fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('kitchens.movement_details') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد المطبخ والمادة ونوع الحركة والكمية المسجلة' : 'Specify kitchen, item, transaction type and quantity' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.kitchen') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="kitchen_id" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مطبخ --' : '-- Select Kitchen --' }}</option>
                @foreach ($kitchens as $kitchen)
                  <option value="{{ $kitchen->id }}" @selected(old('kitchen_id') == $kitchen->id)>{{ $kitchen->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.resource') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="resource_id" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مادة --' : '-- Select Material --' }}</option>
                @foreach ($resources as $resource)
                  <option value="{{ $resource->id }}" @selected(old('resource_id') == $resource->id)>
                    {{ $resource->name }} ({{ $resource->unit }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.movement_type') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="type" required style="border-radius: 8px;">
                @foreach ($types as $type)
                  <option value="{{ $type }}" @selected(old('type', 'in') === $type)>
                    {{ __('kitchens.movement_types.' . $type, [], null) !== 'kitchens.movement_types.' . $type ? __('kitchens.movement_types.' . $type) : ($typeLabels[$type] ?? $type) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('kitchens.quantity') }} <span class="text-danger">*</span>
              </label>
              <input type="number" min="0.01" step="0.01" class="form-control" name="quantity" value="{{ old('quantity') }}" required placeholder="25.5" style="font-family: monospace; border-radius: 8px;">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">{{ __('common.notes') }}</label>
              <textarea class="form-control" name="notes" rows="3" placeholder="{{ app()->getLocale() === 'ar' ? 'أضف أي ملاحظات توضيحية عن هذه الحركة...' : 'Add any additional transaction notes...' }}" style="border-radius: 8px;">{{ old('notes') }}</textarea>
            </div>
          </div>

          {{-- أزرار الإجراءات ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('kitchens.inventory-logs.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
              <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
