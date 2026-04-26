@extends('layouts.app')

@php($pageTitle = 'المشاريع')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">المشاريع</h5>
      <small class="text-muted">إدارة المشاريع مع انتقال مباشر للتنسيب الجماعي من الجدول.</small>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('relief.projects.assignments.index') }}" class="btn btn-label-secondary">التنسيب الجماعي</a>
      <a href="{{ route('relief.projects.create') }}" class="btn btn-primary">إضافة مشروع</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مشروع" data-head-label="قائمة المشاريع">
      <thead><tr><th>#</th><th>الاسم</th><th>الحالة</th><th>الدورة</th><th>الحد</th><th>المنسبون</th><th>المسلم</th><th class="no-sort">الإجراءات</th></tr></thead>
      <tbody>
        @forelse ($projects as $project)
          <tr>
            <td>{{ $project->id }}</td>
            <td>
              <div class="fw-medium">{{ $project->name }}</div>
              @if ($project->closed_reason)
                <small class="text-muted d-block mt-1">
                  {{ $project->closed_reason === 'manual' ? 'أغلق يدويًا' : 'أغلق تلقائيًا بعد اكتمال التسليم' }}
                </small>
              @endif
            </td>
            <td>
              <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}">
                {{ $projectStatusLabels[$project->status] ?? $project->status }}
              </span>
            </td>
            <td>{{ $project->cycle?->name }}</td>
            <td>{{ $project->beneficiaries_number }}</td>
            <td>{{ $project->people_count }}</td>
            <td>{{ $project->aid_histories_count }}</td>
            <td>
              <div class="massar-actions">
                @if ($project->status !== 'closed')
                  <a href="{{ route('relief.projects.assignments.index', ['project_id' => $project->id, 'assignment_method' => 'location']) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تنسيب">
                    <i class="ti ti-users-plus"></i>
                  </a>
                @endif
                <a href="{{ route('relief.projects.edit', $project) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                @can('close-project')
                  @if ($project->status !== 'closed')
                    <form action="{{ route('relief.projects.close', $project) }}" method="POST" class="d-inline">
                      @csrf
                      <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill btn-text-danger" type="submit" onclick="return confirm('سيتم إغلاق المشروع ومنع أي تنسيب أو تسليم جديد. هل تريد المتابعة؟')" data-bs-toggle="tooltip" title="إغلاق المشروع">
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
          <tr><td colspan="8" class="text-center py-4">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
