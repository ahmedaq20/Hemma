@extends('layouts.app')

@php($pageTitle = 'تقارير الإغاثة')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">تقارير الإغاثة التشغيلية</h5>
          <p class="mb-0 text-muted">قراءة مباشرة لوضع المشاريع، التنسيب، التسليم، والإغلاقات مع فلاتر إدارية قابلة للتوسع.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('relief.reports.export-projects', request()->query()) }}" class="btn btn-label-secondary">
            <i class="ti ti-file-spreadsheet me-2"></i>تصدير CSV
          </a>
          <a href="{{ route('relief.reports.print', request()->query()) }}" class="btn btn-primary" target="_blank">
            <i class="ti ti-printer me-2"></i>طباعة
          </a>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('relief.reports.index') }}" class="row g-4">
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
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
            <a href="{{ route('relief.reports.index') }}" class="btn btn-label-secondary">إعادة تعيين</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'المستفيدون', 'value' => $summary['beneficiaries'], 'icon' => 'ti ti-id', 'color' => 'primary'],
    ['label' => 'المنسبون', 'value' => $summary['assigned_beneficiaries'], 'icon' => 'ti ti-users-plus', 'color' => 'info'],
    ['label' => 'المسلَّم لهم', 'value' => $summary['delivered_beneficiaries'], 'icon' => 'ti ti-truck-delivery', 'color' => 'success'],
    ['label' => 'سجلات التسليم', 'value' => $summary['delivery_records'], 'icon' => 'ti ti-history', 'color' => 'warning'],
    ['label' => 'المشاريع المفتوحة', 'value' => $summary['open_projects'], 'icon' => 'ti ti-lock-open', 'color' => 'success'],
    ['label' => 'المشاريع المغلقة', 'value' => $summary['closed_projects'], 'icon' => 'ti ti-lock', 'color' => 'danger'],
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

  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
          <div>
            <h5 class="mb-1">مؤشر الإنجاز العام</h5>
            <p class="mb-0 text-muted">نسبة المستفيدين الذين تم تسليمهم فعليًا من إجمالي المستفيدين المنسبين ضمن الفلاتر الحالية.</p>
          </div>
          <div class="text-lg-end">
            <h2 class="mb-0">{{ $summary['delivery_rate'] }}%</h2>
            <small class="text-muted">{{ number_format($summary['delivered_beneficiaries']) }} من {{ number_format($summary['assigned_beneficiaries']) }}</small>
          </div>
        </div>
        <div class="progress mt-4" style="height: 10px;">
          <div class="progress-bar" role="progressbar" style="width: {{ min($summary['delivery_rate'], 100) }}%;" aria-valuenow="{{ $summary['delivery_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">مقارنة المشاريع</h5>
      </div>
      <div class="card-body">
        <div id="projects-performance-chart" style="min-height: 360px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">نسب الإنجاز حسب المنطقة</h5>
      </div>
      <div class="card-body">
        <div id="areas-delivery-chart" style="min-height: 360px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">الحركة الزمنية للتسليم</h5>
      </div>
      <div class="card-body">
        <div id="delivery-timeline-chart" style="min-height: 320px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">أداء المشاريع</h5>
          <small class="text-muted">تتبع حالة كل مشروع من حيث التنسيب، التسليم، والإغلاق.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في أداء المشاريع" data-head-label="أداء المشاريع">
          <thead>
            <tr>
              <th>المشروع</th>
              <th>الدورة</th>
              <th>الحالة</th>
              <th>المنسبون</th>
              <th>المسلَّم لهم</th>
              <th>المتبقي</th>
              <th>نسبة الإنجاز</th>
              <th>تفاصيل الإغلاق</th>
              <th class="no-sort">التقرير</th>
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

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">التسليم حسب الموظف</h5>
          <small class="text-muted">يبين من قام بعمليات التسليم الفعلية خلال الفترة المحددة.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في الموظفين" data-head-label="التسليم حسب الموظف">
          <thead>
            <tr>
              <th>الموظف</th>
              <th>عدد المستفيدين</th>
              <th>عدد عمليات التسليم</th>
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

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">آخر عمليات التسليم</h5>
          <small class="text-muted">آخر 10 عمليات تسليم ضمن نطاق الفلاتر الحالية.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في التسليمات" data-head-label="آخر التسليمات">
          <thead>
            <tr>
              <th>المستفيد</th>
              <th>المشروع</th>
              <th>المنطقة</th>
              <th>وقت التسليم</th>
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

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">تفصيل المناطق</h5>
          <small class="text-muted">يوضح العلاقة بين التنسيب والتسليم حسب المنطقة.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في المناطق" data-head-label="تفصيل المناطق">
          <thead>
            <tr>
              <th>المنطقة</th>
              <th>المنسبون</th>
              <th>المسلَّم لهم</th>
              <th>المتبقي</th>
              <th>نسبة الإنجاز</th>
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
