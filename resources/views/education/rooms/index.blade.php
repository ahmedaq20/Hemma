@extends('layouts.app')

@php($pageTitle = 'الصفوف')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">الصفوف</h5>
      <small class="text-muted">إدارة الصفوف داخل المدارس مع حالة الفتح والإغلاق.</small>
    </div>
    @can('manage-rooms')
      <a href="{{ route('education.rooms.create') }}" class="btn btn-primary">إضافة صف</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن صف" data-head-label="قائمة الصفوف">
      <thead>
        <tr>
          <th>#</th>
          <th>الصف</th>
          <th>المدرسة</th>
          <th>النوع</th>
          <th>الفرع</th>
          <th>الحالة</th>
          <th>عدد الطلاب</th>
          <th>ملاحظات</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($rooms as $room)
          <tr>
            <td>{{ $room->id }}</td>
            <td>{{ $room->name }}</td>
            <td>{{ $room->school?->name ?? '-' }}</td>
            <td>{{ $roomTypeLabels[$room->type] ?? $room->type }}</td>
            <td>{{ $room->track ? ($trackLabels[$room->track] ?? $room->track) : '-' }}</td>
            <td>
              <span class="badge {{ $room->status === 'open' ? 'bg-label-success' : 'bg-label-secondary' }}">
                {{ $roomStatusLabels[$room->status] ?? $room->status }}
              </span>
            </td>
            <td>{{ $room->students_count }}</td>
            <td>{{ \Illuminate\Support\Str::limit($room->notes ?? '-', 50) }}</td>
            <td>
              @can('manage-rooms')
                <div class="massar-actions">
                  @can('manage-students')
                    <a href="{{ route('education.students.bulk.create', ['school_id' => $room->school_id, 'room_id' => $room->id, 'lock_room' => 1]) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="إضافة طلاب جماعية لهذا الصف">
                      <i class="ti ti-users-plus"></i>
                    </a>
                  @endcan
                  <a href="{{ route('education.rooms.edit', $room) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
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
