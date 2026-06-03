@extends('layouts.app')

@php($pageTitle = 'الموظفون')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">إدارة الموظفين</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">إدارة بيانات الكادر التعليمي والإداري وتوزيعهم على المدارس.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    @can('manage-employees')
      <a href="{{ route('education.employees.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
        <i class="ti ti-plus fs-5"></i> إضافة موظف
      </a>
    @endcan
  </div>
</div>

<div class="premium-table-container mb-4">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن موظف">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">رقم الهوية</span></th>
          <th><span class="th-content">الاسم الرباعي</span></th>
          <th><span class="th-content">الوظيفة</span></th>
          <th><span class="th-content">الدرجة العلمية</span></th>
          <th><span class="th-content">المدرسة الحالية</span></th>
          <th><span class="th-content">المدرسة القديمة</span></th>
          <th><span class="th-content">السكن القديم</span></th>
          <th><span class="th-content">السكن الجديد</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">الإجراءات</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($employees as $employee)
          <tr>
            <td><span class="text-secondary fw-bold">{{ $employee->id }}</span></td>
            <td><span class="text-muted">{{ $employee->id_number ?: '-' }}</span></td>
            <td><span class="fw-bold text-dark">{{ $employee->display_name }}</span></td>
            <td><span class="badge bg-label-primary" style="border-radius: 6px; padding: 0.4rem 0.8rem;">{{ $employee->job_title }}</span></td>
            <td><span class="badge bg-label-info" style="border-radius: 6px; padding: 0.4rem 0.8rem;">{{ $employee->scientific_degree_label }}</span></td>
            <td><span class="text-secondary fw-bold">{{ $employee->school?->name ?? '-' }}</span></td>
            <td><span class="text-muted">{{ $employee->previous_school ?: '-' }}</span></td>
            <td><span class="text-muted" style="font-size: 0.9rem;">{{ \Illuminate\Support\Str::limit($employee->old_housing_address ?: '-', 36) }}</span></td>
            <td><span class="text-muted" style="font-size: 0.9rem;">{{ \Illuminate\Support\Str::limit($employee->new_housing_address ?: '-', 36) }}</span></td>
            <td class="text-center">
              @can('manage-employees')
                <div class="d-flex justify-content-center align-items-center gap-2">
                  <a href="{{ route('education.employees.edit', $employee) }}" class="btn btn-sm btn-icon btn-label-primary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit fs-5"></i>
                  </a>
                  <div class="text-danger">
                    <x-delete-form :action="route('education.employees.destroy', $employee)" />
                  </div>
                </div>
              @else
                <span class="text-muted">-</span>
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
