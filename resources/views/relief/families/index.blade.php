@extends('layouts.app')

@php($pageTitle = 'الأسر')

@section('content')

@push('styles')
<style>
  .premium-stat-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
      transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .premium-stat-card:hover {
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
      transform: translateY(-2px);
      border-color: rgba(203, 213, 225, 0.8);
  }
  .stat-icon-box {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
  }
  /* محاذاة عمود الرقم التسلسلي تحت الألماسة */
  .premium-table-container table tbody td:first-child {
      text-align: right !important;
      padding-right: 1.2rem !important;
  }
  .massar-actions form button {
      border-radius: 6px !important;
      background-color: rgba(234, 84, 85, 0.1) !important;
      color: #ea5455 !important;
      transition: all 0.2s ease;
  }
  .massar-actions form button i {
      color: #ea5455 !important;
  }
  .massar-actions form button:hover {
      background-color: #ea5455 !important;
      color: #ffffff !important;
  }
  .massar-actions form button:hover i {
      color: #ffffff !important;
  }
</style>
@endpush

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">الأسر</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">إدارة بيانات الأسر المسجلة، تكوينها، وربطها بالمشاريع.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    @can('manage-relief')
      <a href="{{ route('relief.families.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
        <i class="ti ti-plus fs-5"></i>إضافة أسرة
      </a>
    @endcan
  </div>
</div>

{{-- بطاقات الإحصاء --}}
<div class="row g-4 mb-5">
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-primary text-primary flex-shrink-0">
            <i class="ti ti-home-heart fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">إجمالي الأسر</span>
            <span class="text-muted" style="font-size: 0.75rem;">جميع الأسر المسجّلة</span>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark">{{ $families->count() }}</h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-warning text-warning flex-shrink-0">
            <i class="ti ti-users fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">إجمالي الأفراد</span>
            <span class="text-muted" style="font-size: 0.75rem;">أفراد داخل جميع الأسر</span>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark">{{ $families->sum(fn($f) => $f->members->count()) }}</h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-success text-success flex-shrink-0">
            <i class="ti ti-users-group fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">أكبر أسرة</span>
            <span class="text-muted" style="font-size: 0.75rem;">أكبر عدد أفراد في أسرة</span>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark">{{ $families->max(fn($f) => $f->members->count()) ?? 0 }}</h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-info text-info flex-shrink-0">
            <i class="ti ti-chart-bar fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">متوسط حجم الأسرة</span>
            <span class="text-muted" style="font-size: 0.75rem;">متوسط عدد أفراد الأسرة</span>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark">{{ $families->count() > 0 ? number_format($families->avg(fn($f) => $f->members->count()), 1) : '0' }}</h3>
      </div>
    </div>
  </div>
</div>

{{-- جدول الأسر --}}
<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable"
           data-page-length="10"
           data-exportable="true"
           data-search-placeholder="ابحث برقم الأسرة أو اسم رب الأسرة">
      <thead>
        <tr>
          <th class="text-start"><span class="th-content">#</span></th>
          <th><span class="th-content">رقم الأسرة</span></th>
          <th><span class="th-content">رب الأسرة</span></th>
          <th><span class="th-content">عدد الأفراد</span></th>
          <th class="no-sort"><span class="th-content">الإجراءات</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($families as $family)
          <tr>
            <td>{{ $family->id }}</td>
            <td>
              <span class="badge bg-label-secondary">{{ $family->family_number }}</span>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="avatar avatar-sm">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ mb_substr($family->headPerson?->first_name ?? 'أ', 0, 1) }}
                  </span>
                </span>
                <span class="text-heading">
                  {{ $family->headPerson?->first_name }} {{ $family->headPerson?->last_name }}
                </span>
              </div>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-label-info">{{ $family->members->count() }} فرد</span>
              </div>
            </td>
            <td>
              <div class="massar-actions d-flex align-items-center">
                @can('manage-relief')
                  <a href="{{ route('relief.families.edit', $family) }}"
                     class="btn btn-sm btn-icon rounded-2 me-1"
                     style="color: #447ef2; background-color: rgba(68, 126, 242, 0.1);"
                     data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('relief.families.destroy', $family)" />
                @endcan
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-6">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-home-off ti-2xl"></i>
                <span>لا توجد أسر مسجّلة.</span>
                @can('manage-relief')
                  <a href="{{ route('relief.families.create') }}" class="btn d-flex align-items-center justify-content-center gap-2 mt-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
                    <i class="ti ti-plus fs-5"></i>إضافة أسرة
                  </a>
                @endcan
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
