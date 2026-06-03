@extends('layouts.app')

@php($pageTitle = 'مركز التقارير الموحد')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">مركز التقارير الموحد</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">قراءة تشغيلية موحدة للإغاثة والتعليم والمطابخ والمراسلات من شاشة واحدة.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('reports.export-summary', request()->query()) }}" class="btn btn-outline-primary d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i>المؤشرات CSV
    </a>
    <a href="{{ route('reports.export-activities', request()->query()) }}" class="btn btn-outline-info d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i>الأنشطة CSV
    </a>
    <a href="{{ route('reports.print', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-printer fs-5"></i>طباعة / PDF
    </a>
  </div>
</div>

<div class="row g-6">
  <div class="col-12">
    <!-- Filter Card -->
    <div class="card massar-table-card" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <i class="ti ti-filter text-primary fs-4"></i>
          <h6 class="fw-bold text-dark mb-0">تصفية التقرير</h6>
        </div>
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label fw-bold text-dark mb-2">من تاريخ</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-bold text-dark mb-2">إلى تاريخ</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
          </div>
          <div class="col-md-6 d-flex justify-content-end gap-2">
            <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
              <i class="ti ti-check fs-5"></i>تطبيق
            </button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; padding: 0.6rem 1.2rem;">
              <i class="ti ti-refresh fs-5"></i>إعادة تعيين
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['title' => 'عمليات الإغاثة', 'subtitle' => 'توزيعات ومساعدات', 'value' => $summary['relief_deliveries'], 'icon' => 'ti ti-heart-handshake', 'color' => 'primary'],
    ['title' => 'عمليات التعليم', 'subtitle' => 'تسجيل حضور يومي', 'value' => $summary['education_attendance'], 'icon' => 'ti ti-school', 'color' => 'info'],
    ['title' => 'المطابخ المسلمة', 'subtitle' => 'طلبات تم تسليمها', 'value' => $summary['kitchens_delivered_orders'], 'icon' => 'ti ti-chef-hat', 'color' => 'success'],
    ['title' => 'حركات المخزون', 'subtitle' => 'إدخال وصرف داخلي', 'value' => $summary['kitchens_inventory_movements'], 'icon' => 'ti ti-arrows-transfer-up-down', 'color' => 'warning'],
    ['title' => 'المراسلات', 'subtitle' => 'رسائل واردة وصادرة', 'value' => $summary['messages'], 'icon' => 'ti ti-mail', 'color' => 'secondary'],
    ['title' => 'إجمالي العمليات', 'subtitle' => 'مجموع كافة الأنشطة', 'value' => $summary['total_operations'], 'icon' => 'ti ti-activity-heartbeat', 'color' => 'dark'],
  ] as $stat)
    <div class="col-md-6 col-xl-4">
      <div class="card card-premium-stats h-100">
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-label-{{ $stat['color'] }} rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 54px; height: 54px;">
              <i class="{{ $stat['icon'] }} fs-3 text-{{ $stat['color'] }}"></i>
            </div>
            <div>
              <p class="text-muted mb-1 fw-bold" style="font-size: 0.95rem;">{{ $stat['title'] }}</p>
              <small class="text-secondary" style="font-size: 0.8rem;">{{ $stat['subtitle'] }}</small>
            </div>
          </div>
          <div class="text-end">
            <h3 class="mb-0 fw-bolder text-dark" style="font-size: 1.8rem; letter-spacing: -1px;">{{ number_format($stat['value']) }}</h3>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-xl-5">
    <div class="card h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-header d-flex justify-content-between align-items-center pb-2 pt-4 px-4 border-0">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="ti ti-chart-pie text-primary fs-5"></i>
          </div>
          <div>
            <h5 class="mb-0 fw-bold text-dark">توزيع العمليات حسب النطاق</h5>
            <small class="text-muted">نسبة مساهمة كل نطاق في العمليات</small>
          </div>
        </div>
      </div>
      <div class="card-body px-4 pb-4 pt-2">
        <div id="reports-domains-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-7">
    <div class="card h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-header d-flex justify-content-between align-items-center pb-2 pt-4 px-4 border-0">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-info rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="ti ti-chart-line text-info fs-5"></i>
          </div>
          <div>
            <h5 class="mb-0 fw-bold text-dark">الحركة الزمنية للعمليات</h5>
            <small class="text-muted">تتبع الأداء اليومي للأنشطة المختلفة</small>
          </div>
        </div>
      </div>
      <div class="card-body px-4 pb-4 pt-2">
        <div id="reports-timeline-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container mb-4 mt-2">
      <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-activity fs-4 text-primary"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">آخر الأنشطة</h5>
          <small class="text-muted">أحدث 50 نشاطًا تشغيليًا عبر جميع النطاقات.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الأنشطة">
          <thead>
            <tr>
              <th><span class="th-content">النطاق</span></th>
              <th><span class="th-content">النشاط</span></th>
              <th><span class="th-content">التفاصيل</span></th>
              <th><span class="th-content">وقت التنفيذ</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recent_activities as $activity)
              <tr>
                <td><span class="badge bg-label-info" style="border-radius: 6px; padding: 0.4rem 0.8rem;">{{ $activity['domain'] }}</span></td>
                <td><span class="fw-bold text-dark">{{ $activity['action'] }}</span></td>
                <td><span class="text-muted" style="font-size: 0.9rem;">{{ \Illuminate\Support\Str::limit($activity['details'], 80) }}</span></td>
                <td><span class="badge bg-label-secondary">{{ optional($activity['occurred_at'])->format('Y-m-d H:i') }}</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4 text-muted">لا توجد أنشطة ضمن نطاق الفلاتر الحالية.</td>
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
