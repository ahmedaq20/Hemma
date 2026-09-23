@extends('layouts.app')

@php($pageTitle = __('kitchens.kitchens'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('kitchens.kitchens') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'إدارة المطابخ والموظف المسؤول عنها.' : 'Manage kitchens and assigned chefs/supervisors.' }}</p>
  </div>
  @can('manage-kitchens')
    <a href="{{ route('kitchens.kitchens.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ app()->getLocale() === 'ar' ? 'إضافة مطبخ' : 'Add Kitchen' }}
    </a>
  @endcan
</div>

<div class="premium-table-container mb-0">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ __('common.search') }}...">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('common.name') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المسؤول' : 'Chef / Manager' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'عدد المواد' : 'Resources' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'عدد الطلبات' : 'Orders' }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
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
            <td class="text-center">
              @can('manage-kitchens')
                <div class="d-flex justify-content-center align-items-center gap-2">
                  <a href="{{ route('kitchens.kitchens.edit', $kitchen) }}" class="btn btn-sm btn-icon rounded-circle action-btn-edit" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                    <i class="ti ti-edit fs-5"></i>
                  </a>
                  <div class="action-btn-delete">
                    <x-delete-form :action="route('kitchens.kitchens.destroy', $kitchen)" />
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

@push('styles')
<style>
  .action-btn-edit {
    background-color: rgba(68, 126, 242, 0.1) !important;
    color: #447ef2 !important;
    transition: all 0.2s ease;
  }
  .action-btn-edit:hover {
    background-color: #447ef2 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(68, 126, 242, 0.3) !important;
  }
  .action-btn-delete button {
    background-color: rgba(234, 84, 85, 0.1) !important;
    color: #ea5455 !important;
    border-radius: 50% !important;
    transition: all 0.2s ease;
  }
  .action-btn-delete button:hover {
    background-color: #ea5455 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 84, 85, 0.3) !important;
  }
</style>
@endpush
