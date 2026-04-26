@extends('layouts.app')

@php($pageTitle = 'مركز التقارير الموحد')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">مركز التقارير الموحد</h5>
          <p class="mb-0 text-muted">قراءة تشغيلية موحدة للإغاثة والتعليم والمطابخ والمراسلات من شاشة واحدة.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('reports.export-summary', request()->query()) }}" class="btn btn-label-secondary">تصدير المؤشرات CSV</a>
          <a href="{{ route('reports.export-activities', request()->query()) }}" class="btn btn-label-secondary">تصدير الأنشطة CSV</a>
          <a href="{{ route('reports.print', request()->query()) }}" class="btn btn-primary" target="_blank">نسخة طباعة / PDF</a>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">من تاريخ</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-3">
            <label class="form-label">إلى تاريخ</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
            <a href="{{ route('reports.index') }}" class="btn btn-label-secondary">إعادة تعيين</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'عمليات الإغاثة', 'value' => $summary['relief_deliveries'], 'icon' => 'ti ti-heart-handshake', 'color' => 'primary'],
    ['label' => 'عمليات التعليم', 'value' => $summary['education_attendance'], 'icon' => 'ti ti-school', 'color' => 'info'],
    ['label' => 'طلبات المطابخ المسلمة', 'value' => $summary['kitchens_delivered_orders'], 'icon' => 'ti ti-chef-hat', 'color' => 'success'],
    ['label' => 'حركات المخزون', 'value' => $summary['kitchens_inventory_movements'], 'icon' => 'ti ti-arrows-transfer-up-down', 'color' => 'warning'],
    ['label' => 'المراسلات', 'value' => $summary['messages'], 'icon' => 'ti ti-mail', 'color' => 'secondary'],
    ['label' => 'إجمالي العمليات', 'value' => $summary['total_operations'], 'icon' => 'ti ti-activity-heartbeat', 'color' => 'dark'],
  ] as $card)
    <div class="col-md-6 col-xl-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <span class="text-muted d-block">{{ $card['label'] }}</span>
              <h3 class="mb-0">{{ number_format($card['value']) }}</h3>
            </div>
            <span class="avatar avatar-lg">
              <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                <i class="{{ $card['icon'] }} ti-md"></i>
              </span>
            </span>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-xl-5">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">توزيع العمليات حسب النطاق</h5></div>
      <div class="card-body"><div id="reports-domains-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>

  <div class="col-xl-7">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">الحركة الزمنية للعمليات</h5></div>
      <div class="card-body"><div id="reports-timeline-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>

  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">آخر الأنشطة</h5>
          <small class="text-muted">أحدث 50 نشاطًا تشغيليًا عبر جميع النطاقات.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الأنشطة" data-head-label="آخر الأنشطة">
          <thead>
            <tr>
              <th>النطاق</th>
              <th>النشاط</th>
              <th>التفاصيل</th>
              <th>وقت التنفيذ</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recent_activities as $activity)
              <tr>
                <td>{{ $activity['domain'] }}</td>
                <td>{{ $activity['action'] }}</td>
                <td>{{ $activity['details'] }}</td>
                <td>{{ optional($activity['occurred_at'])->format('Y-m-d H:i') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4">لا توجد أنشطة ضمن نطاق الفلاتر الحالية.</td>
              </tr>
            @endforelse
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
      const domainsEl = document.querySelector('#reports-domains-chart');
      const timelineEl = document.querySelector('#reports-timeline-chart');

      const domainLabels = @json($charts['domains']['labels']);
      const domainValues = @json($charts['domains']['values']);

      const timelineLabels = @json($charts['timeline']['labels']);
      const timelineRelief = @json($charts['timeline']['relief']);
      const timelineEducation = @json($charts['timeline']['education']);
      const timelineKitchenOrders = @json($charts['timeline']['kitchens_orders']);
      const timelineKitchenInventory = @json($charts['timeline']['kitchens_inventory']);
      const timelineMessages = @json($charts['timeline']['messages']);

      if (domainsEl && domainLabels.length) {
        new ApexCharts(domainsEl, {
          chart: { type: 'donut', height: 340, toolbar: { show: false } },
          labels: domainLabels,
          series: domainValues,
          legend: { position: 'bottom' },
          colors: ['#7367f0', '#00bad1', '#28c76f', '#ff9f43', '#ea5455']
        }).render();
      }

      if (timelineEl && timelineLabels.length) {
        new ApexCharts(timelineEl, {
          chart: { type: 'line', height: 340, toolbar: { show: false } },
          stroke: { curve: 'smooth', width: 2 },
          series: [
            { name: 'الإغاثة', data: timelineRelief },
            { name: 'التعليم', data: timelineEducation },
            { name: 'المطابخ (طلبات)', data: timelineKitchenOrders },
            { name: 'المطابخ (مخزون)', data: timelineKitchenInventory },
            { name: 'المراسلات', data: timelineMessages }
          ],
          xaxis: { categories: timelineLabels }
        }).render();
      }
    });
  </script>
@endpush
