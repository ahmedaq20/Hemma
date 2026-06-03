@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12 col-lg-10 col-xl-9 mx-auto">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-truck-delivery text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">تسجيل وتعديل بيانات تسليم المعونات للمستفيدين وإثبات تسلمهم الفعلي لها</p>
        </div>
        <a href="{{ route('relief.aid-history.index') }}" class="btn btn-sm btn-label-secondary" style="font-family: 'Cairo', sans-serif; font-weight: 600;">
          <i class="ti ti-arrow-right me-1"></i>العودة لسجل المساعدات
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: تفاصيل التسليم والمساعدة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-clipboard-list fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">تفاصيل تسليم المساعدة</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">حدد المستفيد، المشروع الإغاثي، وتفاصيل كمية وتاريخ تسليم المعونة</p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            {{-- المستفيد --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">المستفيد <span class="text-danger">*</span></label>
              <select class="form-select" name="person_id" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                @foreach ($people as $person)
                  <option value="{{ $person->id }}" @selected(old('person_id', $record->person_id) == $person->id)>{{ $person->first_name }} {{ $person->second_name }} {{ $person->last_name }} (هوية: {{ $person->id_number }})</option>
                @endforeach
              </select>
            </div>

            {{-- المشروع --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">المشروع الإغاثي <span class="text-danger">*</span></label>
              <select class="form-select" name="project_id" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                @foreach ($projects as $project)
                  <option value="{{ $project->id }}" @selected(old('project_id', $record->project_id) == $project->id)>{{ $project->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- نوع المساعدة --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">نوع المساعدة <span class="text-danger">*</span></label>
              <input class="form-control" name="aid_type" value="{{ old('aid_type', $record->aid_type) }}" required placeholder="مثال: طرد غذائي كامل" style="font-family: 'Cairo', sans-serif; border-radius: 8px;" />
            </div>

            {{-- الكمية --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">الكمية المسلمة <span class="text-danger">*</span></label>
              <input class="form-control" type="number" step="0.01" name="quantity" value="{{ old('quantity', $record->quantity) }}" required placeholder="مثال: 1" style="font-family: monospace; border-radius: 8px;" />
            </div>

            {{-- تاريخ التسليم --}}
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">تاريخ ووقت التسليم <span class="text-danger">*</span></label>
              <input class="form-control" type="datetime-local" name="delivered_at" value="{{ old('delivered_at', $record->delivered_at?->format('Y-m-d\TH:i')) }}" required style="font-family: monospace; border-radius: 8px;" />
            </div>
          </div>

          {{-- أزرار الإجراءات في الأسفل (متباعدة بالكامل) ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.aid-history.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;">
              <i class="ti ti-x me-1"></i>إلغاء
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; transition: all 0.2s; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>حفظ السجل
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>
</div>
@endsection
