@extends('layouts.app')

@php
  $selectedProjectId = old('project_id', request('project_id', $project?->id));
@endphp

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">التنسيب الجماعي للمستفيدين</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">يدعم التنسيب الذكي حسب الموقع الجغرافي، الفلاتر المتقدمة، أو التحديد اليدوي للمستفيدين مع معاينة فورية قبل الحفظ.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('relief.projects.index') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(68, 126, 242, 0.1); color: #447ef2; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.2s ease;">
      <i class="ti ti-arrow-right fs-5"></i>العودة للمشاريع
    </a>
  </div>
</div>

<div class="row g-6">
  <div class="col-12">
    <div class="card massar-table-card" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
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
            <div class="btn-group w-100 premium-segment-control" role="group">
              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-location" value="location" @checked($assignmentMethod === 'location')>
              <label class="btn" for="method-location">حسب الموقع</label>

              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-filters" value="filters" @checked($assignmentMethod === 'filters')>
              <label class="btn" for="method-filters">حسب الفلاتر</label>

              <input type="radio" class="btn-check assignment-method-radio" name="assignment_method" id="method-manual" value="manual" @checked($assignmentMethod === 'manual')>
              <label class="btn" for="method-manual">اختيار يدوي</label>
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

          <div class="col-12 d-flex flex-wrap gap-2 mt-3 pt-3" style="border-top: 1px solid rgba(226, 232, 240, 0.8);">
            <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-filter fs-5"></i>عرض النتائج
            </button>
            <a href="{{ route('relief.projects.assignments.index') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(141, 155, 170, 0.1); color: #8d9baa; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.6rem; transition: all 0.2s ease;">
              <i class="ti ti-refresh fs-5"></i>إعادة تعيين
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  @if ($project)
    <div class="col-12">
      <div class="premium-stat-card border-0 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4" style="background: #ffffff; border-radius: 16px; padding: 1.5rem;">
        
        <!-- Project Info -->
        <div class="d-flex align-items-center gap-3">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center" style="width: 56px; height: 56px;">
             <i class="ti ti-briefcase ti-xl text-primary"></i>
          </div>
          <div>
            <div class="d-flex align-items-center gap-2 mb-1">
              <h5 class="fw-bolder mb-0">{{ $project->name }}</h5>
              <span class="badge {{ $project->status === 'closed' ? 'bg-label-danger' : 'bg-label-success' }}" style="border-radius: 6px; padding: 0.3em 0.6em;">
                {{ config('massar.project_status_labels')[$project->status] ?? $project->status }}
              </span>
            </div>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">{{ $project->cycle?->name ?? 'بدون دورة إغاثية' }}</p>
          </div>
        </div>

        <!-- Project Metrics (Horizontal) -->
        <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-md-start gap-4 gap-md-5">
          <div class="text-center px-md-3">
            <span class="text-secondary fw-medium d-block mb-1" style="font-size: 0.9rem;">السعة المستهدفة</span>
            <strong class="text-dark fs-4">{{ $project->beneficiaries_number }}</strong>
          </div>
          <div class="text-center px-md-3" style="border-right: 1px solid #e2e8f0;">
            <span class="text-secondary fw-medium d-block mb-1" style="font-size: 0.9rem;">مرشحون في المعاينة</span>
            <strong class="text-primary fs-4">{{ number_format($previewCount) }}</strong>
          </div>
          <div class="text-center px-md-3" style="border-right: 1px solid #e2e8f0;">
            <span class="text-secondary fw-medium d-block mb-1" style="font-size: 0.9rem;">منسبون حاليًا</span>
            <strong class="text-success fs-4">{{ number_format($assignedPeople?->count() ?? 0) }}</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="premium-table-container h-100 mb-0">
        <div class="p-4 border-bottom d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center bg-label-info rounded-2" style="width: 36px; height: 36px;">
            <i class="ti ti-map-pin fs-5 text-info"></i>
          </div>
          <h6 class="fw-bold mb-0">حدود المناطق داخل المشروع</h6>
        </div>
        <div class="table-responsive">
          <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث في حدود المناطق">
            <thead>
              <tr>
                <th><span class="th-content">المنطقة</span></th>
                <th><span class="th-content">الحد الأقصى</span></th>
              </tr>
            </thead>
            <tbody>
              @forelse ($project->areaLimits as $limit)
                <tr>
                  <td><div class="fw-medium">{{ $limit->area?->name }}</div></td>
                  <td>{{ $limit->max_people }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="text-center py-5">
                    <div class="text-muted d-flex flex-column align-items-center gap-2">
                      <i class="ti ti-map-off ti-2xl"></i>
                      <span>لا توجد حدود مناطق على هذا المشروع.</span>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="premium-table-container">
        <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
          <div>
            <h5 class="fw-bolder mb-1">المعاينة قبل التنفيذ</h5>
            <p class="mb-0 text-muted" style="font-size: 0.95rem;">يعرض النظام قائمة بالمستفيدين المؤهلين لترشيحهم واعتمادهم.</p>
          </div>
          @if ($previewCount > 0)
            <span class="badge bg-label-success" style="border-radius: 6px; padding: 0.5em 1em; font-size: 0.95rem;"><i class="ti ti-users me-1"></i>{{ number_format($previewCount) }} مستفيد/ة</span>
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
                  <table class="table table-hover massar-premium-table massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المعاينة" data-head-label="المعاينة اليدوية">
                    <thead>
                      <tr>
                        <th class="no-sort text-start" width="50"><span class="th-content">
                          <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="check-all-preview">
                          </div></span>
                        </th>
                        <th><span class="th-content">المستفيد</span></th>
                        <th><span class="th-content">الهوية</span></th>
                        <th><span class="th-content">المنطقة</span></th>
                        <th><span class="th-content">الحي</span></th>
                        <th><span class="th-content">الوضع الصحي</span></th>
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
                  <table class="table table-hover massar-premium-table massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المعاينة" data-head-label="المعاينة">
                    <thead>
                      <tr>
                        <th><span class="th-content">المستفيد</span></th>
                        <th><span class="th-content">الهوية</span></th>
                        <th><span class="th-content">المنطقة</span></th>
                        <th><span class="th-content">الحي</span></th>
                        <th><span class="th-content">الحالة الاجتماعية</span></th>
                        <th><span class="th-content">الوضع الصحي</span></th>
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

              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4 pt-3 border-top">
                <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #28c76f; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(40, 199, 111, 0.25); padding: 0.6rem 1.6rem; transition: all 0.2s ease;" @disabled($project->status === 'closed')>
                  <i class="ti ti-check fs-5"></i>اعتماد التنسيب للمشروع
                </button>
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
      <div class="premium-table-container">
        <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
          <div>
            <h5 class="fw-bolder mb-1">المستفيدون المنسبون حاليًا</h5>
            <p class="mb-0 text-muted" style="font-size: 0.95rem;">يمكن إزالة مستفيد واحد أو مجموعة مستفيدين من المشروع دفعة واحدة.</p>
          </div>
          <span class="badge bg-label-secondary" style="border-radius: 6px; padding: 0.5em 1em; font-size: 0.95rem;">{{ number_format($assignedPeople?->count() ?? 0) }}</span>
        </div>
        <div class="card-body">
          @if ($assignedPeople && $assignedPeople->count())
            <form action="{{ route('relief.projects.assignments.destroy') }}" method="POST">
              @csrf
              @method('DELETE')
              <input type="hidden" name="project_id" value="{{ $project->id }}">
              <div class="table-responsive">
                <table class="table table-hover massar-premium-table massar-datatable" data-page-length="15" data-exportable="true" data-search-placeholder="ابحث في المنسبين" data-head-label="المستفيدون المنسبون">
                  <thead>
                    <tr>
                      <th class="no-sort text-start" width="50"><span class="th-content">
                        <div class="form-check m-0">
                          <input class="form-check-input" type="checkbox" id="check-all-assigned">
                        </div></span>
                      </th>
                      <th><span class="th-content">المستفيد</span></th>
                      <th><span class="th-content">الهوية</span></th>
                      <th><span class="th-content">المنطقة</span></th>
                      <th><span class="th-content">الحي</span></th>
                      <th><span class="th-content">الحالة</span></th>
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
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4 pt-3 border-top">
                <button type="submit" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(234, 84, 85, 0.1); color: #ea5455; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1.6rem; transition: all 0.2s ease;" @disabled($project->status === 'closed')>
                  <i class="ti ti-trash fs-5"></i>إزالة المحددين
                </button>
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

@push('styles')
<style>
  /* تحسينات نصوص عناوين الفلاتر لتلائم Diamond Design System */
  #assignment-preview-form .form-label {
      font-weight: 600 !important;
      color: #334155 !important;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
  }
  
  /* شريط التبديل الماسي (Segmented Control) */
  .premium-segment-control {
      background-color: #f1f5f9;
      border-radius: 10px;
      padding: 4px;
      border: none;
  }
  .premium-segment-control .btn {
      border: none !important;
      border-radius: 8px !important;
      color: #64748b;
      font-weight: 600;
      padding: 0.5rem 1rem;
      transition: all 0.3s ease;
  }
  .premium-segment-control .btn:hover {
      color: #334155;
      background-color: transparent;
  }
  .premium-segment-control .btn-check:checked + .btn {
      background-color: #ffffff !important;
      color: #447ef2 !important;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  }
  
  /* نعومة إضافية لحقول الإدخال */
  #assignment-preview-form .form-control,
  #assignment-preview-form .form-select {
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.01);
  }
  #assignment-preview-form .form-control:focus,
  #assignment-preview-form .form-select:focus {
      border-color: #447ef2;
      box-shadow: 0 0 0 0.25rem rgba(68, 126, 242, 0.15);
  }
</style>
@endpush
@endsection
