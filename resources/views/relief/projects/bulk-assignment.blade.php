@extends('layouts.app')

@php
  $selectedProjectId = old('project_id', request('project_id', $project?->id));
@endphp

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h5 class="mb-1">تنسيب المستفيدين للمشروع</h5>
          <p class="mb-0 text-muted">يدعم التنسيب حسب الموقع، الفلاتر المتقدمة، أو التحديد اليدوي مع معاينة قبل التنفيذ.</p>
        </div>
        <a href="{{ route('relief.projects.index') }}" class="btn btn-label-secondary">العودة للمشاريع</a>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('relief.projects.assignments.index') }}" class="row g-4" id="assignment-preview-form">
          <div class="col-lg-4">
            <label class="form-label">المشروع</label>
            <select name="project_id" class="form-select" required>
              <option value="">اختر المشروع</option>
              @foreach ($projects as $projectOption)
                <option value="{{ $projectOption->id }}" @selected((string) $selectedProjectId === (string) $projectOption->id)>
                  {{ $projectOption->name }}{{ $projectOption->cycle ? ' - '.$projectOption->cycle->name : '' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-lg-8">
            <label class="form-label d-block">طريقة التنسيب</label>
            <div class="btn-group w-100" role="group">
              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-location" value="location" @checked($assignmentMethod === 'location')>
              <label class="btn btn-outline-primary" for="method-location">حسب الموقع</label>

              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-filters" value="filters" @checked($assignmentMethod === 'filters')>
              <label class="btn btn-outline-primary" for="method-filters">حسب الفلاتر</label>

              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-manual" value="manual" @checked($assignmentMethod === 'manual')>
              <label class="btn btn-outline-primary" for="method-manual">اختيار يدوي</label>
            </div>
          </div>

          <div class="col-12 method-panel" data-method-panel="location">
            <div class="row g-4">
              <div class="col-md-6">
                <label class="form-label">المنطقة</label>
                <select class="form-select" name="area_id">
                  <option value="">كل المناطق</option>
                  @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected((string) ($activeFilters['area_id'] ?? '') === (string) $area->id)>{{ $area->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">الحي / المربع</label>
                <select class="form-select" name="zone_id">
                  <option value="">كل الأحياء</option>
                  @foreach ($zones as $zone)
                    <option value="{{ $zone->id }}" @selected((string) ($activeFilters['zone_id'] ?? '') === (string) $zone->id)>{{ $zone->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <div class="col-12 method-panel" data-method-panel="filters">
            <div class="row g-4">
              <div class="col-md-4">
                <label class="form-label">الحالة الاجتماعية</label>
                <select class="form-select" name="marital_status">
                  <option value="">الكل</option>
                  @foreach ($maritalStatuses as $status)
                    <option value="{{ $status }}" @selected(($activeFilters['marital_status'] ?? null) === $status)>{{ $maritalStatusLabels[$status] ?? $status }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">نوع الضرر</label>
                <select class="form-select" name="damage_type">
                  <option value="">الكل</option>
                  @foreach ($damageTypes as $type)
                    <option value="{{ $type }}" @selected(($activeFilters['damage_type'] ?? null) === $type)>{{ $damageTypeLabels[$type] ?? $type }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">الوضع الصحي</label>
                <select class="form-select" name="health_status">
                  <option value="">الكل</option>
                  @foreach ($healthStatuses as $status)
                    <option value="{{ $status }}" @selected(($activeFilters['health_status'] ?? null) === $status)>{{ $healthStatusLabels[$status] ?? $status }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">الجنس</label>
                <select class="form-select" name="gender">
                  <option value="">الكل</option>
                  <option value="ذكر" @selected(($activeFilters['gender'] ?? null) === 'ذكر')>ذكر</option>
                  <option value="أنثى" @selected(($activeFilters['gender'] ?? null) === 'أنثى')>أنثى</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">حالة الاعتماد</label>
                <select class="form-select" name="status">
                  <option value="">الكل</option>
                  @foreach ($personStatusLabels as $status => $label)
                    <option value="{{ $status }}" @selected(($activeFilters['status'] ?? null) === $status)>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">البحث</label>
                <input type="text" class="form-control" name="search" value="{{ $activeFilters['search'] ?? '' }}" placeholder="رقم الهوية أو الاسم">
              </div>
              <div class="col-md-4">
                <label class="form-label">لديهم أطفال أصغر من عمر</label>
                <input type="number" min="1" class="form-control" name="children_under_age" value="{{ $activeFilters['children_under_age'] ?? '' }}" placeholder="مثال: 18">
              </div>
              <div class="col-md-4">
                <label class="form-label">أقل عدد أطفال مطابق</label>
                <input type="number" min="1" class="form-control" name="children_min_count" value="{{ $activeFilters['children_min_count'] ?? '' }}" placeholder="افتراضي: 1">
              </div>
              <div class="col-md-4">
                <label class="form-label">لديهم كبار سن أكبر من</label>
                <input type="number" min="1" class="form-control" name="senior_age" value="{{ $activeFilters['senior_age'] ?? '' }}" placeholder="مثال: 60">
              </div>
            </div>
          </div>

          <div class="col-12 method-panel" data-method-panel="manual">
            <div class="row g-4">
              <div class="col-md-4">
                <label class="form-label">البحث</label>
                <input type="text" class="form-control" name="search" value="{{ $activeFilters['search'] ?? '' }}" placeholder="رقم الهوية أو الاسم">
              </div>
              <div class="col-md-4">
                <label class="form-label">المنطقة</label>
                <select class="form-select" name="area_id">
                  <option value="">كل المناطق</option>
                  @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected((string) ($activeFilters['area_id'] ?? '') === (string) $area->id)>{{ $area->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">الحي / المربع</label>
                <select class="form-select" name="zone_id">
                  <option value="">كل الأحياء</option>
                  @foreach ($zones as $zone)
                    <option value="{{ $zone->id }}" @selected((string) ($activeFilters['zone_id'] ?? '') === (string) $zone->id)>{{ $zone->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">عرض النتائج</button>
            <a href="{{ route('relief.projects.assignments.index') }}" class="btn btn-label-secondary">إعادة تعيين</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @if ($project)
    <div class="col-xl-4 col-md-6">
      <div class="card massar-table-card">
        <div class="card-body">
          <span class="badge bg-label-primary mb-3">المشروع المحدد</span>
          <h5 class="mb-1">{{ $project->name }}</h5>
          <p class="text-muted mb-3">{{ $project->cycle?->name ?? 'بدون دورة' }}</p>
          <div class="mb-3">
            <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}">
              {{ config('massar.project_status_labels')[$project->status] ?? $project->status }}
            </span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>السعة المستهدفة</span>
            <strong>{{ $project->beneficiaries_number }}</strong>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>مرشحون في المعاينة</span>
            <strong>{{ number_format($previewCount) }}</strong>
          </div>
          <div class="d-flex justify-content-between">
            <span>منسبون حاليًا</span>
            <strong>{{ number_format($assignedPeople?->count() ?? 0) }}</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-8 col-md-6">
      <div class="card">
        <div class="card-header">
          <h6 class="mb-0">حدود المناطق داخل المشروع</h6>
        </div>
        <div class="table-responsive">
          <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث في حدود المناطق" data-head-label="حدود المناطق">
            <thead>
              <tr>
                <th>المنطقة</th>
                <th>الحد الأقصى</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($project->areaLimits as $limit)
                <tr>
                  <td>{{ $limit->area?->name }}</td>
                  <td>{{ $limit->max_people }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="text-center py-4">لا توجد حدود مناطق على هذا المشروع.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card massar-table-card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h5 class="mb-1">المعاينة قبل التنفيذ</h5>
            <p class="mb-0 text-muted">يعرض النظام قائمة مختصرة بالمستفيدين المؤهلين قبل التنسيب.</p>
          </div>
          @if ($previewCount > 0)
            <div class="badge bg-label-success fs-6">{{ number_format($previewCount) }} مستفيد/ة</div>
          @endif
        </div>
        <div class="card-body">
          @if ($project->status === 'closed')
            <div class="alert alert-danger">
              هذا المشروع مغلق. يمكنك المراجعة فقط، لكن لا يمكن تنفيذ تنسيب جديد أو إزالة أو تعديل تسليماته من هذه الشاشة.
            </div>
          @endif
          @if ($previewCount > 0)
            <form action="{{ route('relief.projects.assignments.store') }}" method="POST" id="bulk-assignment-submit-form">
              @csrf
              <input type="hidden" name="project_id" value="{{ $project->id }}">
              <input type="hidden" name="assignment_method" value="{{ $assignmentMethod }}">
              @foreach ($activeFilters as $key => $value)
                @if (filled($value))
                  <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
              @endforeach

              @if ($assignmentMethod === 'manual')
                <div class="table-responsive">
                  <table class="table table-hover border-top massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المعاينة" data-head-label="المعاينة اليدوية">
                    <thead>
                      <tr>
                        <th class="no-sort" width="50">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="check-all-preview">
                          </div>
                        </th>
                        <th>المستفيد</th>
                        <th>الهوية</th>
                        <th>المنطقة</th>
                        <th>الحي</th>
                        <th>الوضع الصحي</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($preview as $person)
                        <tr>
                          <td>
                            <div class="form-check">
                              <input class="form-check-input preview-beneficiary-checkbox" type="checkbox" name="beneficiary_ids[]" value="{{ $person->id }}">
                            </div>
                          </td>
                          <td>{{ $person->full_name }}</td>
                          <td>{{ $person->id_number }}</td>
                          <td>{{ $person->area?->name }}</td>
                          <td>{{ $person->zone?->name }}</td>
                          <td>{{ $healthStatusLabels[$person->health?->health_status] ?? ($person->health?->health_status ?: 'غير محدد') }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="table-responsive">
                  <table class="table table-hover border-top massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المعاينة" data-head-label="المعاينة">
                    <thead>
                      <tr>
                        <th>المستفيد</th>
                        <th>الهوية</th>
                        <th>المنطقة</th>
                        <th>الحي</th>
                        <th>الحالة الاجتماعية</th>
                        <th>الوضع الصحي</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($preview as $person)
                        <tr>
                          <td>{{ $person->full_name }}</td>
                          <td>{{ $person->id_number }}</td>
                          <td>{{ $person->area?->name }}</td>
                          <td>{{ $person->zone?->name }}</td>
                          <td>{{ $maritalStatusLabels[$person->marital_status] ?? ($person->marital_status ?: 'غير محدد') }}</td>
                          <td>{{ $healthStatusLabels[$person->health?->health_status] ?? ($person->health?->health_status ?: 'غير محدد') }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @endif

              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">
                <button type="submit" class="btn btn-primary" @disabled($project->status === 'closed')>تنسيب للمشروع</button>
              </div>
            </form>
          @elseif(request()->has('project_id'))
            <div class="alert alert-warning mb-0">لا توجد نتائج مطابقة للمعايير الحالية.</div>
          @else
            <div class="alert alert-info mb-0">اختر مشروعًا وطريقة تنسيب ثم اعرض النتائج للمعاينة.</div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card massar-table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1">المستفيدون المنسبون حاليًا</h5>
            <p class="mb-0 text-muted">يمكن إزالة مستفيد واحد أو مجموعة مستفيدين من المشروع دفعة واحدة.</p>
          </div>
          <span class="badge bg-label-secondary">{{ number_format($assignedPeople?->count() ?? 0) }}</span>
        </div>
        <div class="card-body">
          @if ($assignedPeople && $assignedPeople->count())
            <form action="{{ route('relief.projects.assignments.destroy') }}" method="POST">
              @csrf
              @method('DELETE')
              <input type="hidden" name="project_id" value="{{ $project->id }}">
              <div class="table-responsive">
                <table class="table table-hover border-top massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المنسبين" data-head-label="المستفيدون المنسبون">
                  <thead>
                    <tr>
                      <th class="no-sort" width="50">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="check-all-assigned">
                        </div>
                      </th>
                      <th>المستفيد</th>
                      <th>الهوية</th>
                      <th>المنطقة</th>
                      <th>الحي</th>
                      <th>الحالة</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($assignedPeople as $person)
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input assigned-beneficiary-checkbox" type="checkbox" name="beneficiary_ids[]" value="{{ $person->id }}">
                          </div>
                        </td>
                        <td>{{ $person->full_name }}</td>
                        <td>{{ $person->id_number }}</td>
                        <td>{{ $person->area?->name }}</td>
                        <td>{{ $person->zone?->name }}</td>
                        <td>{{ $personStatusLabels[$person->status?->value ?? $person->status] ?? ($person->status?->value ?? $person->status) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">
                <button type="submit" class="btn btn-outline-danger" @disabled($project->status === 'closed')>إزالة المحددين</button>
              </div>
            </form>
          @else
            <div class="alert alert-info mb-0">لا يوجد مستفيدون منسبون لهذا المشروع حتى الآن.</div>
          @endif
        </div>
      </div>
    </div>
  @endif
</div>

<script>
function toggleAssignmentPanels() {
  const selected = document.querySelector('.assignment-method-radio:checked')?.value || 'location';

  document.querySelectorAll('.method-panel').forEach((panel) => {
    const isActive = panel.dataset.methodPanel === selected;
    panel.style.display = isActive ? '' : 'none';
    panel.querySelectorAll('input, select, textarea').forEach((field) => {
      field.disabled = !isActive;
    });
  });
}

function bindCheckAll(masterSelector, itemSelector) {
  const master = document.querySelector(masterSelector);
  if (!master) return;

  master.addEventListener('change', () => {
    document.querySelectorAll(itemSelector).forEach((item) => {
      item.checked = master.checked;
    });
  });
}

document.querySelectorAll('.assignment-method-radio').forEach((radio) => {
  radio.addEventListener('change', toggleAssignmentPanels);
});

toggleAssignmentPanels();
bindCheckAll('#check-all-preview', '.preview-beneficiary-checkbox');
bindCheckAll('#check-all-assigned', '.assigned-beneficiary-checkbox');
</script>
@endsection
