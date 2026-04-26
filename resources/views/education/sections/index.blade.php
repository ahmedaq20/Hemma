@extends('layouts.app')

@php($pageTitle = 'الشُعب')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الشُعب</h5>
      <small class="text-muted">تنظيم الطلاب داخل شعب فرعية لكل صف.</small>
    </div>
    @can('manage-rooms')
      <a href="{{ route('education.sections.create') }}" class="btn btn-primary">إضافة شعبة</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن شعبة" data-head-label="قائمة الشُعب">
      <thead>
        <tr>
          <th>#</th>
          <th>الشعبة</th>
          <th>المدرسة</th>
          <th>الصف</th>
          <th>السعة</th>
          <th>عدد الطلاب</th>
          <th>الحالة</th>
          <th>ملاحظات</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($sections as $section)
          <tr>
            <td>{{ $section->id }}</td>
            <td>{{ $section->name }}</td>
            <td>{{ $section->room?->school?->name ?? '-' }}</td>
            <td>{{ $section->room?->name ?? '-' }}</td>
            <td>{{ $section->capacity ?? '-' }}</td>
            <td>{{ $section->students_count }}</td>
            <td>
              <span class="badge {{ $section->status === 'active' ? 'bg-label-success' : 'bg-label-secondary' }}">
                {{ $sectionStatusLabels[$section->status] ?? $section->status }}
              </span>
            </td>
            <td>{{ \Illuminate\Support\Str::limit($section->notes ?? '-', 40) }}</td>
            <td>
              @can('manage-rooms')
                <div class="massar-actions">
                  <a href="{{ route('education.sections.edit', $section) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('education.sections.destroy', $section)" />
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

