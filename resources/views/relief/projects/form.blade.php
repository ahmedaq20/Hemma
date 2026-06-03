@extends('layouts.app')

@php($existingLimits = old('area_limits', $project->exists ? $project->areaLimits->map(fn($limit) => ['area_id' => $limit->area_id, 'max_people' => $limit->max_people])->values()->all() : [['area_id' => '', 'max_people' => '']]))

@section('content')
<div class="row g-4">
  
  {{-- ── التموضع المرن بناءً على حالة الإضافة أو التعديل ── --}}
  <div class="{{ $project->exists ? 'col-lg-7' : 'col-12 col-lg-10 col-xl-9 mx-auto' }}">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-package text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">إنشاء وتعديل المشاريع الإغاثية وتحديد سقف الاستهداف العددي والمناطقي</p>
        </div>
        <a href="{{ route('relief.projects.index') }}" class="btn btn-sm btn-label-secondary" style="font-family: 'Cairo', sans-serif; font-weight: 600;">
          <i class="ti ti-arrow-right me-1"></i>العودة للمشاريع
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: بيانات المشروع الأساسية ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-settings fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">بيانات المشروع الأساسية</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">حدد اسم المشروع والدورة التابعة والعدد المطلوب من المستفيدين</p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">اسم المشروع <span class="text-danger">*</span></label>
              <input class="form-control" name="name" value="{{ old('name', $project->name) }}" required placeholder="أدخل اسم المشروع" style="font-family: 'Cairo', sans-serif; border-radius: 8px;" />
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">الدورة الإغاثية التابعة <span class="text-danger">*</span></label>
              <select class="form-select" name="cycle_id" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                @foreach ($cycles as $cycle)
                  <option value="{{ $cycle->id }}" @selected(old('cycle_id', $project->cycle_id) == $cycle->id)>{{ $cycle->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">عدد المستفيدين المستهدف <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="beneficiaries_number" value="{{ old('beneficiaries_number', $project->beneficiaries_number) }}" required placeholder="مثال: 500" min="1" style="font-family: monospace; border-radius: 8px;" />
            </div>
          </div>

          {{-- ── القسم 2: حدود وحصص المناطق المستهدفة (متباعد ومرتب) ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <div class="d-flex align-items-center gap-2">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                  <i class="ti ti-map-pin fs-5"></i>
                </span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">حدود وحصص المناطق</h6>
                  <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">حدد النطاق الجغرافي وحصص المستفيدين القصوى لكل منطقة</p>
                </div>
              </div>
              <button class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 px-3 py-1.5" type="button" onclick="addProjectLimitRow()" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
                <i class="ti ti-plus fs-6"></i> إضافة حصة منطقة
              </button>
            </div>
          </div>

          {{-- حاوية حصص المناطق المنظمة --}}
          <div id="project-limits-wrapper" class="mt-3">
            @foreach ($existingLimits as $index => $limit)
              <div class="row g-3 align-items-end mb-3 limit-row p-3 rounded-3 bg-light border position-relative" style="border-color: var(--ds-border, #e5eaf1) !important; transition: all 0.2s;">
                <div class="col-md-6">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المنطقة الجغرافية <span class="text-danger">*</span></label>
                  <select class="form-select" name="area_limits[{{ $index }}][area_id]" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                    <option value="">اختر المنطقة</option>
                    @foreach ($areas as $area)
                      <option value="{{ $area->id }}" @selected(($limit['area_id'] ?? null) == $area->id)>{{ $area->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الحد الأقصى للمستفيدين <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="area_limits[{{ $index }}][max_people]" value="{{ $limit['max_people'] ?? '' }}" required placeholder="مثال: 100" min="1" style="font-family: monospace; border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <button class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center" type="button" onclick="this.closest('.limit-row').remove()" style="border-radius: 8px; height: 38px;" data-bs-toggle="tooltip" title="حذف الحصة">
                    <i class="ti ti-trash fs-5"></i>
                  </button>
                </div>
              </div>
            @endforeach
          </div>

          {{-- أزرار الإجراءات في الأسفل (متباعدة بالكامل) ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.projects.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;">
              <i class="ti ti-x me-1"></i>إلغاء
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; transition: all 0.2s; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>حفظ المشروع
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>

  {{-- ── عمود تنسيب المستفيدين (يظهر فقط في وضع التعديل) ── --}}
  @if ($project->exists)
    <div class="col-lg-5">
      
      <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
        
        <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
          <div>
            <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.1rem; color: var(--ds-text, #0f172a);">
              <i class="ti ti-user-check text-success me-2"></i>تنسيب المستفيدين
            </h5>
            <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">تنسيب وإسناد المستفيدين للمشروع الإغاثي</p>
          </div>
          @if ($project->status !== 'closed')
            <a href="{{ route('relief.projects.assignments.index', ['project_id' => $project->id, 'assignment_method' => 'location']) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
              <i class="ti ti-users-group fs-6"></i>التنسيب الجماعي
            </a>
          @endif
        </div>

        <div class="card-body p-4">
          
          {{-- تنبيهات المشروع المغلق أو معلومات التنسيب --}}
          @if ($project->status === 'closed')
            <div class="alert bg-label-danger border-0 d-flex align-items-center gap-2 mb-4" style="border-radius: 8px;">
              <i class="ti ti-circle-x fs-4"></i>
              <div style="font-family: 'Cairo', sans-serif; font-size: 0.85rem;">
                <strong>المشروع مغلق:</strong> لا يمكن إجراء عمليات تنسيب أو تسليم جديدة.
              </div>
            </div>
          @else
            <div class="alert bg-label-info border-0 d-flex align-items-center gap-2 mb-4" style="border-radius: 8px;">
              <i class="ti ti-info-circle fs-4"></i>
              <div style="font-family: 'Cairo', sans-serif; font-size: 0.85rem;">
                <strong>تنويه:</strong> التنسيب الجماعي هو الخيار الأمثل للمشاريع ذات الأعداد الضخمة.
              </div>
            </div>
          @endif

          {{-- فورم الإسناد الفردي السريع --}}
          <form action="{{ route('relief.projects.assign-person', $project) }}" method="POST" class="d-flex flex-column gap-3 mb-4">
            @csrf
            <div>
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.85rem;">اختر مستفيداً للإسناد</label>
              <select class="form-select" name="person_id" required @disabled($project->status === 'closed') style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                @foreach ($people as $person)
                  <option value="{{ $person->id }}">{{ $person->first_name }} {{ $person->last_name }}</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-1 w-100 py-2" type="submit" @disabled($project->status === 'closed') style="border-radius: 8px; font-weight: 600; font-family: 'Cairo', sans-serif;">
              <i class="ti ti-plus fs-5"></i>إسناد المستفيد للمشروع
            </button>
          </form>

          {{-- ── قسم المستفيدين المنسبين حالياً ── --}}
          <div class="col-12 mt-4 pt-2 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-success rounded-2 text-success" style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px;">
                <i class="ti ti-users fs-5"></i>
              </span>
              <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.9rem; color: var(--ds-text, #0f172a);">المستفيدون المرتبطون بالمشروع</h6>
            </div>
          </div>

          <div class="overflow-auto" style="max-height: 280px;">
            <ul class="list-group list-group-flush">
              @forelse ($project->people as $person)
                <li class="list-group-item d-flex align-items-center gap-2 py-3 px-1 border-bottom" style="border-color: #f1f5f9;">
                  <div class="avatar avatar-sm d-flex align-items-center justify-content-center rounded-circle bg-light text-secondary" style="width: 32px; height: 32px;">
                    <i class="ti ti-user fs-5"></i>
                  </div>
                  <div>
                    <span class="fw-semibold text-dark" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem;">{{ $person->first_name }} {{ $person->last_name }}</span>
                    <span class="d-block text-muted small" style="font-size: 0.75rem;">رقم الهوية: {{ $person->id_number }}</span>
                  </div>
                </li>
              @empty
                <li class="list-group-item text-center py-4 text-muted" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem;">
                  <i class="ti ti-info-circle fs-3 d-block mb-2 text-secondary"></i>
                  لا يوجد مستفيدون مرتبطون حالياً.
                </li>
              @endforelse
            </ul>
          </div>

        </div>

      </div>

    </div>
  @endif

</div>
@endsection

@push('scripts')
<script>
let projectLimitIndex = {{ count($existingLimits) }};
function addProjectLimitRow() {
  const wrapper = document.getElementById('project-limits-wrapper');
  const html = `
  <div class="row g-3 align-items-end mb-3 limit-row p-3 rounded-3 bg-light border position-relative animate__animated animate__fadeIn" style="border-color: var(--ds-border, #e5eaf1) !important; transition: all 0.2s;">
    <div class="col-md-6">
      <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المنطقة الجغرافية <span class="text-danger">*</span></label>
      <select class="form-select" name="area_limits[\${projectLimitIndex}][area_id]" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
        <option value="">اختر المنطقة</option>
        @foreach ($areas as $area)
          <option value="{{ $area->id }}">{{ $area->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الحد الأقصى للمستفيدين <span class="text-danger">*</span></label>
      <input type="number" class="form-control" name="area_limits[\${projectLimitIndex}][max_people]" required placeholder="مثال: 100" min="1" style="font-family: monospace; border-radius: 8px;">
    </div>
    <div class="col-md-2">
      <button class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center" type="button" onclick="this.closest('.limit-row').remove()" style="border-radius: 8px; height: 38px;">
        <i class="ti ti-trash fs-5"></i>
      </button>
    </div>
  </div>`;
  wrapper.insertAdjacentHTML('beforeend', html);
  projectLimitIndex++;
}
</script>
@endpush
