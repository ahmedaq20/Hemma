@extends('layouts.app')

@php($pageTitle = 'تقارير الإغاثة')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">تقارير الإغاثة التشغيلية</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">قراءة مباشرة لحالة المشاريع، التنسيب، والتسليم مع فلاتر إدارية متقدمة وتصدير فوري.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('relief.reports.export-projects', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(40, 199, 111, 0.1); color: #28c76f; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
      <i class="ti ti-file-spreadsheet fs-5"></i>تصدير CSV
    </a>
    <a href="{{ route('relief.reports.print', request()->query()) }}" class="btn d-flex align-items-center justify-content-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
      <i class="ti ti-printer fs-5"></i>طباعة
    </a>
  </div>
</div>

<div class="row g-6">
  <div class="col-12">
    <div class="card massar-table-card" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-body">
        <form method="GET" action="{{ route('relief.reports.index') }}" class="row g-4" id="reports-filter-form">
          <div class="col-md-4 col-xl-2">
            <label class="form-label">الدورة</label>
            <select class="form-select" name="cycle_id">
              <option value="">الكل</option>
              @foreach ($cycles as $cycle)
                <option value="{{ $cycle->id }}" @selected(($filters['cycle_id'] ?? null) == $cycle->id)>{{ $cycle->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 col-xl-3">
            <label class="form-label">المشروع</label>
            <select class="form-select" name="project_id">
              <option value="">الكل</option>
              @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected(($filters['project_id'] ?? null) == $project->id)>{{ $project->name }}{{ $project->cycle ? ' - '.$project->cycle->name : '' }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 col-xl-2">
            <label class="form-label">المنطقة</label>
            <select class="form-select" name="area_id">
              <option value="">الكل</option>
              @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(($filters['area_id'] ?? null) == $area->id)>{{ $area->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 col-xl-2">
            <label class="form-label">حالة المشروع</label>
            <select class="form-select" name="project_status">
              <option value="">الكل</option>
              @foreach ($projectStatusLabels as $status => $label)
                <option value="{{ $status }}" @selected(($filters['project_status'] ?? null) === $status)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 col-xl-1">
            <label class="form-label">من</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-4 col-xl-1">
            <label class="form-label">إلى</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
          <div class="col-12 d-flex flex-wrap gap-2 mt-3 pt-3" style="border-top: 1px solid rgba(226, 232, 240, 0.8);">
            <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-filter fs-5"></i>تطبيق الفلاتر
            </button>
            <a href="{{ route('relief.reports.index') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(141, 155, 170, 0.1); color: #8d9baa; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-refresh fs-5"></i>إعادة تعيين
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'المستفيدون', 'sub' => 'إجمالي المستفيدين', 'value' => $summary['beneficiaries'], 'icon' => 'ti ti-id', 'color' => 'primary'],
    ['label' => 'المنسبون', 'sub' => 'مسجلون في المشاريع', 'value' => $summary['assigned_beneficiaries'], 'icon' => 'ti ti-users-plus', 'color' => 'info'],
    ['label' => 'المسلَّم لهم', 'sub' => 'استلموا المساعدة فعلياً', 'value' => $summary['delivered_beneficiaries'], 'icon' => 'ti ti-truck-delivery', 'color' => 'success'],
    ['label' => 'سجلات التسليم', 'sub' => 'إجمالي حركات التسليم', 'value' => $summary['delivery_records'], 'icon' => 'ti ti-history', 'color' => 'warning'],
    ['label' => 'المشاريع المفتوحة', 'sub' => 'مشاريع قيد التنفيذ', 'value' => $summary['open_projects'], 'icon' => 'ti ti-lock-open', 'color' => 'success'],
    ['label' => 'المشاريع المغلقة', 'sub' => 'مشاريع منتهية', 'value' => $summary['closed_projects'], 'icon' => 'ti ti-lock', 'color' => 'danger'],
  ] as $card)
    <div class="col-md-6 col-xl-4">
      <div class="premium-stat-card border-0 h-100" style="background: #ffffff; border-radius: 12px; padding: 1.25rem; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-label-{{ $card['color'] }} rounded-3 d-flex justify-content-center align-items-center" style="width: 48px; height: 48px;">
              <i class="{{ $card['icon'] }} text-{{ $card['color'] }}" style="font-size: 1.4rem;"></i>
            </div>
            <div>
              <span class="text-dark fw-bold d-block mb-1" style="font-size: 0.95rem;">{{ $card['label'] }}</span>
              <span class="text-muted d-block" style="font-size: 0.75rem;">{{ $card['sub'] }}</span>
            </div>
          </div>
          <h3 class="fw-bold text-dark mb-0" style="font-size: 1.8rem;">{{ number_format($card['value']) }}</h3>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-12">
    <div class="premium-stat-card border-0" style="background: #ffffff; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center" style="width: 56px; height: 56px;">
            <i class="ti ti-chart-pie text-primary" style="font-size: 1.8rem;"></i>
          </div>
          <div>
            <h5 class="fw-bolder text-dark mb-1" style="font-size: 1.2rem;">مؤشر الإنجاز العام</h5>
            <p class="mb-0 text-secondary" style="font-size: 0.95rem;">نسبة المستفيدين الذين تم تسليمهم فعليًا من إجمالي المنسبين.</p>
          </div>
        </div>
        <div class="text-lg-end">
          <h2 class="fw-bolder text-primary mb-0" style="font-size: 2rem;">{{ $summary['delivery_rate'] }}%</h2>
          <small class="fw-medium text-muted" style="font-size: 0.85rem;"><span class="text-dark">{{ number_format($summary['delivered_beneficiaries']) }}</span> تم تسليمهم من أصل <span class="text-dark">{{ number_format($summary['assigned_beneficiaries']) }}</span></small>
        </div>
      </div>
      <div class="progress mt-4" style="height: 14px; background-color: rgba(68, 126, 242, 0.1); border-radius: 50px; overflow: hidden;">
        <div class="progress-bar" role="progressbar" style="width: {{ min($summary['delivery_rate'], 100) }}%; background: linear-gradient(90deg, #447ef2 0%, #16b1ff 100%); border-radius: 50px; box-shadow: 0 2px 6px rgba(68, 126, 242, 0.3);" aria-valuenow="{{ $summary['delivery_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card premium-stat-card border-0 h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-header border-bottom p-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center" style="width: 46px; height: 46px;">
            <i class="ti ti-chart-bar fs-4 text-primary"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1 text-dark">مقارنة المشاريع</h5>
            <small class="text-muted">مقارنة بين إجمالي الحصص وما تم تسليمه فعلياً.</small>
          </div>
        </div>
      </div>
      <div class="card-body p-4">
        <div id="projects-performance-chart" style="min-height: 360px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card premium-stat-card border-0 h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-header border-bottom p-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-label-warning rounded-3 d-flex justify-content-center align-items-center" style="width: 46px; height: 46px;">
            <i class="ti ti-chart-pie fs-4 text-warning"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1 text-dark">نسب الإنجاز</h5>
            <small class="text-muted">التوزيع الجغرافي لعمليات التسليم.</small>
          </div>
        </div>
      </div>
      <div class="card-body p-4">
        <div id="areas-delivery-chart" style="min-height: 360px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card premium-stat-card border-0" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-header border-bottom p-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-label-success rounded-3 d-flex justify-content-center align-items-center" style="width: 46px; height: 46px;">
            <i class="ti ti-chart-line fs-4 text-success"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1 text-dark">الحركة الزمنية للتسليم</h5>
            <small class="text-muted">تحليل زمني لتدفق عمليات التسليم والمستفيدين بمرور الوقت.</small>
          </div>
        </div>
      </div>
      <div class="card-body p-4">
        <div id="delivery-timeline-chart" style="min-height: 320px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container h-100 mb-0">
      <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center" style="width: 42px; height: 42px;">
            <i class="ti ti-briefcase fs-4 text-primary"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-0">أداء المشاريع</h5>
            <small class="text-muted">تتبع حالة كل مشروع من حيث التنسيب، التسليم، والإغلاق.</small>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في أداء المشاريع">
          <thead>
            <tr>
              <th><span class="th-content">المشروع</span></th>
              <th><span class="th-content">الدورة</span></th>
              <th><span class="th-content">الحالة</span></th>
              <th><span class="th-content">المنسبون</span></th>
              <th><span class="th-content">المسلَّم لهم</span></th>
              <th><span class="th-content">المتبقي</span></th>
              <th><span class="th-content">نسبة الإنجاز</span></th>
              <th><span class="th-content">تفاصيل الإغلاق</span></th>
              <th class="no-sort"><span class="th-content">التقرير</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($project_performance as $project)
              <tr>
                <td>{{ $project->name }}</td>
                <td>{{ $project->cycle?->name ?? '-' }}</td>
                <td>
                  <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}">
                    {{ $projectStatusLabels[$project->status] ?? $project->status }}
                  </span>
                </td>
                <td>{{ number_format($project->assigned_count) }}</td>
                <td>{{ number_format($project->delivered_count) }}</td>
                <td>{{ number_format($project->remaining_count) }}</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <span>{{ $project->delivery_rate }}%</span>
                    <div class="progress w-100" style="height: 8px;">
                      <div class="progress-bar" role="progressbar" style="width: {{ min($project->delivery_rate, 100) }}%;"></div>
                    </div>
                  </div>
                </td>
                <td>
                  @if ($project->status === 'closed')
                    <div class="small">
                      <div>{{ $project->closed_reason === 'manual' ? 'إغلاق يدوي' : 'إغلاق تلقائي' }}</div>
                      <div class="text-muted">{{ optional($project->closed_at)->format('Y-m-d H:i') ?? '-' }}</div>
                      <div class="text-muted">{{ $project->closer?->name ?? 'النظام' }}</div>
                    </div>
                  @else
                    <span class="text-muted">نشط</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('relief.reports.project', $project) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تقرير المشروع">
                    <i class="ti ti-chart-bar"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-4">لا توجد نتائج مطابقة للفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container h-100 mb-0">
      <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-info rounded-3 d-flex justify-content-center align-items-center" style="width: 42px; height: 42px;">
            <i class="ti ti-user-check fs-4 text-info"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-0">التسليم حسب الموظف</h5>
            <small class="text-muted">يبين من قام بعمليات التسليم الفعلية خلال الفترة المحددة.</small>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الموظفين">
          <thead>
            <tr>
              <th><span class="th-content">الموظف</span></th>
              <th><span class="th-content">عدد المستفيدين</span></th>
              <th><span class="th-content">عدد عمليات التسليم</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($delivery_by_user as $row)
              <tr>
                <td>{{ $row->user_name }}</td>
                <td>{{ number_format($row->beneficiaries_count) }}</td>
                <td>{{ number_format($row->deliveries_count) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center py-4">لا توجد بيانات تسليم حسب الموظف ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container h-100 mb-0">
      <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-success rounded-3 d-flex justify-content-center align-items-center" style="width: 42px; height: 42px;">
            <i class="ti ti-clock fs-4 text-success"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-0">آخر عمليات التسليم</h5>
            <small class="text-muted">آخر 10 عمليات تسليم ضمن نطاق الفلاتر الحالية.</small>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث في التسليمات">
          <thead>
            <tr>
              <th><span class="th-content">المستفيد</span></th>
              <th><span class="th-content">المشروع</span></th>
              <th><span class="th-content">المنطقة</span></th>
              <th><span class="th-content">وقت التسليم</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recent_deliveries as $delivery)
              <tr>
                <td>{{ $delivery->person?->full_name ?? '-' }}</td>
                <td>{{ $delivery->project?->name ?? '-' }}</td>
                <td>{{ $delivery->person?->area?->name ?? '-' }}</td>
                <td>{{ optional($delivery->delivered_at)->format('Y-m-d H:i') ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4">لا توجد عمليات تسليم مطابقة للفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container h-100 mb-0">
      <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-warning rounded-3 d-flex justify-content-center align-items-center" style="width: 42px; height: 42px;">
            <i class="ti ti-map-pin fs-4 text-warning"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-0">تفصيل المناطق</h5>
            <small class="text-muted">يوضح العلاقة بين التنسيب والتسليم حسب المنطقة.</small>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في المناطق">
          <thead>
            <tr>
              <th><span class="th-content">المنطقة</span></th>
              <th><span class="th-content">المنسبون</span></th>
              <th><span class="th-content">المسلَّم لهم</span></th>
              <th><span class="th-content">المتبقي</span></th>
              <th><span class="th-content">نسبة الإنجاز</span></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($area_breakdown as $area)
              <tr>
                <td>{{ $area->name }}</td>
                <td>{{ number_format($area->assigned_count) }}</td>
                <td>{{ number_format($area->delivered_count) }}</td>
                <td>{{ number_format($area->remaining_count) }}</td>
                <td>{{ $area->delivery_rate }}%</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4">لا توجد بيانات مناطق ضمن الفلاتر الحالية.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  /* تحسين الفلاتر وتوحيد هويتها */
  #reports-filter-form .form-label {
      font-weight: 600;
      color: #334155;
      margin-bottom: 0.5rem;
  }
  
  #reports-filter-form .form-control,
  #reports-filter-form .form-select {
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      padding: 0.5rem 1rem;
      transition: all 0.2s ease;
      background-color: #f8fafc;
  }
  
  #reports-filter-form .form-control:focus,
  #reports-filter-form .form-select:focus {
      border-color: #447ef2;
      box-shadow: 0 0 0 0.25rem rgba(68, 126, 242, 0.1);
      background-color: #ffffff;
  }
</style>
@endpush

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const projectChartEl = document.querySelector('#projects-performance-chart');
      const areaChartEl = document.querySelector('#areas-delivery-chart');
      const projectLabels = @json($charts['projects']['labels']);
      const projectAssigned = @json($charts['projects']['assigned']);
      const projectDelivered = @json($charts['projects']['delivered']);
      const areaLabels = @json($charts['areas']['labels']);
      const areaRates = @json($charts['areas']['delivery_rates']);

      if (projectChartEl && projectLabels.length) {
        new ApexCharts(projectChartEl, {
          chart: { type: 'bar', height: 360, toolbar: { show: false }, fontFamily: 'inherit' },
          series: [
            { name: 'المنسبون', data: projectAssigned },
            { name: 'المسلَّم لهم', data: projectDelivered }
          ],
          colors: ['#16b1ff', '#71dd37'],
          plotOptions: { bar: { horizontal: false, columnWidth: '42%', borderRadius: 6 } },
          dataLabels: { enabled: false },
          stroke: { show: true, width: 6, colors: ['transparent'] },
          xaxis: { categories: projectLabels },
          yaxis: { labels: { formatter: value => Math.round(value) } },
          legend: { position: 'top' },
          grid: { borderColor: '#eceef1' }
        }).render();
      }

      if (areaChartEl && areaLabels.length) {
        new ApexCharts(areaChartEl, {
          chart: { type: 'radialBar', height: 360, fontFamily: 'inherit' },
          series: areaRates,
          labels: areaLabels,
          colors: ['#7367f0', '#28c76f', '#ff9f43', '#00cfe8', '#ea5455', '#8a8d93'],
          plotOptions: {
            radialBar: {
              dataLabels: {
                name: { fontSize: '14px' },
                value: { formatter: value => value + '%' },
                total: {
                  show: true,
                  label: 'المتوسط',
                  formatter: function () {
                    if (!areaRates.length) return '0%';
                    const total = areaRates.reduce((sum, value) => sum + Number(value), 0);
                    return (total / areaRates.length).toFixed(1) + '%';
                  }
                }
              }
            }
          },
          legend: { show: true, position: 'bottom' }
        }).render();
      }

      const timelineEl = document.querySelector('#delivery-timeline-chart');
      const timelineLabels = @json($charts['timeline']['labels']);
      const timelineCounts = @json($charts['timeline']['counts']);

      if (timelineEl && timelineLabels.length) {
        new ApexCharts(timelineEl, {
          chart: { type: 'line', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
          series: [{ name: 'عمليات التسليم', data: timelineCounts }],
          colors: ['#7367f0'],
          stroke: { curve: 'smooth', width: 3 },
          markers: { size: 4 },
          xaxis: { categories: timelineLabels },
          grid: { borderColor: '#eceef1' },
          yaxis: { labels: { formatter: value => Math.round(value) } }
        }).render();
      }
    });
  </script>
@endpush
