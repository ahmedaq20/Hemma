@extends('layouts.app')

@php($pageTitle = 'المدارس')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">المدارس</h5>
      <small class="text-muted">إدارة المدارس وإعدادات الطاقة الاستيعابية للصفوف.</small>
    </div>
    @can('manage-schools')
      <a href="{{ route('education.schools.create') }}" class="btn btn-primary">إضافة مدرسة</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مدرسة" data-head-label="قائمة المدارس">
      <thead>
        <tr>
          <th>#</th>
          <th>الشعار</th>
          <th>اسم المدرسة</th>
          <th>الحالة</th>
          <th>العنوان</th>
          <th>المدير</th>
          <th>الحد الأقصى للصف</th>
          <th>الصفوف</th>
          <th>الطلاب</th>
          <th>الموظفون</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($schools as $school)
          <tr>
            <td>{{ $school->id }}</td>
            <td>
              @if ($school->logo_path)
                <img src="{{ asset('storage/'.$school->logo_path) }}" alt="logo" style="height:34px;width:34px;object-fit:cover;border-radius:8px;">
              @else
                -
              @endif
            </td>
            <td>{{ $school->name }}</td>
            <td>
              <span class="badge {{ $school->status === 'active' ? 'bg-label-success' : 'bg-label-secondary' }}">
                {{ config('massar.school_status_labels.'.$school->status, $school->status) }}
              </span>
            </td>
            <td>{{ $school->address ?: '-' }}</td>
            <td>{{ $school->manager?->name ?? '-' }}</td>
            <td>{{ $school->setting?->max_students_per_room ?? 35 }}</td>
            <td>{{ $school->rooms_count }}</td>
            <td>{{ $school->students_count }}</td>
            <td>{{ $school->employees_count }}</td>
            <td>
              @can('manage-schools')
                <div class="massar-actions">
                  <a href="{{ route('education.schools.edit', $school) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('education.schools.destroy', $school)" />
                </div>
              @else
                -
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
