@extends('layouts.app')

@php($pageTitle = 'تقارير المطابخ')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">تقارير المطابخ التشغيلية</h5>
          <p class="mb-0 text-muted">متابعة المخزون، الاستهلاك، وأداء الطلبات بفلاتر وتصدير مباشر.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('kitchens.reports.export-inventory', request()->query()) }}" class="btn btn-label-secondary">تصدير المخزون CSV</a>
          <a href="{{ route('kitchens.reports.export-orders', request()->query()) }}" class="btn btn-label-secondary">تصدير الطلبات CSV</a>
          <a href="{{ route('kitchens.reports.export-consumption', request()->query()) }}" class="btn btn-label-secondary">تصدير الاستهلاك CSV</a>
          <a href="{{ route('kitchens.reports.print', request()->query()) }}" class="btn btn-primary" target="_blank">نسخة طباعة / PDF</a>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('kitchens.reports.index') }}" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">المطبخ</label>
            <select class="form-select" name="kitchen_id">
              <option value="">الكل</option>
              @foreach ($kitchens as $kitchen)
                <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">المادة</label>
            <select class="form-select" name="resource_id">
              <option value="">الكل</option>
              @foreach ($resources as $resource)
                <option value="{{ $resource->id }}" @selected(($filters['resource_id'] ?? null) == $resource->id)>{{ $resource->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">نوع الحركة</label>
            <select class="form-select" name="type">
              <option value="">الكل</option>
              <option value="in" @selected(($filters['type'] ?? null) === 'in')>{{ $inventoryTypeLabels['in'] ?? 'إدخال' }}</option>
              <option value="out" @selected(($filters['type'] ?? null) === 'out')>{{ $inventoryTypeLabels['out'] ?? 'صرف' }}</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">حالة الطلب</label>
            <select class="form-select" name="order_status">
              <option value="">الكل</option>
              @foreach (config('massar.order_statuses', []) as $status)
                <option value="{{ $status }}" @selected(($filters['order_status'] ?? null) === $status)>{{ $orderStatusLabels[$status] ?? $status }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-1">
            <label class="form-label">من</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-1">
            <label class="form-label">إلى</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'عدد المطابخ', 'value' => $summary['kitchens'], 'icon' => 'ti ti-building-store'],
    ['label' => 'إجمالي الإدخال', 'value' => $summary['inventory_in'], 'icon' => 'ti ti-arrow-down'],
    ['label' => 'إجمالي الصرف', 'value' => $summary['inventory_out'], 'icon' => 'ti ti-arrow-up'],
    ['label' => 'إجمالي الطلبات', 'value' => $summary['orders_total'], 'icon' => 'ti ti-list-check'],
    ['label' => 'طلبات قيد الانتظار', 'value' => $summary['orders_pending'], 'icon' => 'ti ti-clock'],
    ['label' => 'طلبات مسلّمة', 'value' => $summary['orders_delivered'], 'icon' => 'ti ti-check'],
    ['label' => 'تنبيهات نقص المخزون', 'value' => $summary['low_stock_items'], 'icon' => 'ti ti-alert-triangle'],
  ] as $card)
    <div class="col-md-6 col-xl-4">
      <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <span class="text-muted d-block">{{ $card['label'] }}</span>
            <h3 class="mb-0">{{ number_format((float) $card['value'], 2, '.', '') }}</h3>
          </div>
          <i class="{{ $card['icon'] }} ti-lg text-primary"></i>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-xl-8">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">منحنى حركة المخزون</h5></div>
      <div class="card-body"><div id="kitchens-inventory-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">الطلبات حسب المطبخ</h5></div>
      <div class="card-body"><div id="kitchens-orders-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">تنبيهات نقص المخزون</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في التنبيهات">
          <thead>
            <tr><th>المطبخ</th><th>المادة</th><th>الرصيد الحالي</th><th>حد التنبيه</th><th>الوحدة</th><th>الحالة</th></tr>
          </thead>
          <tbody>
            @forelse ($low_stock_alerts as $row)
              <tr>
                <td>{{ $row->kitchen_name }}</td>
                <td>{{ $row->resource_name }}</td>
                <td>{{ number_format((float) $row->quantity, 2, '.', '') }}</td>
                <td>{{ number_format((float) $row->minimum_quantity, 2, '.', '') }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td><span class="badge bg-label-danger">منخفض</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4">لا توجد تنبيهات نقص ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header">
        <h5 class="card-title mb-0">معدل الاستهلاك اليومي</h5>
        <small class="text-muted">المعدل محسوب على {{ $consumption_period_days }} يوم.</small>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في الاستهلاك اليومي">
          <thead>
            <tr><th>المادة</th><th>الوحدة</th><th>إجمالي الصرف</th><th>أيام النشاط</th><th>المعدل اليومي</th></tr>
          </thead>
          <tbody>
            @forelse ($avg_daily_consumption as $row)
              <tr>
                <td>{{ $row->resource_name }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td>{{ number_format((float) $row->total_out, 2, '.', '') }}</td>
                <td>{{ (int) $row->active_days }}</td>
                <td>{{ number_format((float) $row->avg_daily, 2, '.', '') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4">لا توجد بيانات استهلاك ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">أكثر المواد استهلاكًا</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن مادة">
          <thead>
            <tr><th>المادة</th><th>الوحدة</th><th>الاستهلاك</th></tr>
          </thead>
          <tbody>
            @foreach ($consumption_by_resource as $row)
              <tr>
                <td>{{ $row->resource_name }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td>{{ number_format((float) $row->consumed, 2, '.', '') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">رصيد المخزون الحالي</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن رصيد">
          <thead>
            <tr><th>المطبخ</th><th>المادة</th><th>الرصيد</th><th>الوحدة</th></tr>
          </thead>
          <tbody>
            @foreach ($stocks as $kitchen)
              @foreach ($kitchen->resources as $resource)
                <tr>
                  <td>{{ $kitchen->name }}</td>
                  <td>{{ $resource->name }}</td>
                  <td>{{ number_format((float) $resource->pivot->quantity, 2, '.', '') }}</td>
                  <td>{{ $resource->unit }}</td>
                </tr>
              @endforeach
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const inventoryEl = document.querySelector('#kitchens-inventory-chart');
      const ordersEl = document.querySelector('#kitchens-orders-chart');
      const labels = @json($charts['inventory']['labels']);
      const totalIn = @json($charts['inventory']['in']);
      const totalOut = @json($charts['inventory']['out']);
      const orderLabels = @json($charts['orders']['labels']);
      const orderTotals = @json($charts['orders']['totals']);

      if (inventoryEl && labels.length) {
        new ApexCharts(inventoryEl, {
          chart: { type: 'line', height: 340, toolbar: { show: false } },
          series: [
            { name: 'إدخال', data: totalIn },
            { name: 'صرف', data: totalOut }
          ],
          colors: ['#28c76f', '#ea5455'],
          stroke: { width: 3, curve: 'smooth' },
          xaxis: { categories: labels }
        }).render();
      }

      if (ordersEl && orderLabels.length) {
        new ApexCharts(ordersEl, {
          chart: { type: 'bar', height: 340, toolbar: { show: false } },
          series: [{ name: 'عدد الطلبات', data: orderTotals }],
          colors: ['#7367f0'],
          plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
          xaxis: { categories: orderLabels }
        }).render();
      }
    });
  </script>
@endpush
