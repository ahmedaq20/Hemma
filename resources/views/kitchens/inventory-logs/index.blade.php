@extends('layouts.app')

@php($pageTitle = 'حركات المخزون')

@section('content')
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0">فلترة حركات المخزون</h5>
    </div>
    @can('manage-kitchen-inventory')
      <a href="{{ route('kitchens.inventory-logs.create') }}" class="btn btn-primary">إضافة حركة</a>
    @endcan
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('kitchens.inventory-logs.index') }}" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">المطبخ</label>
        <select class="form-select" name="kitchen_id">
          <option value="">الكل</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">المادة</label>
        <select class="form-select" name="resource_id">
          <option value="">الكل</option>
          @foreach ($resources as $resource)
            <option value="{{ $resource->id }}" @selected(($filters['resource_id'] ?? null) == $resource->id)>{{ $resource->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">النوع</label>
        <select class="form-select" name="type">
          <option value="">الكل</option>
          <option value="in" @selected(($filters['type'] ?? null) === 'in')>{{ $inventoryTypeLabels['in'] ?? 'إدخال' }}</option>
          <option value="out" @selected(($filters['type'] ?? null) === 'out')>{{ $inventoryTypeLabels['out'] ?? 'صرف' }}</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <label class="form-label">&nbsp;</label>
        <button class="btn btn-primary" type="submit">فلترة</button>
      </div>
    </form>
  </div>
</div>

<div class="card massar-table-card mb-4">
  <div class="card-header"><h5 class="card-title mb-0">سجل حركات المخزون</h5></div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الحركات" data-head-label="سجل المخزون">
      <thead>
        <tr>
          <th>#</th>
          <th>المطبخ</th>
          <th>المادة</th>
          <th>النوع</th>
          <th>الكمية</th>
          <th>المنفذ</th>
          <th>الملاحظة</th>
          <th>الوقت</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($logs as $log)
          <tr>
            <td>{{ $log->id }}</td>
            <td>{{ $log->kitchen?->name ?? '-' }}</td>
            <td>{{ $log->resource?->name ?? '-' }}</td>
            <td>
              <span class="badge {{ $log->type === 'in' ? 'bg-label-success' : 'bg-label-warning' }}">
                {{ $inventoryTypeLabels[$log->type] ?? $log->type }}
              </span>
            </td>
            <td>{{ $log->quantity }}</td>
            <td>{{ $log->creator?->name ?? '-' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($log->notes ?? '-', 40) }}</td>
            <td>{{ $log->created_at?->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card massar-table-card">
  <div class="card-header"><h5 class="card-title mb-0">الرصيد الحالي لكل مطبخ</h5></div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في الرصيد" data-head-label="الرصيد الحالي">
      <thead>
        <tr>
          <th>المطبخ</th>
          <th>المادة</th>
          <th>الرصيد</th>
          <th>حد التنبيه</th>
          <th>الحالة</th>
          <th>الوحدة</th>
          @can('manage-kitchen-inventory')
            <th class="no-sort">الإجراءات</th>
          @endcan
        </tr>
      </thead>
      <tbody>
        @foreach ($stocks as $kitchen)
          @foreach ($kitchen->resources as $resource)
            <tr>
              <td>{{ $kitchen->name }}</td>
              <td>{{ $resource->name }}</td>
              <td>{{ $resource->pivot->quantity }}</td>
              <td>{{ $resource->pivot->minimum_quantity }}</td>
              <td>
                @if ((float) $resource->pivot->minimum_quantity > 0 && (float) $resource->pivot->quantity <= (float) $resource->pivot->minimum_quantity)
                  <span class="badge bg-label-danger">منخفض</span>
                @else
                  <span class="badge bg-label-success">مستقر</span>
                @endif
              </td>
              <td>{{ $resource->unit }}</td>
              @can('manage-kitchen-inventory')
                <td>
                  <form action="{{ route('kitchens.inventory-logs.threshold', request()->query()) }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="kitchen_id" value="{{ $kitchen->id }}">
                    <input type="hidden" name="resource_id" value="{{ $resource->id }}">
                    <input
                      type="number"
                      step="0.01"
                      min="0"
                      name="minimum_quantity"
                      class="form-control form-control-sm"
                      style="max-width: 110px;"
                      value="{{ $resource->pivot->minimum_quantity }}"
                    >
                    <button type="submit" class="btn btn-sm btn-outline-primary">حفظ</button>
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
