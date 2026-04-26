@extends('layouts.app')

@php($pageTitle = 'الموظفون')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الموظفون</h5>
      <small class="text-muted">إدارة الكادر التعليمي والإداري داخل المدارس.</small>
    </div>
    @can('manage-employees')
      <a href="{{ route('education.employees.create') }}" class="btn btn-primary">إضافة موظف</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن موظف" data-head-label="قائمة الموظفين">
      <thead>
        <tr>
          <th>#</th>
          <th>رقم الهوية</th>
          <th>الاسم الرباعي</th>
          <th>الوظيفة</th>
          <th>الدرجة العلمية</th>
          <th>المدرسة</th>
          <th>المدرسة القديمة</th>
          <th>السكن القديم</th>
          <th>السكن الجديد</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($employees as $employee)
          <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->id_number ?: '-' }}</td>
            <td>{{ $employee->display_name }}</td>
            <td>{{ $employee->job_title }}</td>
            <td>{{ $employee->scientific_degree_label }}</td>
            <td>{{ $employee->school?->name ?? '-' }}</td>
            <td>{{ $employee->previous_school ?: '-' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($employee->old_housing_address ?: '-', 36) }}</td>
            <td>{{ \Illuminate\Support\Str::limit($employee->new_housing_address ?: '-', 36) }}</td>
            <td>
              @can('manage-employees')
                <div class="massar-actions">
                  <a href="{{ route('education.employees.edit', $employee) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('education.employees.destroy', $employee)" />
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
