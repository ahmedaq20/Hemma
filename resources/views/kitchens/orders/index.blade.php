@extends('layouts.app')

@php($pageTitle = 'طلبات المطابخ')

@section('content')
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">فلترة الطلبات</h5>
    @can('manage-kitchen-orders')
      <a href="{{ route('kitchens.orders.create') }}" class="btn btn-primary">إضافة طلب</a>
    @endcan
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('kitchens.orders.index') }}" class="row g-3">
      <div class="col-md-5">
        <label class="form-label">المطبخ</label>
        <select class="form-select" name="kitchen_id">
          <option value="">الكل</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label">الحالة</label>
        <select class="form-select" name="status">
          <option value="">الكل</option>
          @foreach (config('massar.order_statuses', []) as $status)
            <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>{{ $orderStatusLabels[$status] ?? $status }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <label class="form-label">&nbsp;</label>
        <button class="btn btn-primary" type="submit">فلترة</button>
      </div>
    </form>
  </div>
</div>

<div class="card massar-table-card">
  <div class="card-header"><h5 class="card-title mb-0">قائمة الطلبات</h5></div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الطلبات" data-head-label="طلبات المطابخ">
      <thead>
        <tr>
          <th>#</th>
          <th>المطبخ</th>
          <th>الحالة</th>
          <th>عدد المواد</th>
          <th>الملاحظات</th>
          <th>تاريخ الإنشاء</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->kitchen?->name ?? '-' }}</td>
            <td>
              <span class="badge {{ $order->status === 'delivered' ? 'bg-label-success' : ($order->status === 'approved' ? 'bg-label-info' : 'bg-label-warning') }}">
                {{ $orderStatusLabels[$order->status] ?? $order->status }}
              </span>
            </td>
            <td>{{ $order->items->count() }}</td>
            <td>{{ \Illuminate\Support\Str::limit($order->notes ?? '-', 40) }}</td>
            <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
            <td>
              @can('manage-kitchen-orders')
                <div class="d-flex align-items-center gap-1">
                  <a href="{{ route('kitchens.orders.edit', $order) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  @if ($order->status !== 'delivered')
                    <form action="{{ route('kitchens.orders.status', $order) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="delivered">
                      <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill btn-text-success" type="submit" data-bs-toggle="tooltip" title="تسليم وخصم مخزون">
                        <i class="ti ti-check"></i>
                      </button>
                    </form>
                  @endif
                  <x-delete-form :action="route('kitchens.orders.destroy', $order)" />
                </div>
              @else
                -
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

