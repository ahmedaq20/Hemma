@extends('layouts.app')

@php($pageTitle = 'الطلاب')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الطلاب</h5>
      <small class="text-muted">سجلات الطلاب وربطهم بالمدارس والصفوف.</small>
    </div>
    @can('manage-students')
      <div class="d-flex gap-2">
        <a href="{{ route('education.students.bulk.create') }}" class="btn btn-outline-primary">إضافة جماعية</a>
        <a href="{{ route('education.students.create') }}" class="btn btn-primary">إضافة طالب</a>
      </div>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن طالب أو رقم هوية" data-head-label="قائمة الطلاب">
      <thead>
        <tr>
          <th>#</th>
          <th>رقم الهوية</th>
          <th>الاسم العربي</th>
          <th>الاسم الإنجليزي</th>
          <th>الجنس</th>
          <th>المرحلة</th>
          <th>الفرع</th>
          <th>المدرسة</th>
          <th>الصف</th>
          <th>الشعبة</th>
          <th>رقم التواصل</th>
          <th>العنوان</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($students as $student)
          <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->id_number }}</td>
            <td>{{ $student->name_ar ?: $student->name }}</td>
            <td>{{ $student->name_en ?: '-' }}</td>
            <td>{{ $student->gender ?: '-' }}</td>
            <td>{{ $student->grade_level ? (config('massar.grade_level_labels.'.$student->grade_level, $student->grade_level)) : '-' }}</td>
            <td>{{ $student->academic_track ? (config('massar.education_track_labels.'.$student->academic_track, $student->academic_track)) : '-' }}</td>
            <td>{{ $student->school?->name ?? '-' }}</td>
            <td>{{ $student->room?->name ?? '-' }}</td>
            <td>{{ $student->section?->name ?? '-' }}</td>
            <td>{{ $student->phone ?: '-' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($student->address ?: '-', 45) }}</td>
            <td>
              @can('manage-students')
                <div class="massar-actions">
                  <a href="{{ route('education.students.edit', $student) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('education.students.destroy', $student)" />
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
