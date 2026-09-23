@extends('layouts.app')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">{{ $project->name }}</h5>
          <p class="mb-0 text-muted">
            {{ $project->cycle?->name ?? (app()->getLocale() === 'ar' ? 'بدون دورة' : 'No cycle') }} •
            <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}">
              {{ __('relief.project_statuses.' . $project->status, [], null) !== 'relief.project_statuses.' . $project->status ? __('relief.project_statuses.' . $project->status) : ($projectStatusLabels[$project->status] ?? $project->status) }}
            </span>
          </p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('relief.reports.index', ['project_id' => $project->id]) }}" class="btn btn-label-secondary">
            <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
          </a>
          <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="ti ti-printer me-1"></i>{{ __('common.print') }}
          </button>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('relief.reports.project', $project) }}" class="row g-4">
          <div class="col-md-4">
            <label class="form-label">{{ __('relief.areas') }}</label>
            <select class="form-select" name="area_id">
              <option value="">{{ __('common.all') }}</option>
              @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(($filters['area_id'] ?? null) == $area->id)>{{ $area->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'من' : 'From' }}</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-4">
            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إلى' : 'To' }}</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ __('common.search') }}</button>
            <a href="{{ route('relief.reports.project', $project) }}" class="btn btn-label-secondary">{{ __('common.reset') }}</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @php
    $cards = [
      ['label' => app()->getLocale() === 'ar' ? 'المنسبون' : 'Assigned Quota', 'value' => number_format($summary['assigned_beneficiaries']), 'icon' => 'ti ti-users-plus', 'color' => 'info'],
      ['label' => app()->getLocale() === 'ar' ? 'المسلَّم لهم' : 'Delivered', 'value' => number_format($summary['delivered_beneficiaries']), 'icon' => 'ti ti-truck-delivery', 'color' => 'success'],
      ['label' => app()->getLocale() === 'ar' ? 'المتبقي' : 'Remaining', 'value' => number_format($summary['remaining_beneficiaries']), 'icon' => 'ti ti-hourglass-low', 'color' => 'warning'],
      ['label' => app()->getLocale() === 'ar' ? 'نسبة الإنجاز' : 'Fulfillment', 'value' => $summary['delivery_rate'].'%', 'icon' => 'ti ti-chart-donut', 'color' => 'primary'],
    ];
  @endphp

  @foreach ($cards as $card)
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
        <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'أداء المناطق داخل المشروع' : 'Project Performance by Area' }}</h5>
      </div>
      <div class="card-body">
        <div id="project-areas-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-7">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'الحركة الزمنية للتسليم داخل المشروع' : 'Project Delivery Timeline' }}</h5>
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
          <h5 class="card-title mb-0">{{ app()->getLocale() === 'ar' ? 'التسليم حسب الموظف' : 'Deliveries by Staff' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'من قام بتسليم هذا المشروع فعليًا خلال الفترة المحددة.' : 'Personnel who processed deliveries for this project.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الموظفين' : 'Search staff' }}">
          <thead>
            <tr>
              <th>{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Staff Member' }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'عدد المستفيدين' : 'Beneficiaries Served' }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'عدد عمليات التسليم' : 'Delivery Count' }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($delivery_by_user as $row)
              <tr>
                <td><span class="fw-bold text-dark">{{ $row->user_name }}</span></td>
                <td>{{ number_format($row->beneficiaries_count) }}</td>
                <td><span class="fw-semibold text-primary">{{ number_format($row->deliveries_count) }}</span></td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'لا توجد بيانات ضمن الفلاتر الحالية.' : 'No data found.' }}</td></tr>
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
          <h5 class="card-title mb-0">{{ app()->getLocale() === 'ar' ? 'تفصيل المناطق' : 'Area Breakdown' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'قراءة مباشرة لمناطق المشروع من حيث التنسيب والتسليم.' : 'Live area breakdown for project quotas and handovers.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في مناطق المشروع' : 'Search project areas' }}">
          <thead>
            <tr>
              <th>{{ __('relief.areas') }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'المنسبون' : 'Assigned' }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'المسلَّم لهم' : 'Delivered' }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'المتبقي' : 'Remaining' }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'نسبة الإنجاز' : 'Fulfillment' }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($area_breakdown as $area)
              <tr>
                <td><span class="fw-bold text-dark">{{ $area->name }}</span></td>
                <td>{{ number_format($area->assigned_count) }}</td>
                <td><span class="fw-semibold text-success">{{ number_format($area->delivered_count) }}</span></td>
                <td>{{ number_format($area->remaining_count) }}</td>
                <td><span class="badge bg-label-info">{{ $area->delivery_rate }}%</span></td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'لا توجد بيانات ضمن الفلاتر الحالية.' : 'No data found.' }}</td></tr>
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
          <h5 class="card-title mb-0">{{ app()->getLocale() === 'ar' ? 'آخر التسليمات في المشروع' : 'Recent Project Deliveries' }}</h5>
          <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'سجل تسليمات المشروع وفق الفلاتر المحددة.' : 'Project delivery transactions filtered in scope.' }}</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في تسليمات المشروع' : 'Search deliveries' }}">
          <thead>
            <tr>
              <th>{{ __('relief.beneficiary') }}</th>
              <th>{{ __('relief.id_number') }}</th>
              <th>{{ __('relief.areas') }}</th>
              <th>{{ __('relief.zones') }}</th>
              <th>{{ __('relief.aid_type') }}</th>
              <th>{{ app()->getLocale() === 'ar' ? 'وقت التسليم' : 'Delivered At' }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($deliveries as $delivery)
              <tr>
                <td><span class="fw-bold text-dark">{{ $delivery->person?->full_name ?? '-' }}</span></td>
                <td><span class="fw-semibold text-primary">{{ $delivery->person?->id_number ?? '-' }}</span></td>
                <td>{{ $delivery->person?->area?->name ?? '-' }}</td>
                <td>{{ $delivery->person?->zone?->name ?? '-' }}</td>
                <td><span class="badge bg-label-secondary">{{ $delivery->aid_type }}</span></td>
                <td><span class="text-muted" dir="ltr">{{ optional($delivery->delivered_at)->format('Y-m-d H:i') ?? '-' }}</span></td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'لا توجد تسليمات ضمن الفلاتر الحالية.' : 'No deliveries found.' }}</td></tr>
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
            { name: isAr ? 'المنسبون' : 'Assigned', data: assigned },
            { name: isAr ? 'المسلَّم لهم' : 'Delivered', data: delivered }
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
          series: [{ name: isAr ? 'عمليات التسليم' : 'Deliveries', data: timelineCounts }],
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
