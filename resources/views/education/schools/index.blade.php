@extends('layouts.app')

@php($pageTitle = __('education.schools'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('education.schools') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'إدارة المدارس وإعدادات الطاقة الاستيعابية للصفوف.' : 'Manage schools, managers, and room capacity settings.' }}</p>
  </div>
  @can('manage-schools')
    <a href="{{ route('education.schools.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ app()->getLocale() === 'ar' ? 'إضافة مدرسة' : 'Add School' }}
    </a>
  @endcan
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ __('common.search') }}...">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الشعار' : 'Logo' }}</span></th>
          <th><span class="th-content">{{ __('common.name') }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المدير' : 'Manager' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'سعة الصف' : 'Capacity' }}</span></th>
          <th><span class="th-content">{{ __('education.classrooms') }}</span></th>
          <th><span class="th-content">{{ __('education.students') }}</span></th>
          <th><span class="th-content">{{ __('education.employees') }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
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
                {{ $school->status === 'active' ? __('common.active') : __('common.inactive') }}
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
                  <a href="{{ route('education.schools.edit', $school) }}" class="action-btn-edit" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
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
    background-color: rgba(68, 126, 242, 0.1);
    color: #447ef2;
    transition: all 0.2s ease;
  }
  .action-btn-edit:hover {
    background-color: #447ef2;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(68, 126, 242, 0.3);
  }
</style>
@endpush
