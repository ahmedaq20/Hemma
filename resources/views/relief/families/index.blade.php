@extends('layouts.app')

@php($pageTitle = 'الأسر')

@section('content')

{{-- بطاقات الإحصاء --}}
<div class="row g-6 mb-6">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">إجمالي الأسر</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2">{{ $families->count() }}</h4>
            </div>
            <small class="text-muted">جميع الأسر المسجّلة</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="ti ti-home-heart ti-26px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">إجمالي الأفراد</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2">{{ $families->sum(fn($f) => $f->members->count()) }}</h4>
            </div>
            <small class="text-muted">أفراد داخل جميع الأسر</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-info">
              <i class="ti ti-users ti-26px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">أكبر أسرة</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2">{{ $families->max(fn($f) => $f->members->count()) ?? 0 }}</h4>
            </div>
            <small class="text-muted">أكبر عدد أفراد في أسرة</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="ti ti-users-group ti-26px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">متوسط حجم الأسرة</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2">
                {{ $families->count() > 0 ? number_format($families->avg(fn($f) => $f->members->count()), 1) : '0' }}
              </h4>
            </div>
            <small class="text-muted">متوسط عدد أفراد الأسرة</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning">
              <i class="ti ti-chart-bar ti-26px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- جدول الأسر --}}
<div class="card massar-table-card">
  <div class="card-header border-bottom d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">قائمة الأسر</h5>
      <small class="text-muted">إدارة الأسر ورب الأسرة وعدد أفرادها</small>
    </div>
    @can('manage-relief')
      <a href="{{ route('relief.families.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i>إضافة أسرة
      </a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable"
           data-page-length="10"
           data-exportable="true"
           data-search-placeholder="ابحث برقم الأسرة أو اسم رب الأسرة"
           data-head-label="قائمة الأسر">
      <thead>
        <tr>
          <th>#</th>
          <th>رقم الأسرة</th>
          <th>رب الأسرة</th>
          <th>عدد الأفراد</th>
          <th class="no-sort">الإجراءات</th>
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
              <div class="massar-actions">
                @can('manage-relief')
                  <a href="{{ route('relief.families.edit', $family) }}"
                     class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill"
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
                  <a href="{{ route('relief.families.create') }}" class="btn btn-sm btn-primary mt-1">
                    <i class="ti ti-plus me-1"></i>إضافة أسرة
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
