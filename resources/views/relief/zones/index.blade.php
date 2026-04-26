@extends('layouts.app')

@php($pageTitle = 'الأحياء')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الأحياء</h5>
      <small class="text-muted">الأحياء والمربعات المرتبطة بكل منطقة.</small>
    </div>
    <a href="{{ route('relief.zones.create') }}" class="btn btn-primary">إضافة حي</a>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن حي" data-head-label="قائمة الأحياء">
      <thead><tr><th>#</th><th>الاسم</th><th>المنطقة</th><th class="no-sort">الإجراءات</th></tr></thead>
      <tbody>
        @forelse ($zones as $zone)
          <tr>
            <td>{{ $zone->id }}</td>
            <td>{{ $zone->name }}</td>
            <td>{{ $zone->area?->name }}</td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('relief.zones.edit', $zone) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.zones.destroy', $zone)" />
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center py-4">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
