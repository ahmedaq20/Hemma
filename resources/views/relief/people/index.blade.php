@extends('layouts.app')

@php($pageTitle = 'المستفيدون')

@section('content')
<div class="card massar-table-card">

  {{-- رأس البطاقة --}}
  <div class="card-header border-bottom d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">المستفيدون</h5>
      <small class="text-muted">إدارة سجلات المستفيدين وحالتهم وتنسيبهم</small>
    </div>
    <div class="d-flex gap-2">
      @can('manage-relief')
        <a href="{{ route('relief.people.import.create') }}" class="btn btn-label-primary">
          <i class="ti ti-file-import me-1"></i>استيراد Excel
        </a>
        <a href="{{ route('relief.people.create') }}" class="btn btn-primary">
          <i class="ti ti-plus me-1"></i>إضافة مستفيد
        </a>
      @endcan
    </div>
  </div>

  @if (session('import_summary'))
    @php($summary = session('import_summary'))
    <div class="card-body border-bottom">
      <div class="alert {{ ($summary['failed_count'] ?? 0) > 0 ? 'alert-warning' : 'alert-success' }} mb-0">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
          <div>
            <h6 class="alert-heading mb-1">
              <i class="ti {{ ($summary['failed_count'] ?? 0) > 0 ? 'ti-alert-triangle' : 'ti-circle-check' }} me-1"></i>
              نتيجة استيراد ملف Excel
            </h6>
            <p class="mb-0">
              تمت معالجة {{ number_format($summary['total_count'] ?? 0) }} صف:
              تم إنشاء {{ number_format($summary['created_count'] ?? 0) }} مستفيد،
              تم تخطي {{ number_format($summary['skipped_count'] ?? 0) }} صف،
              وفشل {{ number_format($summary['failed_count'] ?? 0) }} صف.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-label-primary">إجمالي: {{ number_format($summary['total_count'] ?? 0) }}</span>
            <span class="badge bg-label-success">تم الرفع: {{ number_format($summary['created_count'] ?? 0) }}</span>
            <span class="badge bg-label-warning">متخطى: {{ number_format($summary['skipped_count'] ?? 0) }}</span>
            <span class="badge bg-label-danger">أخطاء: {{ number_format($summary['failed_count'] ?? 0) }}</span>
          </div>
        </div>

        @if (! empty($summary['errors']))
          <hr>
          <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <strong>أهم الملاحظات:</strong>
            @if (! empty($summary['error_report_token']))
              <a href="{{ route('relief.people.import.errors.download', $summary['error_report_token']) }}" class="btn btn-sm btn-label-warning">
                <i class="ti ti-file-spreadsheet me-1"></i>
                تنزيل ملف الأخطاء Excel
              </a>
            @endif
          </div>
          <ul class="mb-0 mt-2">
            @foreach ($summary['errors'] as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>
  @endif

  @if (session('import_errors'))
    <div class="card-body border-bottom">
      <div class="alert alert-warning mb-0">
        <strong>ملاحظات الاستيراد:</strong>
        <ul class="mb-0 mt-2">
          @foreach (session('import_errors') as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  {{-- صف الفلاتر — نمط Vuexy app-user-list --}}
  <div class="card-body border-bottom py-4">
    <form method="GET" action="{{ request()->url() }}" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label form-label-sm">المنطقة</label>
        <select name="area_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">كل المناطق</option>
          @foreach ($areas ?? [] as $area)
            <option value="{{ $area->id }}" @selected(request('area_id') == $area->id)>
              {{ $area->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label form-label-sm">الحالة</label>
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">كل الحالات</option>
          <option value="assigned"   @selected(request('status') === 'assigned')>منسّب</option>
          <option value="unassigned" @selected(request('status') === 'unassigned')>غير منسّب</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label form-label-sm">الحي</label>
        <select name="zone_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">كل الأحياء</option>
          @foreach ($zones ?? [] as $zone)
            <option value="{{ $zone->id }}" @selected(request('zone_id') == $zone->id)>
              {{ $zone->name }}
            </option>
          @endforeach
        </select>
      </div>
      @if (request()->hasAny(['area_id', 'status', 'zone_id']))
        <div class="col-md-3">
          <a href="{{ route('relief.people.index') }}" class="btn btn-sm btn-label-secondary w-100">
            <i class="ti ti-x me-1"></i>إزالة الفلاتر
          </a>
        </div>
      @endif
    </form>
  </div>

  {{-- الجدول --}}
  <div class="table-responsive">
    <table class="table border-top massar-datatable"
           data-page-length="10"
           data-search-placeholder="ابحث برقم الهوية أو الاسم"
           data-head-label="قائمة المستفيدين"
           data-ajax-url="{{ route('relief.people.data', request()->query()) }}">
      <thead>
        <tr>
          <th data-column="id">#</th>
          <th data-column="id_number">رقم الهوية</th>
          <th data-column="full_name">الاسم الرباعي</th>
          <th data-column="status">الحالة</th>
          <th data-column="assignment">التنسيب للمشاريع</th>
          <th data-column="area">المنطقة</th>
          <th data-column="zone">الحي</th>
          <th data-column="actions" class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>
@endsection
