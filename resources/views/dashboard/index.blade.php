@extends('layouts.app')

@php($pageTitle = 'لوحة المعلومات')

@section('content')

{{-- ═══════════════════════════════════════════════
     قسم الإغاثة — بطاقات الإحصاء الرئيسية
══════════════════════════════════════════════════ --}}
<div class="row g-6 mb-6">
  @foreach ([
    ['label' => 'المستفيدون',            'value' => $stats['people'],           'icon' => 'ti-id',          'color' => 'primary', 'trend' => '5+', 'trend_type' => 'success'],
    ['label' => 'الأسر',                 'value' => $stats['families'],         'icon' => 'ti-home-heart',  'color' => 'info',    'trend' => '12+', 'trend_type' => 'info'],
    ['label' => 'المشاريع',              'value' => $stats['projects'],         'icon' => 'ti-package',     'color' => 'success', 'trend' => '2+', 'trend_type' => 'success'],
    ['label' => 'سجل المساعدات',         'value' => $stats['aid'],              'icon' => 'ti-history',     'color' => 'warning', 'trend' => '3+', 'trend_type' => 'warning'],
    ['label' => 'المستفيدون المنسبون',   'value' => $stats['assigned_people'],  'icon' => 'ti-user-check',  'color' => 'success', 'trend' => '8+', 'trend_type' => 'success'],
    ['label' => 'غير المنسبين',          'value' => $stats['unassigned_people'],'icon' => 'ti-user-x',     'color' => 'danger',  'trend' => '1-', 'trend_type' => 'danger'],
  ] as $card)
    <div class="col-sm-6 col-xl-4">
      <div class="card card-premium-stats">
        <div class="card-stats-header">
          <div class="card-stats-badge {{ $card['trend_type'] }}">
            {{ $card['trend'] }} 
            @if(str_contains($card['trend'], '+')) <i class="ti ti-arrow-up ti-xs"></i> @else <i class="ti ti-arrow-down ti-xs"></i> @endif
          </div>
          <div class="card-stats-icon-wrapper icon-glow-{{ $card['color'] }}">
            <i class="ti {{ $card['icon'] }}"></i>
          </div>
        </div>
        <div class="card-stats-body">
          <div class="card-stats-number">{{ number_format($card['value']) }}</div>
          <div class="card-stats-label">{{ $card['label'] }}</div>
        </div>
        <div class="card-stats-footer-line">
          <div class="card-stats-footer-progress bg-line-{{ $card['color'] }}" style="width: {{ rand(30, 80) }}%"></div>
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
        ['label' => 'إجمالي الطلاب',    'value' => $educationStats['students'],         'icon' => 'ti-users-group',    'color' => 'info',    'trend' => '12%+', 'trend_type' => 'info'],
        ['label' => 'عدد الصفوف',        'value' => $educationStats['rooms'],            'icon' => 'ti-school',         'color' => 'primary', 'trend' => '2+',   'trend_type' => 'success'],
        ['label' => 'حضور اليوم',        'value' => $educationStats['attendance_today'], 'icon' => 'ti-calendar-check', 'color' => 'success', 'trend' => '4%+',  'trend_type' => 'success'],
        ['label' => 'حاضر اليوم',        'value' => $educationStats['present_today'],    'icon' => 'ti-user-check',     'color' => 'success', 'trend' => '2+',   'trend_type' => 'success'],
        ['label' => 'نقلات هذا الشهر',   'value' => $educationStats['transfers_month'],  'icon' => 'ti-switch-2',       'color' => 'warning', 'trend' => '0',    'trend_type' => 'info'],
      ] as $card)
        <div class="col-sm-6 col-xl-4">
          <div class="card card-premium-stats shadow-sm border-0">
            <div class="card-stats-header">
              <div class="card-stats-badge {{ $card['trend_type'] }}">
                {{ $card['trend'] }}
              </div>
              <div class="card-stats-icon-wrapper icon-glow-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }}"></i>
              </div>
            </div>
            <div class="card-stats-body">
              <div class="card-stats-number">{{ number_format($card['value']) }}</div>
              <div class="card-stats-label">{{ $card['label'] }}</div>
            </div>
            <div class="card-stats-footer-line">
              <div class="card-stats-footer-progress bg-line-{{ $card['color'] }}" style="width: {{ rand(40, 90) }}%"></div>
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
        ['label' => 'عدد المطابخ',           'value' => $kitchenStats['kitchens'],               'icon' => 'ti-building-store',  'color' => 'warning', 'trend' => '2+', 'trend_type' => 'success'],
        ['label' => 'إدخال هذا الشهر',        'value' => number_format($kitchenStats['inventory_in_month'], 2),  'icon' => 'ti-arrow-bar-down',  'color' => 'success', 'trend' => '5%+', 'trend_type' => 'success'],
        ['label' => 'صرف هذا الشهر',          'value' => number_format($kitchenStats['inventory_out_month'], 2), 'icon' => 'ti-arrow-bar-up',    'color' => 'danger', 'trend' => '3%+', 'trend_type' => 'danger'],
        ['label' => 'طلبات قيد الانتظار',     'value' => $kitchenStats['orders_pending'],         'icon' => 'ti-clock',           'color' => 'warning', 'trend' => '0', 'trend_type' => 'info'],
        ['label' => 'طلبات مسلّمة (شهر)',      'value' => $kitchenStats['orders_delivered_month'], 'icon' => 'ti-circle-check',    'color' => 'success', 'trend' => '2+', 'trend_type' => 'success'],
        ['label' => 'تنبيهات نقص المخزون',    'value' => $kitchenStats['low_stock_items'],        'icon' => 'ti-alert-triangle',  'color' => $kitchenStats['low_stock_items'] > 0 ? 'danger' : 'secondary', 'trend' => '!', 'trend_type' => 'danger'],
      ] as $card)
        <div class="col-sm-6 col-xl-4">
          <div class="card card-premium-stats shadow-sm border-0">
            <div class="card-stats-header">
              <div class="card-stats-badge {{ $card['trend_type'] }}">
                {{ $card['trend'] }}
              </div>
              <div class="card-stats-icon-wrapper icon-glow-{{ $card['color'] }}">
                <i class="ti {{ $card['icon'] }}"></i>
              </div>
            </div>
            <div class="card-stats-body">
              <div class="card-stats-number">{{ $card['value'] }}</div>
              <div class="card-stats-label">{{ $card['label'] }}</div>
            </div>
            <div class="card-stats-footer-line">
              <div class="card-stats-footer-progress bg-line-{{ $card['color'] }}" style="width: {{ rand(20, 70) }}%"></div>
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
    ['label' => 'سجلات اليوم',    'value' => $activityLogStats['today'] ?? 0,       'icon' => 'ti-calendar-stats',  'color' => 'primary', 'trend' => 'New', 'trend_type' => 'success'],
    ['label' => 'آخر ٧ أيام',    'value' => $activityLogStats['last_7_days'] ?? 0,  'icon' => 'ti-chart-line',      'color' => 'info',    'trend' => 'Hot', 'trend_type' => 'danger'],
    ['label' => 'إجمالي السجلات', 'value' => $activityLogStats['total'] ?? 0,        'icon' => 'ti-history-toggle',  'color' => 'secondary', 'trend' => 'Total', 'trend_type' => 'info'],
  ] as $card)
    <div class="col-sm-6 col-xl-4">
      <div class="card card-premium-stats">
        <div class="card-stats-header">
          <div class="card-stats-badge {{ $card['trend_type'] }}">
            {{ $card['trend'] }}
          </div>
          <div class="card-stats-icon-wrapper icon-glow-{{ $card['color'] }}">
            <i class="ti {{ $card['icon'] }}"></i>
          </div>
        </div>
        <div class="card-stats-body">
          <div class="card-stats-number">{{ number_format($card['value']) }}</div>
          <div class="card-stats-label">{{ $card['label'] }}</div>
        </div>
        <div class="card-stats-footer-line">
          <div class="card-stats-footer-progress bg-line-{{ $card['color'] }}" style="width: {{ rand(10, 100) }}%"></div>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="premium-table-container mt-6">
  <div class="card-header d-flex align-items-center justify-content-between px-0">
    <h5 class="card-title mb-0">
      <i class="ti ti-history me-2 text-secondary"></i>آخر العمليات
    </h5>
    <a href="{{ route('access.activity-logs.index') }}" class="btn btn-sm btn-label-secondary">
      <i class="ti ti-external-link me-1"></i>السجل الكامل
    </a>
  </div>
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن موظف بالاسم، الهوية، أو أي معلومة متاحة..">
      <thead>
        <tr>
          <th><span class="th-content">الوقت</span></th>
          <th><span class="th-content">المستخدم</span></th>
          <th><span class="th-content">الإجراء</span></th>
          <th><span class="th-content">النموذج</span></th>
          <th><span class="th-content">المعرف</span></th>
          <th><span class="th-content">IP</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($recentActivityLogs as $log)
          <tr>
            <td>
              <small class="text-muted fw-medium">{{ $log->created_at?->format('Y-m-d H:i') }}</small>
            </td>
            <td>
              <div class="d-flex align-items-center justify-content-center gap-2">
                <span class="avatar avatar-xs">
                  <span class="avatar-initial rounded-circle bg-label-primary" style="font-size:.65rem;">
                    {{ mb_substr($log->user?->name ?? 'ن', 0, 1) }}
                  </span>
                </span>
                <span class="text-heading fw-bold">{{ $log->user?->name ?? 'النظام' }}</span>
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
