@extends('layouts.app')

@php($pageTitle = 'تقرير المشروع')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">{{ $project->name }}</h5>
          <p class="mb-0 text-muted">
            {{ $project->cycle?->name ?? 'بدون دورة' }} •
            <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}">
              {{ $projectStatusLabels[$project->status] ?? $project->status }}
            </span>
          </p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('relief.reports.index', ['project_id' => $project->id]) }}" class="btn btn-label-secondary">العودة للتقارير</a>
          <button type="button" class="btn btn-primary" onclick="window.print()">طباعة</button>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('relief.reports.project', $project) }}" class="row g-4">
          <div class="col-md-4">
            <label class="form-label">المنطقة</label>
            <select class="form-select" name="area_id">
              <option value="">الكل</option>
              @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(($filters['area_id'] ?? null) == $area->id)>{{ $area->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">من</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-4">
            <label class="form-label">إلى</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">تطبيق</button>
            <a href="{{ route('relief.reports.project', $project) }}" class="btn btn-label-secondary">إعادة تعيين</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'المنسبون', 'value' => $summary['assigned_beneficiaries'], 'icon' => 'ti ti-users-plus', 'color' => 'info'],
    ['label' => 'المسلَّم لهم', 'value' => $summary['delivered_beneficiaries'], 'icon' => 'ti ti-truck-delivery', 'color' => 'success'],
    ['label' => 'المتبقي', 'value' => $summary['remaining_beneficiaries'], 'icon' => 'ti ti-hourglass-low', 'color' => 'warning'],
    ['label' => 'نسبة الإنجاز', 'value' => $summary['delivery_rate'].'%', 'icon' => 'ti ti-chart-donut', 'color' => 'primary'],
  ] as $card)
    <div class="col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <span class="text-muted d-block">{{ $card['label'] }}</span>
              <h3 class="mb-0">{{ $card['value'] }}</h3>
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
      <div class="card-header">
        <h5 class="mb-0">أداء المناطق داخل المشروع</h5>
      </div>
      <div class="card-body">
        <div id="project-areas-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-7">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">الحركة الزمنية للتسليم داخل المشروع</h5>
      </div>
      <div class="card-body">
        <div id="project-timeline-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">التسليم حسب الموظف</h5>
          <small class="text-muted">من قام بتسليم هذا المشروع فعليًا خلال الفترة المحددة.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في الموظفين" data-head-label="الطاقم المنفذ">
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
                <td>{{ $row->beneficiaries_count }}</td>
                <td>{{ $row->deliveries_count }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center py-4">لا توجد بيانات ضمن الفلاتر الحالية.</td></tr>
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
          <small class="text-muted">قراءة مباشرة لمناطق المشروع من حيث التنسيب والتسليم.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في مناطق المشروع" data-head-label="تفصيل المناطق">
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
                <td>{{ $area->assigned_count }}</td>
                <td>{{ $area->delivered_count }}</td>
                <td>{{ $area->remaining_count }}</td>
                <td>{{ $area->delivery_rate }}%</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-4">لا توجد بيانات ضمن الفلاتر الحالية.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header">
        <div>
          <h5 class="card-title mb-0">آخر التسليمات في المشروع</h5>
          <small class="text-muted">سجل تسليمات المشروع وفق الفلاتر المحددة.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في تسليمات المشروع" data-head-label="تسليمات المشروع">
          <thead>
            <tr>
              <th>المستفيد</th>
              <th>الهوية</th>
              <th>المنطقة</th>
              <th>الحي</th>
              <th>نوع المساعدة</th>
              <th>وقت التسليم</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($deliveries as $delivery)
              <tr>
                <td>{{ $delivery->person?->full_name ?? '-' }}</td>
                <td>{{ $delivery->person?->id_number ?? '-' }}</td>
                <td>{{ $delivery->person?->area?->name ?? '-' }}</td>
                <td>{{ $delivery->person?->zone?->name ?? '-' }}</td>
                <td>{{ $delivery->aid_type }}</td>
                <td>{{ optional($delivery->delivered_at)->format('Y-m-d H:i') ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center py-4">لا توجد تسليمات ضمن الفلاتر الحالية.</td></tr>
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
      const el = document.querySelector('#project-areas-chart');
      const labels = @json($charts['areas']['labels']);
      const assigned = @json($charts['areas']['assigned']);
      const delivered = @json($charts['areas']['delivered']);
      const timelineEl = document.querySelector('#project-timeline-chart');
      const timelineLabels = @json($charts['timeline']['labels']);
      const timelineCounts = @json($charts['timeline']['counts']);

      if (el && labels.length) {
        new ApexCharts(el, {
          chart: { type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
          series: [
            { name: 'المنسبون', data: assigned },
            { name: 'المسلَّم لهم', data: delivered }
          ],
          colors: ['#16b1ff', '#71dd37'],
          plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '55%' } },
          dataLabels: { enabled: false },
          xaxis: { categories: labels },
          legend: { position: 'top' },
          grid: { borderColor: '#eceef1' }
        }).render();
      }

      if (timelineEl && timelineLabels.length) {
        new ApexCharts(timelineEl, {
          chart: { type: 'area', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
          series: [{ name: 'عمليات التسليم', data: timelineCounts }],
          colors: ['#7367f0'],
          dataLabels: { enabled: false },
          stroke: { curve: 'smooth', width: 3 },
          fill: { opacity: 0.18 },
          xaxis: { categories: timelineLabels },
          grid: { borderColor: '#eceef1' }
        }).render();
      }
    });
  </script>
@endpush
