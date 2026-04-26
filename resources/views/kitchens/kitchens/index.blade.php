@extends('layouts.app')

@php($pageTitle = 'المطابخ')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">المطابخ</h5>
      <small class="text-muted">إدارة المطابخ والموظف المسؤول عنها.</small>
    </div>
    @can('manage-kitchens')
      <a href="{{ route('kitchens.kitchens.create') }}" class="btn btn-primary">إضافة مطبخ</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مطبخ" data-head-label="قائمة المطابخ">
      <thead>
        <tr>
          <th>#</th>
          <th>اسم المطبخ</th>
          <th>المسؤول</th>
          <th>عدد المواد</th>
          <th>عدد الطلبات</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($kitchens as $kitchen)
          <tr>
            <td>{{ $kitchen->id }}</td>
            <td>{{ $kitchen->name }}</td>
            <td>{{ $kitchen->chef?->name ?? '-' }}</td>
            <td>{{ $kitchen->resources_count }}</td>
            <td>{{ $kitchen->orders_count }}</td>
            <td>
              @can('manage-kitchens')
                <div class="massar-actions">
                  <a href="{{ route('kitchens.kitchens.edit', $kitchen) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('kitchens.kitchens.destroy', $kitchen)" />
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

