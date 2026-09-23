@extends('layouts.app')

@php($pageTitle = __('sidebar.students'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.students') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'سجلات الطلاب وربطهم بالمدارس والصفوف.' : 'Student registry linked to schools, classrooms, and sections.' }}
    </p>
  </div>
  @can('manage-students')
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('education.students.bulk.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: transparent; color: #447ef2; border: 1px solid rgba(68, 126, 242, 0.5); border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='rgba(68,126,242,0.05)'" onmouseout="this.style.backgroundColor='transparent'">
        <i class="ti ti-users-plus fs-5"></i>{{ __('education.bulk_add_students') }}
      </a>
      <a href="{{ route('education.students.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
        <i class="ti ti-plus fs-5"></i>{{ __('education.add_student') }}
      </a>
    </div>
  @endcan
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن طالب أو رقم هوية' : 'Search students or ID' }}">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('education.id_number') }}</span></th>
          <th><span class="th-content">{{ __('education.name_ar') }}</span></th>
          <th><span class="th-content">{{ __('education.name_en') }}</span></th>
          <th><span class="th-content">{{ __('education.gender') }}</span></th>
          <th><span class="th-content">{{ __('education.grade_level') }}</span></th>
          <th><span class="th-content">{{ __('education.track') }}</span></th>
          <th><span class="th-content">{{ __('education.schools') }}</span></th>
          <th><span class="th-content">{{ __('education.classrooms') }}</span></th>
          <th><span class="th-content">{{ __('education.sections') }}</span></th>
          <th><span class="th-content">{{ __('education.phone') }}</span></th>
          <th><span class="th-content">{{ __('common.address') }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($students as $student)
          <tr>
            <td>{{ $student->id }}</td>
            <td><span class="fw-semibold text-primary" style="letter-spacing: 0.5px;">{{ $student->id_number }}</span></td>
            <td><span class="fw-bold text-dark">{{ $student->name_ar ?: $student->name }}</span></td>
            <td><span class="text-secondary" style="font-family: 'Inter', sans-serif;">{{ $student->name_en ?: '-' }}</span></td>
            <td><span class="text-muted">{{ $student->gender ?: '-' }}</span></td>
            <td>
              <span class="badge bg-label-info px-2" style="border-radius: 6px;">
                {{ $student->grade_level ? (__('education.grade_levels.' . $student->grade_level, [], null) !== 'education.grade_levels.' . $student->grade_level ? __('education.grade_levels.' . $student->grade_level) : (config('massar.grade_level_labels.'.$student->grade_level, $student->grade_level))) : '-' }}
              </span>
            </td>
            <td>
              <span class="text-secondary">
                {{ $student->academic_track ? (__('education.tracks.' . $student->academic_track, [], null) !== 'education.tracks.' . $student->academic_track ? __('education.tracks.' . $student->academic_track) : (config('massar.education_track_labels.'.$student->academic_track, $student->academic_track))) : '-' }}
              </span>
            </td>
            <td><span class="fw-semibold">{{ $student->school?->name ?? '-' }}</span></td>
            <td><span class="text-muted">{{ $student->room?->name ?? '-' }}</span></td>
            <td><span class="text-muted">{{ $student->section?->name ?? '-' }}</span></td>
            <td><span dir="ltr" class="text-dark d-inline-block">{{ $student->phone ?: '-' }}</span></td>
            <td><span class="text-muted" style="font-size: 0.85rem;">{{ \Illuminate\Support\Str::limit($student->address ?: '-', 45) }}</span></td>
            <td>
              @can('manage-students')
                <div class="massar-actions d-flex align-items-center justify-content-center gap-1">
                  <a href="{{ route('education.students.edit', $student) }}" class="action-btn-edit" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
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
