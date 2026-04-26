@extends('layouts.app')

@php($pageTitle = 'لوحة المعلومات')

@section('content')

{{-- ═══════════════════════════════════════════════
     قسم الإغاثة — بطاقات الإحصاء الرئيسية
══════════════════════════════════════════════════ --}}
<div class="row g-6 mb-6">
  @foreach ([
    ['label' => 'المستفيدون',            'value' => $stats['people'],           'icon' => 'ti-id',          'color' => 'primary'],
    ['label' => 'الأسر',                 'value' => $stats['families'],         'icon' => 'ti-home-heart',  'color' => 'info'],
    ['label' => 'المشاريع',              'value' => $stats['projects'],         'icon' => 'ti-package',     'color' => 'success'],
    ['label' => 'سجل المساعدات',         'value' => $stats['aid'],              'icon' => 'ti-history',     'color' => 'warning'],
    ['label' => 'المستفيدون المنسبون',   'value' => $stats['assigned_people'],  'icon' => 'ti-user-check',  'color' => 'success'],
    ['label' => 'غير المنسبين',          'value' => $stats['unassigned_people'],'icon' => 'ti-user-x',     'color' => 'danger'],
  ] as $card)
    <div class="col-sm-6 col-xl-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">{{ $card['label'] }}</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">{{ number_format($card['value']) }}</h4>
              </div>
              <small class="text-muted">إجمالي السجلات في النظام</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }} ti-26px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>

{{-- ═══════════════════════════════════════════════
     مؤشرات التعليم
══════════════════════════════════════════════════ --}}
@can('view-education')
<div class="card mb-6">
  <div class="card-header d-flex align-items-center justify-content-between">
    <div>
      <h5 class="card-title mb-0">
        <i class="ti ti-school me-2 text-info"></i>مؤشرات التعليم
      </h5>
      <small class="text-muted">نظرة عامة على الوضع التعليمي الحالي</small>
    </div>
    @can('view-education-reports')
      <a href="{{ route('education.reports.index') }}" class="btn btn-sm btn-label-info">
        <i class="ti ti-chart-bar me-1"></i>تقارير التعليم
      </a>
    @endcan
  </div>
  <div class="card-body">
    <div class="row g-4">
      @foreach ([
        ['label' => 'إجمالي الطلاب',    'value' => $educationStats['students'],         'icon' => 'ti-users-group',    'color' => 'info'],
        ['label' => 'عدد الصفوف',        'value' => $educationStats['rooms'],            'icon' => 'ti-school',         'color' => 'primary'],
        ['label' => 'حضور اليوم',        'value' => $educationStats['attendance_today'], 'icon' => 'ti-calendar-check', 'color' => 'success'],
        ['label' => 'حاضر اليوم',        'value' => $educationStats['present_today'],    'icon' => 'ti-user-check',     'color' => 'success'],
        ['label' => 'نقلات هذا الشهر',   'value' => $educationStats['transfers_month'],  'icon' => 'ti-switch-2',       'color' => 'warning'],
      ] as $card)
        <div class="col-sm-6 col-xl-4">
          <div class="d-flex align-items-center gap-3 p-3 rounded border">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }} ti-22px"></i>
              </span>
            </div>
            <div>
              <div class="text-heading fw-medium">{{ number_format($card['value']) }}</div>
              <small class="text-muted">{{ $card['label'] }}</small>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endcan

