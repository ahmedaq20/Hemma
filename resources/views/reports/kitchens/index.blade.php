@extends('layouts.app')

@php($pageTitle = 'تقارير المطابخ')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">تقارير المطابخ التشغيلية</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">متابعة المخزون، الاستهلاك، وأداء الطلبات بفلاتر وتصدير مباشر.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('kitchens.reports.export-inventory', request()->query()) }}" class="btn btn-outline-success d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> المخزون CSV
    </a>
    <a href="{{ route('kitchens.reports.export-orders', request()->query()) }}" class="btn btn-outline-info d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> الطلبات CSV
    </a>
    <a href="{{ route('kitchens.reports.export-consumption', request()->query()) }}" class="btn btn-outline-warning d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> الاستهلاك CSV
    </a>
    <a href="{{ route('kitchens.reports.print', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-printer fs-5"></i>طباعة
    </a>
  </div>
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">تصفية التقرير</h6>
    </div>
    <form method="GET" action="{{ route('kitchens.reports.index') }}" class="row g-3 align-items-end">
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">المطبخ</label>
        <select class="form-select" name="kitchen_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">الكل</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">المادة</label>
        <select class="form-select" name="resource_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">الكل</option>
          @foreach ($resources as $resource)
            <option value="{{ $resource->id }}" @selected(($filters['resource_id'] ?? null) == $resource->id)>{{ $resource->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">النوع</label>
        <select class="form-select" name="type" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">الكل</option>
          <option value="in" @selected(($filters['type'] ?? null) === 'in')>{{ $inventoryTypeLabels['in'] ?? 'إدخال' }}</option>
          <option value="out" @selected(($filters['type'] ?? null) === 'out')>{{ $inventoryTypeLabels['out'] ?? 'صرف' }}</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">حالة الطلب</label>
        <select class="form-select" name="order_status" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">الكل</option>
          @foreach (config('massar.order_statuses', []) as $status)
            <option value="{{ $status }}" @selected(($filters['order_status'] ?? null) === $status)>{{ $orderStatusLabels[$status] ?? $status }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-1">
        <label class="form-label fw-bold text-dark mb-2">من</label>
        <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
      </div>
      <div class="col-md-1">
        <label class="form-label fw-bold text-dark mb-2">إلى</label>
        <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
          <i class="ti ti-search fs-5"></i>فلترة
        </button>
      </div>
    </form>
  </div>
</div>

<div class="row g-6 mb-4">

  @foreach ([
    ['label' => 'عدد المطابخ', 'sub' => 'المسجلة في النظام', 'value' => $summary['kitchens'], 'icon' => 'ti ti-building-store', 'bg' => 'rgba(68, 126, 242, 0.1)', 'text' => '#447ef2'],
    ['label' => 'إجمالي الإدخال', 'sub' => 'كميات مستلمة فعلياً', 'value' => $summary['inventory_in'], 'icon' => 'ti ti-arrow-down', 'bg' => 'rgba(40, 199, 111, 0.1)', 'text' => '#28c76f'],
    ['label' => 'إجمالي الصرف', 'sub' => 'كميات منصرفة للطلبات', 'value' => $summary['inventory_out'], 'icon' => 'ti ti-arrow-up', 'bg' => 'rgba(255, 159, 67, 0.1)', 'text' => '#ff9f43'],
    ['label' => 'إجمالي الطلبات', 'sub' => 'حركات الطلب', 'value' => $summary['orders_total'], 'icon' => 'ti ti-list-check', 'bg' => 'rgba(0, 207, 232, 0.1)', 'text' => '#00cfe8'],
    ['label' => 'طلبات قيد الانتظار', 'sub' => 'في انتظار التنفيذ', 'value' => $summary['orders_pending'], 'icon' => 'ti ti-clock', 'bg' => 'rgba(130, 134, 139, 0.1)', 'text' => '#82868b'],
    ['label' => 'طلبات مسلّمة', 'sub' => 'تم التسليم والخصم', 'value' => $summary['orders_delivered'], 'icon' => 'ti ti-check', 'bg' => 'rgba(40, 199, 111, 0.1)', 'text' => '#28c76f'],
    ['label' => 'تنبيهات نقص المخزون', 'sub' => 'تجاوز حد التنبيه', 'value' => $summary['low_stock_items'], 'icon' => 'ti ti-alert-triangle', 'bg' => 'rgba(234, 84, 85, 0.1)', 'text' => '#ea5455'],
  ] as $card)
    <div class="col-md-6 col-lg-4 col-xl-3">
      <div class="premium-stat-card card h-100" style="border-radius: 12px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02); transition: all 0.3s ease;">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px; border-radius: 10px; background-color: {{ $card['bg'] }}; color: {{ $card['text'] }};">
              <i class="{{ $card['icon'] }} fs-4"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;">{{ $card['label'] }}</h6>
              <small class="text-muted" style="font-size: 0.8rem;">{{ $card['sub'] }}</small>
            </div>
          </div>
          <h3 class="fw-bolder mb-0 text-dark" style="font-size: 1.6rem;">
            {{ rtrim(rtrim(number_format((float) $card['value'], 2, '.', ','), '0'), '.') }}
          </h3>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="row g-6 mb-4">
  <div class="col-xl-8">
    <div class="card h-100" style="border-radius: 16px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-header border-bottom p-4 d-flex align-items-center gap-3">
        <div class="d-flex justify-content-center align-items-center rounded-3 flex-shrink-0" style="width: 42px; height: 42px; background-color: rgba(68, 126, 242, 0.1); color: #447ef2;">
          <i class="ti ti-chart-area-line fs-4"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">منحنى حركة المخزون</h5>
          <small class="text-muted">مقارنة يومية بين إجمالي الإدخال والصرف.</small>
        </div>
      </div>
      <div class="card-body p-4"><div id="kitchens-inventory-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100" style="border-radius: 16px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-header border-bottom p-4 d-flex align-items-center gap-3">
        <div class="d-flex justify-content-center align-items-center rounded-3 flex-shrink-0" style="width: 42px; height: 42px; background-color: rgba(0, 207, 232, 0.1); color: #00cfe8;">
          <i class="ti ti-chart-bar fs-4"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">الطلبات حسب المطبخ</h5>
          <small class="text-muted">توزيع إجمالي الطلبات على المطابخ.</small>
        </div>
      </div>
      <div class="card-body p-4"><div id="kitchens-orders-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container mb-0">
      <div class="p-4 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-danger rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-alert-triangle fs-4 text-danger"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">تنبيهات نقص المخزون</h5>
          <small class="text-muted">مواد اقتربت من أو تجاوزت الحد الأدنى.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في التنبيهات">
          <thead>
            <tr>
              <th><span class="th-content">المطبخ</span></th>
              <th><span class="th-content">المادة</span></th>
              <th><span class="th-content">الرصيد</span></th>
              <th><span class="th-content">الحد</span></th>
              <th><span class="th-content">الوحدة</span></th>
              <th><span class="th-content">الحالة</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($low_stock_alerts as $row)
              <tr>
                <td>{{ $row->kitchen_name }}</td>
                <td>{{ $row->resource_name }}</td>
                <td>{{ rtrim(rtrim(number_format((float) $row->quantity, 2, '.', ''), '0'), '.') }}</td>
                <td>{{ rtrim(rtrim(number_format((float) $row->minimum_quantity, 2, '.', ''), '0'), '.') }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td><span class="badge bg-label-danger px-3" style="border-radius: 6px;">منخفض</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">لا توجد تنبيهات نقص ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="premium-table-container mb-0">
      <div class="p-4 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-warning rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-chart-dots fs-4 text-warning"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">معدل الاستهلاك اليومي</h5>
          <small class="text-muted">المعدل محسوب بناءً على {{ $consumption_period_days }} يوم نشاط.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في الاستهلاك">
          <thead>
            <tr>
              <th><span class="th-content">المادة</span></th>
              <th><span class="th-content">الوحدة</span></th>
              <th><span class="th-content">الصرف</span></th>
              <th><span class="th-content">الأيام</span></th>
              <th><span class="th-content">المعدل</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($avg_daily_consumption as $row)
              <tr>
                <td>{{ $row->resource_name }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td>{{ rtrim(rtrim(number_format((float) $row->total_out, 2, '.', ''), '0'), '.') }}</td>
                <td>{{ (int) $row->active_days }}</td>
                <td>{{ rtrim(rtrim(number_format((float) $row->avg_daily, 2, '.', ''), '0'), '.') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-muted">لا توجد بيانات استهلاك ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container mb-0">
      <div class="p-4 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-flame fs-4 text-primary"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">أكثر المواد استهلاكًا</h5>
          <small class="text-muted">المواد الأعلى صرفاً في المطابخ.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن مادة">
          <thead>
            <tr>
              <th><span class="th-content">المادة</span></th>
              <th><span class="th-content">الوحدة</span></th>
              <th><span class="th-content">الاستهلاك</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($consumption_by_resource as $row)
              <tr>
                <td>{{ $row->resource_name }}</td>
                <td>{{ $row->resource_unit }}</td>
                <td>{{ rtrim(rtrim(number_format((float) $row->consumed, 2, '.', ''), '0'), '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="premium-table-container mb-0">
      <div class="p-4 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-success rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-box fs-4 text-success"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">رصيد المخزون الحالي</h5>
          <small class="text-muted">الكميات المتوفرة حالياً في كل مطبخ.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن رصيد">
          <thead>
            <tr>
              <th><span class="th-content">المطبخ</span></th>
              <th><span class="th-content">المادة</span></th>
              <th><span class="th-content">الرصيد</span></th>
              <th><span class="th-content">الوحدة</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($stocks as $kitchen)
              @foreach ($kitchen->resources as $resource)
                <tr>
                  <td>{{ $kitchen->name }}</td>
                  <td>{{ $resource->name }}</td>
                  <td>{{ rtrim(rtrim(number_format((float) $resource->pivot->quantity, 2, '.', ''), '0'), '.') }}</td>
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

@push('styles')
<style>
  .premium-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08) !important;
    border-color: #cbd5e1 !important;
  }
</style>
@endpush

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
