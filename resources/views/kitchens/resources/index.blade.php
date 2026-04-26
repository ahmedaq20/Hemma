@extends('layouts.app')

@php($pageTitle = 'مواد المطبخ')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">مواد المخزون</h5>
      <small class="text-muted">تعريف المواد الأساسية المستخدمة في الطلبات والمخزون.</small>
    </div>
    @can('manage-kitchen-resources')
      <a href="{{ route('kitchens.resources.create') }}" class="btn btn-primary">إضافة مادة</a>
    @endcan
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مادة" data-head-label="قائمة المواد">
      <thead>
        <tr>
          <th>#</th>
          <th>المادة</th>
          <th>النوع</th>
          <th>الوحدة</th>
          <th>مرتبطة بمطابخ</th>
          <th>ظهرت في طلبات</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($resources as $resource)
          <tr>
            <td>{{ $resource->id }}</td>
            <td>{{ $resource->name }}</td>
            <td>{{ $resourceTypeLabels[$resource->type] ?? $resource->type }}</td>
            <td>{{ $resource->unit }}</td>
            <td>{{ $resource->kitchens_count }}</td>
            <td>{{ $resource->order_items_count }}</td>
            <td>
              @can('manage-kitchen-resources')
                <div class="massar-actions">
                  <a href="{{ route('kitchens.resources.edit', $resource) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                    <i class="ti ti-edit"></i>
                  </a>
                  <x-delete-form :action="route('kitchens.resources.destroy', $resource)" />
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

