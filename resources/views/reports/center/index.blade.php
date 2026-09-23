@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.reports_center') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'قراءة تشغيلية موحدة للإغاثة والتعليم والمطابخ والمراسلات من شاشة واحدة.' : 'Unified analytics and KPI overview across Relief, Education, Kitchens, and Communications.' }}
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('reports.export-summary', request()->query()) }}" class="btn btn-outline-primary d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i>{{ app()->getLocale() === 'ar' ? 'المؤشرات CSV' : 'KPIs CSV' }}
    </a>
    <a href="{{ route('reports.export-activities', request()->query()) }}" class="btn btn-outline-info d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i>{{ app()->getLocale() === 'ar' ? 'الأنشطة CSV' : 'Activities CSV' }}
    </a>
    <a href="{{ route('reports.print', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-printer fs-5"></i>{{ app()->getLocale() === 'ar' ? 'طباعة / PDF' : 'Print / PDF' }}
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
          <h6 class="fw-bold text-dark mb-0">{{ app()->getLocale() === 'ar' ? 'تصفية التقرير' : 'Filter Report' }}</h6>
        </div>
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label fw-bold text-dark mb-2">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-bold text-dark mb-2">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
          </div>
          <div class="col-md-6 d-flex justify-content-end gap-2">
            <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
              <i class="ti ti-check fs-5"></i>{{ __('common.search') }}
            </button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; padding: 0.6rem 1.2rem;">
              <i class="ti ti-refresh fs-5"></i>{{ __('common.reset') }}
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @php
    $stats = [
      ['title' => app()->getLocale() === 'ar' ? 'عمليات الإغاثة' : 'Relief Operations', 'subtitle' => app()->getLocale() === 'ar' ? 'توزيعات ومساعدات' : 'Deliveries & Aid', 'value' => $summary['relief_deliveries'], 'icon' => 'ti ti-heart-handshake', 'color' => 'primary'],
      ['title' => app()->getLocale() === 'ar' ? 'عمليات التعليم' : 'Education Records', 'subtitle' => app()->getLocale() === 'ar' ? 'تسجيل حضور يومي' : 'Daily Attendance', 'value' => $summary['education_attendance'], 'icon' => 'ti ti-school', 'color' => 'info'],
      ['title' => app()->getLocale() === 'ar' ? 'المطابخ المسلمة' : 'Delivered Meals', 'subtitle' => app()->getLocale() === 'ar' ? 'طلبات تم تسليمها' : 'Delivered Orders', 'value' => $summary['kitchens_delivered_orders'], 'icon' => 'ti ti-chef-hat', 'color' => 'success'],
      ['title' => app()->getLocale() === 'ar' ? 'حركات المخزون' : 'Stock Movements', 'subtitle' => app()->getLocale() === 'ar' ? 'إدخال وصرف داخلي' : 'Inbound & Outbound', 'value' => $summary['kitchens_inventory_movements'], 'icon' => 'ti ti-arrows-transfer-up-down', 'color' => 'warning'],
      ['title' => app()->getLocale() === 'ar' ? 'المراسلات' : 'Communications', 'subtitle' => app()->getLocale() === 'ar' ? 'رسائل واردة وصادرة' : 'Inbound & Outbound', 'value' => $summary['messages'], 'icon' => 'ti ti-mail', 'color' => 'secondary'],
      ['title' => app()->getLocale() === 'ar' ? 'إجمالي العمليات' : 'Total Operations', 'subtitle' => app()->getLocale() === 'ar' ? 'مجموع كافة الأنشطة' : 'Aggregate Activities', 'value' => $summary['total_operations'], 'icon' => 'ti ti-activity-heartbeat', 'color' => 'dark'],
    ];
  @endphp

  @foreach ($stats as $stat)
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
            <h5 class="mb-0 fw-bold text-dark">{{ app()->getLocale() === 'ar' ? 'توزيع العمليات حسب النطاق' : 'Operations by Sector' }}</h5>
            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'نسبة مساهمة كل نطاق في العمليات' : 'Sector distribution percentage' }}</small>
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
            <h5 class="mb-0 fw-bold text-dark">{{ app()->getLocale() === 'ar' ? 'الحركة الزمنية للعمليات' : 'Timeline Operational Trends' }}</h5>
            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'تتبع الأداء اليومي للأنشطة المختلفة' : 'Daily operation trend tracking' }}</small>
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
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? 'آخر الأنشطة' : 'Recent Operations' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'أحدث 50 نشاطًا تشغيليًا عبر جميع النطاقات.' : 'Latest 50 recorded operations across all system sectors.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الأنشطة' : 'Search activities' }}">
          <thead>
            <tr>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'النطاق' : 'Sector' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'النشاط' : 'Action' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'التفاصيل' : 'Details' }}</span></th>
              <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'وقت التنفيذ' : 'Timestamp' }}</span></th>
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
                <td colspan="4" class="text-center py-4 text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد أنشطة ضمن نطاق الفلاتر الحالية.' : 'No recorded activity found.' }}</td>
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
      const isAr = @json(app()->getLocale() === 'ar');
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
            { name: isAr ? 'الإغاثة' : 'Relief', data: timelineRelief },
            { name: isAr ? 'التعليم' : 'Education', data: timelineEducation },
            { name: isAr ? 'المطابخ (طلبات)' : 'Kitchens (Orders)', data: timelineKitchenOrders },
            { name: isAr ? 'المطابخ (مخزون)' : 'Kitchens (Inventory)', data: timelineKitchenInventory },
            { name: isAr ? 'المراسلات' : 'Messages', data: timelineMessages }
          ],
          xaxis: { categories: timelineLabels }
        }).render();
      }
    });
  </script>
@endpush
