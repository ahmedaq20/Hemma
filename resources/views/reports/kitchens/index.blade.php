@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.kitchen_reports') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'متابعة المخزون، الاستهلاك، وأداء الطلبات بفلاتر وتصدير مباشر.' : 'Monitor inventory stock levels, consumption rates, and order fulfillment workflows.' }}
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('kitchens.reports.export-inventory', request()->query()) }}" class="btn btn-outline-success d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> {{ app()->getLocale() === 'ar' ? 'المخزون CSV' : 'Inventory CSV' }}
    </a>
    <a href="{{ route('kitchens.reports.export-orders', request()->query()) }}" class="btn btn-outline-info d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> {{ app()->getLocale() === 'ar' ? 'الطلبات CSV' : 'Orders CSV' }}
    </a>
    <a href="{{ route('kitchens.reports.export-consumption', request()->query()) }}" class="btn btn-outline-warning d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> {{ app()->getLocale() === 'ar' ? 'الاستهلاك CSV' : 'Consumption CSV' }}
    </a>
    <a href="{{ route('kitchens.reports.print', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-printer fs-5"></i>{{ __('common.print') }}
    </a>
  </div>
</div>

<!-- Filter Card -->
<div class="card massar-table-card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="ti ti-filter text-primary fs-4"></i>
      <h6 class="fw-bold text-dark mb-0">{{ app()->getLocale() === 'ar' ? 'تصفية التقرير' : 'Filter Report' }}</h6>
    </div>
    <form method="GET" action="{{ route('kitchens.reports.index') }}" class="row g-3 align-items-end">
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">{{ __('kitchens.kitchen') }}</label>
        <select class="form-select" name="kitchen_id" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach ($kitchens as $kitchen)
            <option value="{{ $kitchen->id }}" @selected(($filters['kitchen_id'] ?? null) == $kitchen->id)>{{ $kitchen->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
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
      <div class="col-md-2">
        <label class="form-label fw-bold text-dark mb-2">{{ __('common.status') }}</label>
        <select class="form-select" name="order_status" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
          <option value="">{{ __('common.all') }}</option>
          @foreach (config('massar.order_statuses', []) as $status)
            <option value="{{ $status }}" @selected(($filters['order_status'] ?? null) === $status)>
              {{ __('kitchens.order_statuses.' . $status, [], null) !== 'kitchens.order_statuses.' . $status ? __('kitchens.order_statuses.' . $status) : ($orderStatusLabels[$status] ?? $status) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-1">
        <label class="form-label fw-bold text-dark mb-2">{{ app()->getLocale() === 'ar' ? 'من' : 'From' }}</label>
        <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
      </div>
      <div class="col-md-1">
        <label class="form-label fw-bold text-dark mb-2">{{ app()->getLocale() === 'ar' ? 'إلى' : 'To' }}</label>
        <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
          <i class="ti ti-search fs-5"></i>{{ __('common.search') }}
        </button>
      </div>
    </form>
  </div>
</div>

<div class="row g-6 mb-4">
  @php
    $cards = [
      ['label' => app()->getLocale() === 'ar' ? 'عدد المطابخ' : 'Kitchens Count', 'sub' => app()->getLocale() === 'ar' ? 'المسجلة في النظام' : 'Registered in system', 'value' => $summary['kitchens'], 'icon' => 'ti ti-building-store', 'bg' => 'rgba(68, 126, 242, 0.1)', 'text' => '#447ef2'],
      ['label' => app()->getLocale() === 'ar' ? 'إجمالي الإدخال' : 'Total Inbound', 'sub' => app()->getLocale() === 'ar' ? 'كميات مستلمة فعلياً' : 'Inbound quantity received', 'value' => $summary['inventory_in'], 'icon' => 'ti ti-arrow-down', 'bg' => 'rgba(40, 199, 111, 0.1)', 'text' => '#28c76f'],
      ['label' => app()->getLocale() === 'ar' ? 'إجمالي الصرف' : 'Total Outbound', 'sub' => app()->getLocale() === 'ar' ? 'كميات منصرفة للطلبات' : 'Dispatched quantities', 'value' => $summary['inventory_out'], 'icon' => 'ti ti-arrow-up', 'bg' => 'rgba(255, 159, 67, 0.1)', 'text' => '#ff9f43'],
      ['label' => app()->getLocale() === 'ar' ? 'إجمالي الطلبات' : 'Total Orders', 'sub' => app()->getLocale() === 'ar' ? 'حركات الطلب' : 'All orders', 'value' => $summary['orders_total'], 'icon' => 'ti ti-list-check', 'bg' => 'rgba(0, 207, 232, 0.1)', 'text' => '#00cfe8'],
      ['label' => app()->getLocale() === 'ar' ? 'طلبات قيد الانتظار' : 'Pending Orders', 'sub' => app()->getLocale() === 'ar' ? 'في انتظار التنفيذ' : 'Awaiting fulfillment', 'value' => $summary['orders_pending'], 'icon' => 'ti ti-clock', 'bg' => 'rgba(130, 134, 139, 0.1)', 'text' => '#82868b'],
      ['label' => app()->getLocale() === 'ar' ? 'طلبات مسلّمة' : 'Delivered Orders', 'sub' => app()->getLocale() === 'ar' ? 'تم التسليم والخصم' : 'Fulfilled & stock deducted', 'value' => $summary['orders_delivered'], 'icon' => 'ti ti-check', 'bg' => 'rgba(40, 199, 111, 0.1)', 'text' => '#28c76f'],
      ['label' => app()->getLocale() === 'ar' ? 'تنبيهات نقص المخزون' : 'Low Stock Alerts', 'sub' => app()->getLocale() === 'ar' ? 'تجاوز حد التنبيه' : 'Below safety threshold', 'value' => $summary['low_stock_items'], 'icon' => 'ti ti-alert-triangle', 'bg' => 'rgba(234, 84, 85, 0.1)', 'text' => '#ea5455'],
    ];
  @endphp

  @foreach ($cards as $card)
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'منحنى حركة المخزون' : 'Inventory Movements Trend' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مقارنة يومية بين إجمالي الإدخال والصرف.' : 'Daily inbound vs outbound material transaction quantities.' }}</small>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'الطلبات حسب المطبخ' : 'Orders by Kitchen' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'توزيع إجمالي الطلبات على المطابخ.' : 'Distribution of order volume across kitchens.' }}</small>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'تنبيهات نقص المخزون' : 'Stock Deficit Warnings' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مواد اقتربت من أو تجاوزت الحد الأدنى.' : 'Materials nearing or falling below threshold limits.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في التنبيهات' : 'Search alerts' }}">
          <thead>
            <tr>
              <th><span class="th-content">{{ __('kitchens.kitchen') }}</span></th>
              <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الرصيد' : 'On-Hand' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الحد' : 'Threshold' }}</span></th>
              <th><span class="th-content">{{ __('kitchens.unit') }}</span></th>
              <th><span class="th-content">{{ __('common.status') }}</span></th>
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
                <td><span class="badge bg-label-danger px-3" style="border-radius: 6px;">{{ app()->getLocale() === 'ar' ? 'منخفض' : 'Low Stock' }}</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد تنبيهات نقص ضمن الفلاتر الحالية.' : 'No stock shortage alerts found.' }}</td>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'معدل الاستهلاك اليومي' : 'Average Daily Consumption' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'المعدل محسوب بناءً على ' . $consumption_period_days . ' يوم نشاط.' : 'Calculated across ' . $consumption_period_days . ' active days.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الاستهلاك' : 'Search consumption' }}">
          <thead>
            <tr>
              <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
              <th><span class="th-content">{{ __('kitchens.unit') }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الصرف' : 'Dispatched' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الأيام' : 'Days' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المعدل' : 'Avg Rate' }}</span></th>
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
                <td colspan="5" class="text-center py-4 text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد بيانات استهلاك ضمن الفلاتر الحالية.' : 'No consumption data available.' }}</td>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'أكثر المواد استهلاكًا' : 'Most Consumed Resources' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'المواد الأعلى صرفاً في المطابخ.' : 'Highest material utilization quantities across kitchens.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن مادة' : 'Search materials' }}">
          <thead>
            <tr>
              <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
              <th><span class="th-content">{{ __('kitchens.unit') }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الاستهلاك' : 'Consumed Quantity' }}</span></th>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'رصيد المخزون الحالي' : 'Live Inventory Stock Summary' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الكميات المتوفرة حالياً في كل مطبخ.' : 'Current material stock quantities per kitchen facility.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن رصيد' : 'Search stock' }}">
          <thead>
            <tr>
              <th><span class="th-content">{{ __('kitchens.kitchen') }}</span></th>
              <th><span class="th-content">{{ __('kitchens.resource') }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الرصيد' : 'On-Hand Stock' }}</span></th>
              <th><span class="th-content">{{ __('kitchens.unit') }}</span></th>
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
      const isAr = @json(app()->getLocale() === 'ar');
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
            { name: isAr ? 'إدخال' : 'Inbound', data: totalIn },
            { name: isAr ? 'صرف' : 'Outbound', data: totalOut }
          ],
          colors: ['#28c76f', '#ea5455'],
          stroke: { width: 3, curve: 'smooth' },
          xaxis: { categories: labels }
        }).render();
      }

      if (ordersEl && orderLabels.length) {
        new ApexCharts(ordersEl, {
          chart: { type: 'bar', height: 340, toolbar: { show: false } },
          series: [{ name: isAr ? 'عدد الطلبات' : 'Orders Count', data: orderTotals }],
          colors: ['#7367f0'],
          plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
          xaxis: { categories: orderLabels }
        }).render();
      }
    });
  </script>
@endpush
