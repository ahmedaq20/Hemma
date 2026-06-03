@extends('layouts.app')

@php($pageTitle = 'المستفيدون')

@push('styles')
<style>
  .luxury-filter-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
  }
  .luxury-filter-card .form-control, 
  .luxury-filter-card .form-select {
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background-color: #f8fafc;
      transition: all 0.2s ease-in-out;
  }
  .luxury-filter-card .form-control {
      padding: 0.6rem 1rem;
  }
  .luxury-filter-card .form-control:focus, 
  .luxury-filter-card .form-select:focus {
      background-color: #ffffff;
      border-color: #447ef2;
      box-shadow: 0 0 0 0.2rem rgba(68, 126, 242, 0.15);
  }
  .luxury-filter-card .form-label {
      font-weight: 600;
      color: #334155;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
  }
  /* محاذاة عمود الرقم التسلسلي تحت الألماسة */
  .premium-table-container table tbody td:first-child {
      text-align: right !important;
      padding-right: 1.2rem !important;
  }
  
  /* محاذاة عمود الإجراءات في المنتصف */
  .premium-table-container table tbody td:last-child {
      text-align: center !important;
  }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">المستفيدون</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">إدارة سجلات المستفيدين وحالتهم وتنسيبهم</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    @can('manage-relief')
      <a href="{{ route('relief.people.import.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(68, 126, 242, 0.1); color: #447ef2; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem;">
        <i class="ti ti-file-import fs-5"></i>استيراد Excel
      </a>
      <a href="{{ route('relief.people.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
        <i class="ti ti-plus fs-5"></i>إضافة مستفيد
      </a>
    @endcan
  </div>
</div>

<!-- Alerts -->
<div class="import-alerts-container">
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
</div>

  {{-- صف الفلاتر — نمط Vuexy app-user-list --}}
  <div class="luxury-filter-card mb-4">
    <div class="card-header border-bottom-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
      <h5 class="mb-0 d-flex align-items-center gap-2 fw-bold text-dark">
        <div class="avatar avatar-sm d-flex align-items-center justify-content-center rounded-2" style="background-color: rgba(68, 126, 242, 0.1);">
          <i class="ti ti-filter text-primary fs-5"></i>
        </div>
        تصفية المستفيدين
      </h5>
      @if (request()->hasAny(['area_id', 'status', 'zone_id']))
        <a href="{{ route('relief.people.index') }}" class="btn btn-sm d-flex align-items-center justify-content-center gap-2" style="background-color: #f1f5f9; color: #475569; border-radius: 6px; font-weight: 600;">
          <i class="ti ti-x fs-6"></i>إزالة الفلاتر
        </a>
      @endif
    </div>
    <div class="card-body p-4 pt-3">
      <form method="GET" action="{{ request()->url() }}" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">المنطقة</label>
          <select name="area_id" class="form-select" onchange="this.form.submit()">
            <option value="">كل المناطق</option>
            @foreach ($areas ?? [] as $area)
              <option value="{{ $area->id }}" @selected(request('area_id') == $area->id)>
                {{ $area->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">كل الحالات</option>
            <option value="assigned"   @selected(request('status') === 'assigned')>منسّب</option>
            <option value="unassigned" @selected(request('status') === 'unassigned')>غير منسّب</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحي</label>
          <select name="zone_id" class="form-select" onchange="this.form.submit()">
            <option value="">كل الأحياء</option>
            @foreach ($zones ?? [] as $zone)
              <option value="{{ $zone->id }}" @selected(request('zone_id') == $zone->id)>
                {{ $zone->name }}
              </option>
            @endforeach
          </select>
        </div>
      </form>
    </div>
  </div>

  {{-- الجدول --}}
  <div class="premium-table-container mt-2">
    <div class="table-responsive">
      <table class="table massar-premium-table massar-datatable"
             data-page-length="10"
             data-search-placeholder="ابحث برقم الهوية أو الاسم"
             data-ajax-url="{{ route('relief.people.data', request()->query()) }}">
        <thead>
          <tr>
            <th data-column="id" class="text-start"><span class="th-content">#</span></th>
            <th data-column="id_number"><span class="th-content">رقم الهوية</span></th>
            <th data-column="full_name"><span class="th-content">الاسم الرباعي</span></th>
            <th data-column="status"><span class="th-content">الحالة</span></th>
            <th data-column="assignment"><span class="th-content">التنسيب للمشاريع</span></th>
            <th data-column="area"><span class="th-content">المنطقة</span></th>
            <th data-column="zone"><span class="th-content">الحي</span></th>
            <th data-column="actions" class="no-sort"><span class="th-content">الإجراءات</span></th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
@endsection
