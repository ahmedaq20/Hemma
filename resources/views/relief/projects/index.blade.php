@extends('layouts.app')

@php($pageTitle = __('sidebar.projects'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.projects') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة وتتبع المشاريع وتوزيع الحصص، مع إمكانية التنسيب الجماعي والتسليم للمستفيدين.' : 'Manage and track relief projects, area quotas, bulk assignments and deliveries.' }}
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('relief.projects.assignments.index') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(68, 126, 242, 0.1); color: #447ef2; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
      <i class="ti ti-users-group fs-5"></i>{{ __('relief.bulk_assignment') }}
    </a>
    <a href="{{ route('relief.projects.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
      <i class="ti ti-plus fs-5"></i>{{ __('relief.add_project') }}
    </a>
  </div>
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن مشروع' : 'Search projects' }}">
      <thead>
        <tr>
          <th class="text-start"><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('relief.project_name') }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th><span class="th-content">{{ __('relief.cycles') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الحد' : 'Target' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المنسبون' : 'Assigned' }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'المسلم' : 'Delivered' }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($projects as $project)
          <tr>
            <td>{{ $project->id }}</td>
            <td>
              <div class="fw-medium">{{ $project->name }}</div>
              @if ($project->closed_reason)
                <small class="text-muted d-block mt-1">
                  {{ $project->closed_reason === 'manual' ? (app()->getLocale() === 'ar' ? 'أغلق يدويًا' : 'Closed manually') : (app()->getLocale() === 'ar' ? 'أغلق تلقائيًا بعد اكتمال التسليم' : 'Closed automatically upon completion') }}
                </small>
              @endif
            </td>
            <td>
              <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}" style="border-radius: 6px !important; padding: 0.4em 0.8em;">
                {{ $project->status === 'closed' ? (app()->getLocale() === 'ar' ? 'مغلق' : 'Closed') : (app()->getLocale() === 'ar' ? 'مفتوح' : 'Open') }}
              </span>
            </td>
            <td>{{ $project->cycle?->name ?? '-' }}</td>
            <td>{{ $project->beneficiaries_number }}</td>
            <td>{{ $project->people_count }}</td>
            <td>{{ $project->aid_histories_count }}</td>
            <td>
              <div class="massar-actions d-flex align-items-center justify-content-center">
                @if ($project->status !== 'closed')
                  <a href="{{ route('relief.projects.assignments.index', ['project_id' => $project->id, 'assignment_method' => 'location']) }}" 
                     class="btn btn-sm btn-icon rounded-2 me-1" 
                     style="color: #28c76f; background-color: rgba(40, 199, 111, 0.1);" 
                     data-bs-toggle="tooltip" title="{{ __('relief.bulk_assignment') }}">
                    <i class="ti ti-users-plus"></i>
                  </a>
                @endif
                <a href="{{ route('relief.projects.edit', $project) }}" 
                   class="btn btn-sm btn-icon rounded-2 me-1" 
                   style="color: #447ef2; background-color: rgba(68, 126, 242, 0.1);" 
                   data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit"></i>
                </a>
                @can('close-project')
                  @if ($project->status !== 'closed')
                    <form action="{{ route('relief.projects.close', $project) }}" method="POST" class="d-inline">
                      @csrf
                      <button class="btn btn-sm btn-icon rounded-2 me-1" 
                              style="color: #ff9f43; background-color: rgba(255, 159, 67, 0.1); border: none;" 
                              type="submit" 
                              data-confirm="{{ app()->getLocale() === 'ar' ? 'سيتم إغلاق المشروع ومنع أي تنسيب أو تسليم جديد. هل تريد المتابعة؟' : 'Project will be closed and new assignments/deliveries will be blocked. Continue?' }}" 
                              data-confirm-title="{{ app()->getLocale() === 'ar' ? 'إغلاق المشروع' : 'Close Project' }}" 
                              data-confirm-type="warning" 
                              data-confirm-btn="{{ app()->getLocale() === 'ar' ? 'نعم، أغلق' : 'Yes, Close' }}" 
                              data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'إغلاق المشروع' : 'Close Project' }}">
                        <i class="ti ti-lock"></i>
                      </button>
                    </form>
                  @endif
                @endcan
                <x-delete-form :action="route('relief.projects.destroy', $project)" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-6">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-folders ti-2xl"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'لا توجد مشاريع إغاثية مسجلة.' : 'No relief projects registered.' }}</span>
                <a href="{{ route('relief.projects.create') }}" class="btn d-flex align-items-center justify-content-center gap-2 mt-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
                  <i class="ti ti-plus fs-5"></i>{{ __('relief.add_project') }}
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
