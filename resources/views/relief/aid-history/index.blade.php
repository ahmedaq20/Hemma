@extends('layouts.app')

@php($pageTitle = __('sidebar.aid_history'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.aid_history') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'كل عمليات التسليم المسجلة على المشاريع والمستفيدين.' : 'All recorded aid delivery operations across projects and beneficiaries.' }}
    </p>
  </div>
  <a href="{{ route('relief.aid-history.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
    <i class="ti ti-plus fs-5"></i>{{ __('relief.add_aid') }}
  </a>
</div>

<div class="premium-table-container mb-0">
  <div class="table-responsive">
    <table class="table massar-premium-table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في سجل المساعدات' : 'Search aid history' }}">
      <thead>
        <tr>
          <th><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('relief.people') }}</span></th>
          <th><span class="th-content">{{ __('relief.projects') }}</span></th>
          <th><span class="th-content">{{ __('relief.project_type') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Quantity' }}</span></th>
          <th><span class="th-content">{{ __('relief.delivery_date') }}</span></th>
          <th class="no-sort"><span class="th-content">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($records as $record)
          <tr>
            <td>{{ $record->id }}</td>
            <td>{{ $record->person?->first_name }} {{ $record->person?->last_name }}</td>
            <td>{{ $record->project?->name }}</td>
            <td>{{ $record->aid_type }}</td>
            <td>{{ $record->quantity }}</td>
            <td>{{ $record->delivered_at?->format('Y-m-d H:i') }}</td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('relief.aid-history.edit', $record) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.aid-history.destroy', $record)" />
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'لا توجد بيانات.' : 'No records found.' }}</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
