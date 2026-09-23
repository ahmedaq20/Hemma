@extends('layouts.app')

@php($pageTitle = __('sidebar.classrooms'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.classrooms') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة الصفوف داخل المدارس مع حالة الفتح والإغلاق.' : 'Manage educational classrooms, grades and operational capacity.' }}
    </p>
  </div>
  @can('manage-rooms')
    <a href="{{ route('education.rooms.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ __('education.add_classroom') }}
    </a>
  @endcan
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن صف' : 'Search classrooms' }}">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('education.classroom_name') }}</span></th>
          <th><span class="th-content">{{ __('education.schools') }}</span></th>
          <th><span class="th-content">{{ __('education.room_type') }}</span></th>
          <th><span class="th-content">{{ __('education.track') }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th><span class="th-content">{{ __('education.students') }}</span></th>
          <th><span class="th-content">{{ __('common.notes') }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($rooms as $room)
          <tr>
            <td>{{ $room->id }}</td>
            <td><span class="fw-semibold text-dark">{{ $room->name }}</span></td>
            <td><span class="fw-semibold text-primary">{{ $room->school?->name ?? '-' }}</span></td>
            <td>
              <span class="text-secondary">
                {{ __('education.room_types.' . $room->type, [], null) !== 'education.room_types.' . $room->type ? __('education.room_types.' . $room->type) : ($roomTypeLabels[$room->type] ?? $room->type) }}
              </span>
            </td>
            <td>
              {{ $room->track ? (__('education.tracks.' . $room->track, [], null) !== 'education.tracks.' . $room->track ? __('education.tracks.' . $room->track) : ($trackLabels[$room->track] ?? $room->track)) : '-' }}
            </td>
            <td>
              <span class="badge {{ $room->status === 'open' ? 'bg-label-success' : 'bg-label-secondary' }} px-3" style="border-radius: 6px;">
                {{ __('education.room_statuses.' . $room->status, [], null) !== 'education.room_statuses.' . $room->status ? __('education.room_statuses.' . $room->status) : ($roomStatusLabels[$room->status] ?? $room->status) }}
              </span>
            </td>
            <td><span class="badge bg-label-info px-2" style="border-radius: 6px;">{{ $room->students_count }}</span></td>
            <td><span class="text-muted">{{ \Illuminate\Support\Str::limit($room->notes ?? '-', 50) }}</span></td>
            <td>
              @can('manage-rooms')
                <div class="massar-actions d-flex align-items-center justify-content-center gap-1">
                  @can('manage-students')
                    <a href="{{ route('education.students.bulk.create', ['school_id' => $room->school_id, 'room_id' => $room->id, 'lock_room' => 1]) }}" class="action-btn-users" data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'إضافة طلاب جماعية لهذا الصف' : 'Bulk Student Registration' }}">
                      <i class="ti ti-users-plus"></i>
                    </a>
                  @endcan
                  <a href="{{ route('education.rooms.edit', $room) }}" class="action-btn-edit" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('education.rooms.destroy', $room)" />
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
  .action-btn-users {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background-color: rgba(40, 199, 111, 0.08);
    color: #28c76f;
    transition: all 0.2s ease;
  }
  .action-btn-users:hover {
    background-color: #28c76f;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(40, 199, 111, 0.2);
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
