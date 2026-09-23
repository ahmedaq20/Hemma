@extends('layouts.app')

@php($pageTitle = __('sidebar.cycles'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.cycles') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة الدورات الإغاثية المرتبطة بالمشاريع والمستفيدين وتوزيع الحصص.' : 'Manage relief cycles linked to projects, beneficiaries and distribution quotas.' }}
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('relief.cycles.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
      <i class="ti ti-plus fs-5"></i>{{ __('relief.add_cycle') }}
    </a>
  </div>
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن دورة' : 'Search cycles' }}">
      <thead>
        <tr>
          <th class="text-start"><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('relief.cycle_name') }}</span></th>
          <th><span class="th-content">{{ __('relief.people') }}</span></th>
          <th><span class="th-content">{{ __('relief.projects') }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($cycles as $cycle)
          <tr>
            <td>{{ $cycle->id }}</td>
            <td>{{ $cycle->name }}</td>
            <td>{{ $cycle->people_count }}</td>
            <td>{{ $cycle->projects_count }}</td>
            <td>
              <div class="massar-actions d-flex align-items-center justify-content-center">
                <a href="{{ route('relief.cycles.edit', $cycle) }}" 
                   class="btn btn-sm btn-icon rounded-2 me-1" 
                   style="color: #447ef2; background-color: rgba(68, 126, 242, 0.1);" 
                   data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.cycles.destroy', $cycle)" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-6">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-rotate-clockwise-2 ti-2xl"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'لا توجد دورات إغاثية مسجلة.' : 'No relief cycles found.' }}</span>
                <a href="{{ route('relief.cycles.create') }}" class="btn d-flex align-items-center justify-content-center gap-2 mt-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
                  <i class="ti ti-plus fs-5"></i>{{ __('relief.add_cycle') }}
                </a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('styles')
  <style>
    .premium-table-container table tbody td:first-child {
        text-align: start !important;
        padding-inline-start: 1.2rem !important;
    }
    .massar-actions form button {
        border-radius: 6px !important;
        background-color: rgba(234, 84, 85, 0.1) !important;
        color: #ea5455 !important;
        transition: all 0.2s ease;
    }
    .massar-actions form button i {
        color: #ea5455 !important;
    }
    .massar-actions form button:hover {
        background-color: #ea5455 !important;
        color: #ffffff !important;
    }
    .massar-actions form button:hover i {
        color: #ffffff !important;
    }
  </style>
@endpush
