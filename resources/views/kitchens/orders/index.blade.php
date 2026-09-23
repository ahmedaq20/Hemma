@extends('layouts.app')

@php($pageTitle = __('sidebar.kitchen_orders'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.kitchen_orders') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة الطلبات اليومية وحالات التحضير والتسليم.' : 'Manage daily kitchen orders, processing workflows, and fulfillment.' }}
    </p>
  </div>
  @can('manage-kitchen-orders')
    <a href="{{ route('kitchens.orders.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ __('kitchens.add_order') }}
    </a>
  @endcan
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">{{ app()->getLocale() === 'ar' ? 'فلترة الطلبات' : 'Filter Orders' }}</h6>
    </div>
    <form method="GET" action="{{ route('kitchens.orders.index') }}" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label fw-bold text-dark mb-2">{{ __('kitchens.kitchen') }}</label>
        <select class="form-select" name="kitchen_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label fw-bold text-dark mb-2">{{ __('common.status') }}</label>
        <select class="form-select" name="status" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach (config('massar.order_statuses', []) as $status)
            <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>
              {{ __('kitchens.order_statuses.' . $status, [], null) !== 'kitchens.order_statuses.' . $status ? __('kitchens.order_statuses.' . $status) : ($orderStatusLabels[$status] ?? $status) }}
            </option>
          @endforeach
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

<div class="premium-table-container mb-0">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الطلبات' : 'Search orders' }}">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('kitchens.kitchen') }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'عدد المواد' : 'Items Count' }}</span></th>
          <th><span class="th-content">{{ __('common.notes') }}</span></th>
          <th><span class="th-content">{{ __('common.date') }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td><span class="fw-bold">{{ $order->kitchen?->name ?? '-' }}</span></td>
            <td>
              <span class="badge {{ $order->status === 'delivered' ? 'bg-label-success' : ($order->status === 'approved' ? 'bg-label-info' : 'bg-label-warning') }} px-3" style="border-radius: 6px;">
                {{ __('kitchens.order_statuses.' . $order->status, [], null) !== 'kitchens.order_statuses.' . $order->status ? __('kitchens.order_statuses.' . $order->status) : ($orderStatusLabels[$order->status] ?? $order->status) }}
              </span>
            </td>
            <td><span class="fw-semibold">{{ $order->items->count() }}</span></td>
            <td><span class="text-muted" style="font-size: 0.85rem;">{{ \Illuminate\Support\Str::limit($order->notes ?? '-', 40) }}</span></td>
            <td><span class="text-muted" dir="ltr">{{ $order->created_at?->format('Y-m-d H:i') }}</span></td>
            <td class="text-center">
              @can('manage-kitchen-orders')
                <div class="d-flex justify-content-center align-items-center gap-2">
                  <a href="{{ route('kitchens.orders.edit', $order) }}" class="btn btn-sm btn-icon rounded-circle action-btn-edit" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                    <i class="ti ti-edit fs-5"></i>
                  </a>
                  @if ($order->status !== 'delivered')
                    <form action="{{ route('kitchens.orders.status', $order) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="delivered">
                      <button class="btn btn-sm btn-icon rounded-circle action-btn-deliver" type="submit" data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'تسليم وخصم مخزون' : 'Deliver & Deduct Stock' }}">
                        <i class="ti ti-check fs-5"></i>
                      </button>
                    </form>
                  @endif
                  <div class="action-btn-delete">
                    <x-delete-form :action="route('kitchens.orders.destroy', $order)" />
                  </div>
                </div>
              @else
                <span class="text-muted">-</span>
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('styles')
<style>
  .action-btn-edit {
    background-color: rgba(68, 126, 242, 0.1) !important;
    color: #447ef2 !important;
    transition: all 0.2s ease;
  }
  .action-btn-edit:hover {
    background-color: #447ef2 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(68, 126, 242, 0.3) !important;
  }
  .action-btn-deliver {
    background-color: rgba(40, 199, 111, 0.1) !important;
    color: #28c76f !important;
    transition: all 0.2s ease;
  }
  .action-btn-deliver:hover {
    background-color: #28c76f !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(40, 199, 111, 0.3) !important;
  }
  .action-btn-delete button {
    background-color: rgba(234, 84, 85, 0.1) !important;
    color: #ea5455 !important;
    border-radius: 50% !important;
    transition: all 0.2s ease;
  }
  .action-btn-delete button:hover {
    background-color: #ea5455 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 84, 85, 0.3) !important;
  }
</style>
@endpush
