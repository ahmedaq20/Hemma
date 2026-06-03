@extends('layouts.app')

@php($pageTitle = 'المدارس')

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">المدارس</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">إدارة المدارس وإعدادات الطاقة الاستيعابية للصفوف.</p>
  </div>
  @can('manage-schools')
    <a href="{{ route('education.schools.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>إضافة مدرسة
    </a>
  @endcan
</div>

<div class="premium-table-container">
  <!-- <div class="p-4 border-bottom d-flex align-items-center gap-3">
    <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
      <i class="ti ti-school fs-4 text-primary"></i>
    </div>
    <div>
      <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">قائمة المدارس</h5>
      <small class="text-muted">المدارس المسجلة في النظام.</small>
    </div>
  </div> -->
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مدرسة">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">الشعار</span></th>
          <th><span class="th-content">اسم المدرسة</span></th>
          <th><span class="th-content">الحالة</span></th>
          <th><span class="th-content">العنوان</span></th>
          <th><span class="th-content">المدير</span></th>
          <th><span class="th-content">سعة الصف</span></th>
          <th><span class="th-content">الصفوف</span></th>
          <th><span class="th-content">الطلاب</span></th>
          <th><span class="th-content">الموظفون</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">الإجراءات</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($schools as $school)
          <tr>
            <td>{{ $school->id }}</td>
            <td>
              @if ($school->logo_path)
                <img src="{{ asset('storage/'.$school->logo_path) }}" alt="logo" style="height:40px;width:40px;object-fit:cover;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">
              @else
                <div class="d-flex justify-content-center align-items-center bg-label-secondary" style="height:40px;width:40px;border-radius:10px;">
                  <i class="ti ti-school fs-5 text-secondary"></i>
                </div>
              @endif
            </td>
            <td><span class="fw-semibold text-dark">{{ $school->name }}</span></td>
            <td>
              <span class="badge {{ $school->status === 'active' ? 'bg-label-success' : 'bg-label-secondary' }} px-3" style="border-radius: 6px;">
                {{ config('massar.school_status_labels.'.$school->status, $school->status) }}
              </span>
            </td>
            <td><span class="text-muted">{{ $school->address ?: '-' }}</span></td>
            <td>{{ $school->manager?->name ?? '-' }}</td>
            <td><span class="badge bg-label-info px-2" style="border-radius: 6px;">{{ $school->setting?->max_students_per_room ?? 35 }}</span></td>
            <td>{{ $school->rooms_count }}</td>
            <td>{{ $school->students_count }}</td>
            <td>{{ $school->employees_count }}</td>
            <td>
              @can('manage-schools')
                <div class="massar-actions d-flex align-items-center justify-content-center gap-1">
                  <a href="{{ route('education.schools.edit', $school) }}" class="action-btn-edit" data-bs-toggle="tooltip" title="تعديل">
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

@push('styles')
<style>
  .action-btn-edit {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background-color: rgba(68, 126, 242, 0.08);
    color: #447ef2;
    transition: all 0.2s ease;
  }
  .action-btn-edit:hover {
    background-color: #447ef2;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(68, 126, 242, 0.2);
  }
  .massar-actions button[type="submit"] {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px !important;
    background-color: rgba(234, 84, 85, 0.08) !important;
    color: #ea5455 !important;
    transition: all 0.2s ease;
    border: none;
    padding: 0;
  }
  .massar-actions button[type="submit"]:hover {
    background-color: #ea5455 !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(234, 84, 85, 0.2);
  }
</style>
@endpush
