@extends('layouts.app')

@php($pageTitle = __('relief.assignment_check'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('relief.assignment_check') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'استعلام فوري برقم الهوية لمعرفة حالة المستفيد، مشاريعه المنسب إليها، وتسجيل التسليم المباشر.' : 'Instant national ID lookup to check beneficiary assignment status, projects and direct delivery registration.' }}
    </p>
  </div>
</div>

<div class="row g-6">
  <div class="col-12">
    <div class="card massar-table-card" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-body p-4">
        <form method="GET" action="{{ route('relief.assignment-check') }}" class="row g-3 align-items-end" id="search-assignment-form">
          <div class="col-md-5">
            <label class="form-label fw-bold text-dark mb-2">{{ __('relief.id_number') }}</label>
            <div class="input-group input-group-merge search-input-group" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; overflow: hidden; transition: all 0.2s ease;">
              <span class="input-group-text border-0 bg-transparent text-primary"><i class="ti ti-id"></i></span>
              <input type="text" name="id_number" class="form-control border-0 bg-transparent px-2" inputmode="numeric" maxlength="9" value="{{ $assignmentLookupIdNumber }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل رقم الهوية للبحث...' : 'Enter ID number...' }}" style="box-shadow: none;">
            </div>
          </div>
          <div class="col-md-7 d-flex flex-wrap gap-2">
            <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-search fs-5"></i>{{ __('common.search') }}
            </button>
            <a href="{{ route('relief.assignment-check') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(141, 155, 170, 0.1); color: #8d9baa; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-refresh fs-5"></i>{{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset' }}
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @if ($assignmentLookupMessage)
    <div class="col-12">
      <div class="alert alert-warning mb-0">{{ $assignmentLookupMessage }}</div>
    </div>
  @elseif ($assignmentLookup)
    <div class="col-12">
      <div class="card massar-table-card" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
        <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-label-primary rounded-circle d-flex justify-content-center align-items-center" style="width: 56px; height: 56px;">
              <i class="ti ti-user fs-2 text-primary"></i>
            </div>
            <div>
              <h4 class="fw-bolder text-dark mb-1">{{ $assignmentLookup->full_name }}</h4>
              <div class="text-secondary d-flex align-items-center gap-1" style="font-size: 0.95rem;">
                <i class="ti ti-id"></i> <span>{{ $assignmentLookup->id_number }}</span>
              </div>
            </div>
          </div>
          <div>
            @if ($assignmentLookup->projects_count > 0)
              <span class="badge bg-label-success fs-6 rounded-pill px-3 py-2">
                <i class="ti ti-check me-1"></i> {{ app()->getLocale() === 'ar' ? 'منسب إلى ' . $assignmentLookup->projects_count . ' مشروع/مشاريع' : 'Assigned to ' . $assignmentLookup->projects_count . ' project(s)' }}
              </span>
            @else
              <span class="badge bg-label-secondary fs-6 rounded-pill px-3 py-2">
                <i class="ti ti-x me-1"></i> {{ app()->getLocale() === 'ar' ? 'غير منسب لأي مشروع' : 'Not assigned to any project' }}
              </span>
            @endif
          </div>
        </div>
        <div class="card-body p-4">
          <div class="row g-4 mb-4">
            <div class="col-md-3">
              <div class="rounded-3 p-3 h-100 d-flex align-items-center gap-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;">
                  <i class="ti ti-user-edit text-primary fs-5"></i>
                </div>
                <div>
                  <div class="text-muted small mb-0">{{ __('relief.full_name') }}</div>
                  <div class="fw-bold text-dark">{{ $assignmentLookup->full_name }}</div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="rounded-3 p-3 h-100 d-flex align-items-center gap-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;">
                  <i class="ti ti-map-pin text-warning fs-5"></i>
                </div>
                <div>
                  <div class="text-muted small mb-0">{{ __('relief.areas') }}</div>
                  <div class="fw-bold text-dark">{{ $assignmentLookup->area?->name ?? '-' }}</div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="rounded-3 p-3 h-100 d-flex align-items-center gap-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;">
                  <i class="ti ti-building-community text-info fs-5"></i>
                </div>
                <div>
                  <div class="text-muted small mb-0">{{ __('relief.zones') }}</div>
                  <div class="fw-bold text-dark">{{ $assignmentLookup->zone?->name ?? '-' }}</div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="rounded-3 p-3 h-100 d-flex align-items-center gap-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;">
                  <i class="ti ti-shield-check text-success fs-5"></i>
                </div>
                <div>
                  <div class="text-muted small mb-0">{{ __('common.status') }}</div>
                  <div class="fw-bold text-dark">
                    @php($stVal = $assignmentLookup->status?->value ?? $assignmentLookup->status)
                    {{ __('relief.statuses.' . $stVal, [], null) !== 'relief.statuses.' . $stVal ? __('relief.statuses.' . $stVal) : ($personStatusLabels[$stVal] ?? $stVal) }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          @if ($assignmentLookup->projects_count > 0)
            <div class="table-responsive">
              <table class="table massar-premium-table table-hover border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في مشاريع المستفيد' : 'Search projects' }}" data-head-label="{{ app()->getLocale() === 'ar' ? 'المشاريع المنسب عليها' : 'Assigned Projects' }}">
                <thead>
                  <tr>
                    <th><span class="th-content">{{ __('relief.projects') }}</span></th>
                    <th><span class="th-content">{{ __('relief.cycles') }}</span></th>
                    <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'تاريخ التنسيب' : 'Assignment Date' }}</span></th>
                    <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'حالة التسليم' : 'Delivery Status' }}</span></th>
                    <th><span class="th-content">{{ __('relief.delivery_date') }}</span></th>
                    <th class="no-sort"><span class="th-content">{{ __('common.actions') }}</span></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($assignmentLookup->projects as $project)
                    @php($delivery = $assignmentLookup->deliveries->get($project->id))
                    <tr>
                      <td>
                        <div class="fw-bold">{{ $project->name }}</div>
                        <small class="text-muted d-block mt-1">{{ $project->status === 'closed' ? (app()->getLocale() === 'ar' ? 'مغلق' : 'Closed') : (app()->getLocale() === 'ar' ? 'مفتوح' : 'Open') }}</small>
                      </td>
                      <td>{{ $project->cycle?->name ?? '-' }}</td>
                      <td>{{ optional($project->pivot?->created_at)->format('Y-m-d H:i') ?? '-' }}</td>
                      <td>
                        @if ($delivery)
                          <span class="badge bg-label-success px-3" style="border-radius: 6px;"><i class="ti ti-check me-1"></i> {{ app()->getLocale() === 'ar' ? 'تم التسليم' : 'Delivered' }}</span>
                        @else
                          <span class="badge bg-label-warning px-3" style="border-radius: 6px;"><i class="ti ti-clock me-1"></i> {{ app()->getLocale() === 'ar' ? 'لم يتم التسليم' : 'Not Delivered' }}</span>
                        @endif
                      </td>
                      <td>{{ optional($delivery?->delivered_at)->format('Y-m-d H:i') ?? '-' }}</td>
                      <td>
                        @can('deliver-project-aid')
                          @if ($project->status === 'closed')
                            <button type="button" class="btn btn-sm btn-label-secondary px-3" style="border-radius: 6px;" disabled><i class="ti ti-lock me-1"></i> {{ app()->getLocale() === 'ar' ? 'المشروع مغلق' : 'Project Closed' }}</button>
                          @elseif ($delivery)
                            <button type="button" class="btn btn-sm btn-label-success px-3" style="border-radius: 6px;" disabled><i class="ti ti-circle-check me-1"></i> {{ app()->getLocale() === 'ar' ? 'تم التسليم' : 'Delivered' }}</button>
                          @else
                            <form action="{{ route('relief.assignment-check.deliver') }}" method="POST" class="d-inline">
                              @csrf
                              <input type="hidden" name="person_id" value="{{ $assignmentLookup->id }}">
                              <input type="hidden" name="project_id" value="{{ $project->id }}">
                              <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius: 6px; box-shadow: 0 2px 6px rgba(68, 126, 242, 0.3);">
                                {{ app()->getLocale() === 'ar' ? 'تسجيل التسليم' : 'Record Delivery' }} <i class="ti ti-check ms-1"></i>
                              </button>
                            </form>
                          @endif
                        @else
                          <span class="text-muted small">{{ app()->getLocale() === 'ar' ? 'لا تملك صلاحية التسليم' : 'Unauthorized' }}</span>
                        @endcan
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="alert alert-info mb-0">{{ app()->getLocale() === 'ar' ? 'المستفيد موجود في النظام لكنه غير منسب لأي مشروع حتى الآن.' : 'Beneficiary found in system but not assigned to any project yet.' }}</div>
          @endif
        </div>
      </div>
    </div>
  @endif
</div>
@endsection

@push('styles')
<style>
  .search-input-group:focus-within {
      border-color: #447ef2 !important;
      background-color: #ffffff !important;
      box-shadow: 0 0 0 0.25rem rgba(68, 126, 242, 0.1) !important;
  }
</style>
@endpush
