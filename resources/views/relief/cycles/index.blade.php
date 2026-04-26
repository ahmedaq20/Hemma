@extends('layouts.app')

@php($pageTitle = 'الدورات')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الدورات</h5>
      <small class="text-muted">الدورات الإغاثية المرتبطة بالمشاريع والمستفيدين.</small>
    </div>
    <a href="{{ route('relief.cycles.create') }}" class="btn btn-primary">إضافة دورة</a>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن دورة" data-head-label="قائمة الدورات">
      <thead><tr><th>#</th><th>الاسم</th><th>المستفيدون</th><th>المشاريع</th><th class="no-sort">الإجراءات</th></tr></thead>
      <tbody>
        @forelse ($cycles as $cycle)
          <tr>
            <td>{{ $cycle->id }}</td>
            <td>{{ $cycle->name }}</td>
            <td>{{ $cycle->people_count }}</td>
            <td>{{ $cycle->projects_count }}</td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('relief.cycles.edit', $cycle) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.cycles.destroy', $cycle)" />
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-4">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
