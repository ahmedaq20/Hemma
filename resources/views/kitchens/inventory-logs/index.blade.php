@extends('layouts.app')

@php($pageTitle = __('sidebar.inventory_logs'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.inventory_logs') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'متابعة يومية دقيقة لحركات الإدخال والصرف، وأرصدة المطابخ.' : 'Track daily inbound/outbound inventory flow and kitchen stock levels.' }}
    </p>
  </div>
  @can('manage-kitchen-inventory')
    <a href="{{ route('kitchens.inventory-logs.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ __('kitchens.add_inventory_log') }}
    </a>
  @endcan
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">{{ app()->getLocale() === 'ar' ? 'فلترة حركات المخزون' : 'Filter Movements' }}</h6>
    </div>
    <form method="GET" action="{{ route('kitchens.inventory-logs.index') }}" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label fw-bold text-dark mb-2">{{ __('kitchens.kitchen') }}</label>
        <select class="form-select" name="kitchen_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold text-dark mb-2">{{ __('kitchens.resource') }}</label>
        <select class="form-select" name="resource_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach ($resources as $resource)
            <option value="{{ $resource->id }}" @selected(($filters['resource_id'] ?? null) == $resource->id)>{{ $resource->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">{{ __('kitchens.movement_type') }}</label>
        <select class="form-select" name="type" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          <option value="in" @selected(($filters['type'] ?? null) === 'in')>{{ __('kitchens.movement_types.in', [], null) !== 'kitchens.movement_types.in' ? __('kitchens.movement_types.in') : ($inventoryTypeLabels['in'] ?? 'In') }}</option>
          <option value="out" @selected(($filters['type'] ?? null) === 'out')>{{ __('kitchens.movement_types.out', [], null) !== 'kitchens.movement_types.out' ? __('kitchens.movement_types.out') : ($inventoryTypeLabels['out'] ?? 'Out') }}</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
          <i class="ti ti-search fs-5"></i>{{ __('common.search') }}
        </button>
      </div>
    </form>
  </div>
</div>

<div class="premium-table-container mb-4">
  <div class="p-4 border-bottom d-flex align-items-center gap-3">
    <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
      <i class="ti ti-history fs-4 text-primary"></i>
    </div>
    <div>
      <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'سجل حركات المخزون' : 'Inventory Activity Log' }}</h5>
      <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'العمليات اليومية للإدخال والصرف.' : 'Daily inbound and outbound operational movements.' }}</small>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الحركات' : 'Search movements' }}">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('kitchens.kitchen') }}</span></th>
          <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
          <th><span class="th-content">{{ __('kitchens.movement_type') }}</span></th>
          <th><span class="th-content">{{ __('kitchens.quantity') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المنفذ' : 'Operator' }}</span></th>
          <th><span class="th-content">{{ __('common.notes') }}</span></th>
          <th><span class="th-content">{{ __('common.date') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($logs as $log)
          <tr>
            <td>{{ $log->id }}</td>
            <td><span class="fw-bold">{{ $log->kitchen?->name ?? '-' }}</span></td>
            <td>{{ $log->resource?->name ?? '-' }}</td>
            <td>
              <span class="badge {{ $log->type === 'in' ? 'bg-label-success' : 'bg-label-warning' }} px-3" style="border-radius: 6px;">
                {{ __('kitchens.movement_types.' . $log->type, [], null) !== 'kitchens.movement_types.' . $log->type ? __('kitchens.movement_types.' . $log->type) : ($inventoryTypeLabels[$log->type] ?? $log->type) }}
              </span>
            </td>
            <td><span class="fw-semibold">{{ $log->quantity }}</span></td>
            <td><span class="text-muted">{{ $log->creator?->name ?? '-' }}</span></td>
            <td><span class="text-muted" style="font-size: 0.85rem;">{{ \Illuminate\Support\Str::limit($log->notes ?? '-', 40) }}</span></td>
            <td><span class="text-muted" dir="ltr">{{ $log->created_at?->format('Y-m-d H:i') }}</span></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="premium-table-container mb-0">
  <div class="p-4 border-bottom d-flex align-items-center gap-3">
    <div class="bg-label-warning rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
      <i class="ti ti-box fs-4 text-warning"></i>
    </div>
    <div>
      <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'الرصيد الحالي لكل مطبخ' : 'Current Kitchen Stock Levels' }}</h5>
      <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'تتبع الكميات المتوفرة وتعيين حدود التنبيه.' : 'Track on-hand stock and configure threshold warning limits.' }}</small>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الرصيد' : 'Search stock' }}">
      <thead>
        <tr>
          <th><span class="th-content">{{ __('kitchens.kitchen') }}</span></th>
          <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الرصيد' : 'On-Hand Stock' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'حد التنبيه' : 'Alert Threshold' }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th><span class="th-content">{{ __('kitchens.unit') }}</span></th>
          @can('manage-kitchen-inventory')
            <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
          @endcan
        </tr>
      </thead>
      <tbody>
        @foreach ($stocks as $kitchen)
          @foreach ($kitchen->resources as $resource)
            <tr>
              <td><span class="fw-bold">{{ $kitchen->name }}</span></td>
              <td>{{ $resource->name }}</td>
              <td><span class="fw-semibold">{{ $resource->pivot->quantity }}</span></td>
              <td>{{ $resource->pivot->minimum_quantity }}</td>
              <td>
                @if ((float) $resource->pivot->minimum_quantity > 0 && (float) $resource->pivot->quantity <= (float) $resource->pivot->minimum_quantity)
                  <span class="badge bg-label-danger px-3" style="border-radius: 6px;">{{ app()->getLocale() === 'ar' ? 'منخفض' : 'Low Stock' }}</span>
                @else
                  <span class="badge bg-label-success px-3" style="border-radius: 6px;">{{ app()->getLocale() === 'ar' ? 'مستقر' : 'Adequate' }}</span>
                @endif
              </td>
              <td><span class="text-secondary">{{ $resource->unit }}</span></td>
              @can('manage-kitchen-inventory')
                <td class="text-center">
                  <form action="{{ route('kitchens.inventory-logs.threshold', request()->query()) }}" method="POST" class="d-flex justify-content-center align-items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="kitchen_id" value="{{ $kitchen->id }}">
                    <input type="hidden" name="resource_id" value="{{ $resource->id }}">
                    <input
                      type="number"
                      step="0.01"
                      min="0"
                      name="minimum_quantity"
                      class="form-control form-control-sm text-center"
                      style="max-width: 90px; border-radius: 6px;"
                      value="{{ $resource->pivot->minimum_quantity }}"
                    >
                    <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius: 6px; box-shadow: 0 2px 6px rgba(68, 126, 242, 0.3);">{{ __('common.save') }}</button>
                  </form>
                </td>
              @endcan
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
