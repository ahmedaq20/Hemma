@extends('layouts.app')

@php($pageTitle = 'فحص التنسيب')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-1">فحص التنسيب برقم الهوية</h5>
        <p class="mb-0 text-muted">أدخل رقم الهوية لمعرفة هل المستفيد منسب لمشاريع أم لا، مع عرض بيانات المشروع الأساسية وإمكانية تسجيل التسليم للمخولين.</p>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('relief.assignment-check') }}" class="row g-3 align-items-end">
          <div class="col-md-4">
            <label class="form-label">رقم الهوية</label>
            <input type="text" name="id_number" class="form-control" inputmode="numeric" maxlength="9" value="{{ $assignmentLookupIdNumber }}" placeholder="أدخل رقم الهوية">
          </div>
          <div class="col-md-8 d-flex gap-2">
            <button type="submit" class="btn btn-primary">فحص التنسيب</button>
            <a href="{{ route('relief.assignment-check') }}" class="btn btn-label-secondary">إعادة تعيين</a>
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
      <div class="card">
        <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
          <div>
            <h5 class="mb-1">{{ $assignmentLookup->full_name }}</h5>
            <div class="text-muted">{{ $assignmentLookup->id_number }}</div>
          </div>
          @if ($assignmentLookup->projects_count > 0)
            <span class="badge bg-label-success fs-6">منسب إلى {{ $assignmentLookup->projects_count }} مشروع/مشاريع</span>
          @else
            <span class="badge bg-label-secondary fs-6">غير منسب لأي مشروع</span>
          @endif
        </div>
        <div class="card-body">
          <div class="row g-4 mb-4">
            <div class="col-md-3">
              <div class="border rounded p-3 h-100">
                <div class="text-muted small mb-1">الاسم الرباعي</div>
                <div class="fw-medium">{{ $assignmentLookup->full_name }}</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="border rounded p-3 h-100">
                <div class="text-muted small mb-1">المنطقة</div>
                <div class="fw-medium">{{ $assignmentLookup->area?->name ?? 'غير محدد' }}</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="border rounded p-3 h-100">
                <div class="text-muted small mb-1">الحي</div>
                <div class="fw-medium">{{ $assignmentLookup->zone?->name ?? 'غير محدد' }}</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="border rounded p-3 h-100">
                <div class="text-muted small mb-1">حالة الاعتماد</div>
                <div class="fw-medium">{{ $personStatusLabels[$assignmentLookup->status?->value ?? $assignmentLookup->status] ?? ($assignmentLookup->status?->value ?? $assignmentLookup->status) }}</div>
              </div>
            </div>
          </div>

            @if ($assignmentLookup->projects_count > 0)
              <div class="table-responsive">
              <table class="table table-hover border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في مشاريع المستفيد" data-head-label="المشاريع المنسب عليها">
                <thead>
                  <tr>
                    <th>المشروع</th>
                    <th>الدورة</th>
                    <th>تاريخ التنسيب</th>
                    <th>حالة التسليم</th>
                    <th>وقت التسليم</th>
                    <th class="no-sort">الإجراء</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($assignmentLookup->projects as $project)
                    @php($delivery = $assignmentLookup->deliveries->get($project->id))
                    <tr>
                      <td>
                        <div>{{ $project->name }}</div>
                        <small class="text-muted d-block mt-1">{{ $projectStatusLabels[$project->status] ?? $project->status }}</small>
                      </td>
                      <td>{{ $project->cycle?->name ?? 'بدون دورة' }}</td>
                      <td>{{ optional($project->pivot?->created_at)->format('Y-m-d H:i') ?? 'غير متوفر' }}</td>
                      <td>
                        @if ($delivery)
                          <span class="badge bg-label-success">تم التسليم</span>
                        @else
                          <span class="badge bg-label-warning">لم يتم التسليم</span>
                        @endif
                      </td>
                      <td>{{ optional($delivery?->delivered_at)->format('Y-m-d H:i') ?? 'غير مسجل' }}</td>
                      <td>
                        @can('deliver-project-aid')
                          @if ($project->status === 'closed')
                            <button type="button" class="btn btn-sm btn-label-secondary" disabled>المشروع مغلق</button>
                          @elseif ($delivery)
                            <button type="button" class="btn btn-sm btn-label-success" disabled>تم التسليم</button>
                          @else
                            <form action="{{ route('relief.assignment-check.deliver') }}" method="POST" class="d-inline">
                              @csrf
                              <input type="hidden" name="person_id" value="{{ $assignmentLookup->id }}">
                              <input type="hidden" name="project_id" value="{{ $project->id }}">
                              <button type="submit" class="btn btn-sm btn-primary">تسجيل التسليم</button>
                            </form>
                          @endif
                        @else
                          <span class="text-muted small">لا تملك صلاحية التسليم</span>
                        @endcan
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="alert alert-info mb-0">المستفيد موجود في النظام لكنه غير منسب لأي مشروع حتى الآن.</div>
          @endif
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