{{-- ═══════════════════════════════════════════════
     مؤشرات المطابخ
══════════════════════════════════════════════════ --}}
@can('view-kitchens')
<div class="card mb-6">
  <div class="card-header d-flex align-items-center justify-content-between">
    <div>
      <h5 class="card-title mb-0">
        <i class="ti ti-building-store me-2 text-warning"></i>مؤشرات المطابخ
      </h5>
      <small class="text-muted">حالة المخزون والطلبات لهذا الشهر</small>
    </div>
    @can('view-kitchens-reports')
      <a href="{{ route('kitchens.reports.index') }}" class="btn btn-sm btn-label-warning">
        <i class="ti ti-chart-bar me-1"></i>تقارير المطابخ
      </a>
    @endcan
  </div>
  <div class="card-body">
    <div class="row g-4">
      @foreach ([
        ['label' => 'عدد المطابخ',           'value' => $kitchenStats['kitchens'],               'icon' => 'ti-building-store',  'color' => 'warning'],
        ['label' => 'إدخال هذا الشهر',        'value' => number_format($kitchenStats['inventory_in_month'], 2),  'icon' => 'ti-arrow-bar-down',  'color' => 'success'],
        ['label' => 'صرف هذا الشهر',          'value' => number_format($kitchenStats['inventory_out_month'], 2), 'icon' => 'ti-arrow-bar-up',    'color' => 'danger'],
        ['label' => 'طلبات قيد الانتظار',     'value' => $kitchenStats['orders_pending'],         'icon' => 'ti-clock',           'color' => 'warning'],
        ['label' => 'طلبات مسلّمة (شهر)',      'value' => $kitchenStats['orders_delivered_month'], 'icon' => 'ti-circle-check',    'color' => 'success'],
        ['label' => 'تنبيهات نقص المخزون',    'value' => $kitchenStats['low_stock_items'],        'icon' => 'ti-alert-triangle',  'color' => $kitchenStats['low_stock_items'] > 0 ? 'danger' : 'secondary'],
      ] as $card)
        <div class="col-sm-6 col-xl-4">
          <div class="d-flex align-items-center gap-3 p-3 rounded border">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }} ti-22px"></i>
              </span>
            </div>
            <div>
              <div class="text-heading fw-medium">{{ $card['value'] }}</div>
              <small class="text-muted">{{ $card['label'] }}</small>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endcan

{{-- ═══════════════════════════════════════════════
     سجل العمليات الأخير
══════════════════════════════════════════════════ --}}
@can('view-activity-logs')
<div class="row g-6 mb-6">
  @foreach ([
    ['label' => 'سجلات اليوم',    'value' => $activityLogStats['today'] ?? 0,       'icon' => 'ti-calendar-stats',  'color' => 'primary'],
    ['label' => 'آخر ٧ أيام',    'value' => $activityLogStats['last_7_days'] ?? 0,  'icon' => 'ti-chart-line',      'color' => 'info'],
    ['label' => 'إجمالي السجلات', 'value' => $activityLogStats['total'] ?? 0,        'icon' => 'ti-history-toggle',  'color' => 'secondary'],
  ] as $card)
    <div class="col-sm-6 col-xl-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">{{ $card['label'] }}</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">{{ number_format($card['value']) }}</h4>
              </div>
              <small class="text-muted">سجل عمليات النظام</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }} ti-26px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h5 class="card-title mb-0">
      <i class="ti ti-history me-2 text-secondary"></i>آخر العمليات
    </h5>
    <a href="{{ route('access.activity-logs.index') }}" class="btn btn-sm btn-label-secondary">
      <i class="ti ti-external-link me-1"></i>السجل الكامل
    </a>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في السجل">
      <thead>
        <tr>
          <th>الوقت</th>
          <th>المستخدم</th>
          <th>الإجراء</th>
          <th>النموذج</th>
          <th>المعرف</th>
          <th>IP</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($recentActivityLogs as $log)
          <tr>
            <td>
              <small class="text-muted">{{ $log->created_at?->format('Y-m-d H:i') }}</small>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="avatar avatar-xs">
                  <span class="avatar-initial rounded-circle bg-label-primary" style="font-size:.65rem;">
                    {{ mb_substr($log->user?->name ?? 'ن', 0, 1) }}
                  </span>
                </span>
                <span class="text-heading">{{ $log->user?->name ?? 'النظام' }}</span>
              </div>
            </td>
            <td><code class="text-body">{{ $log->action }}</code></td>
            <td><span class="badge bg-label-secondary">{{ class_basename($log->model_type) }}</span></td>
            <td>{{ $log->model_id ?? '-' }}</td>
            <td><small class="text-muted">{{ $log->ip ?? '-' }}</small></td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-5">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-list-search ti-2xl"></i>
                <span>لا توجد عمليات مسجّلة.</span>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endcan

@endsection
