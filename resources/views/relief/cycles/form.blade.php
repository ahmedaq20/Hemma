@extends('layouts.app')

@php
  $pageTitle = $cycle->exists ? __('relief.edit_cycle') . ': ' . $cycle->name : __('relief.add_cycle');
@endphp

@section('content')
<div class="row g-4">
  
  {{-- ── التموضع المرن بناءً على حالة الإضافة أو التعديل ── --}}
  <div class="{{ $cycle->exists ? 'col-lg-7' : 'col-12 col-md-8 col-lg-6 mx-auto' }}">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-repeat text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تحديد وتعديل بيانات الدورة الإغاثية ومحطات توزيع المعونات التابعة لها' : 'Configure and manage relief cycle information and distribution stations' }}
          </p>
        </div>
        <a href="{{ route('relief.cycles.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: تفاصيل الدورة ── --}}
          <div class="col-12 mt-3 mb-4">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-tag fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('relief.basic_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'أدخل الاسم المخصص للدورة لتسهيل فرز المساعدات بداخلها' : 'Enter designated cycle name for easy aid sorting and tracking' }}
                </p>
              </div>
            </div>
          </div>

          {{-- اسم الدورة --}}
          <div class="mb-5">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
              {{ __('relief.cycle_name') }} <span class="text-danger">*</span>
            </label>
            <input class="form-control" name="name" value="{{ old('name', $cycle->name) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: دورة الطحين - مايو 2026' : 'e.g. Flour Cycle - May 2026' }}" style="border-radius: 8px;" />
          </div>

          {{-- أزرار الإجراءات في الأسفل ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.cycles.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
              <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>

  {{-- ── عمود إلحاق المستفيدين (يظهر فقط في وضع التعديل) ── --}}
  @if ($cycle->exists)
    <div class="col-lg-5">
      
      <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
        
        <div class="card-header p-4" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.1rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-user-plus text-success me-2"></i>{{ app()->getLocale() === 'ar' ? 'إلحاق مستفيد' : 'Assign Beneficiary' }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'إسناد وربط مستفيدين جدد بهذه الدورة التوزيعية' : 'Assign and link beneficiaries to this relief cycle' }}
          </p>
        </div>

        <div class="card-body p-4">
          <form action="{{ route('relief.cycles.assign-person', $cycle) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div>
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.85rem;">
                {{ app()->getLocale() === 'ar' ? 'اختر المستفيد المطلوب' : 'Select Beneficiary' }}
              </label>
              <select class="form-select" name="person_id" required style="border-radius: 8px;">
                @foreach ($people as $person)
                  <option value="{{ $person->id }}">{{ $person->first_name }} {{ $person->last_name }} ({{ $person->id_number }})</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-1 w-100 py-2" type="submit" style="border-radius: 8px; font-weight: 600;">
              <i class="ti ti-plus fs-5"></i>{{ app()->getLocale() === 'ar' ? 'إسناد المستفيد للدورة' : 'Assign to Cycle' }}
            </button>
          </form>

          {{-- ── قسم المستفيدين الملحقين حالياً ── --}}
          <div class="col-12 mt-4 pt-2 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-success rounded-2 text-success" style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px;">
                <i class="ti ti-users-group fs-5"></i>
              </span>
              <h6 class="fw-bold mb-0" style="font-size: 0.9rem; color: var(--ds-text, #0f172a);">
                {{ app()->getLocale() === 'ar' ? 'المستفيدون الملحقون بالدورة' : 'Assigned Beneficiaries' }}
              </h6>
            </div>
          </div>

          <div class="overflow-auto" style="max-height: 280px;">
            <ul class="list-group list-group-flush">
              @forelse ($cycle->people as $person)
                <li class="list-group-item d-flex align-items-center gap-2 py-3 px-1 border-bottom" style="border-color: #f1f5f9;">
                  <div class="avatar avatar-sm d-flex align-items-center justify-content-center rounded-circle bg-light text-secondary" style="width: 32px; height: 32px;">
                    <i class="ti ti-user fs-5"></i>
                  </div>
                  <div>
                    <span class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $person->first_name }} {{ $person->last_name }}</span>
                    <span class="d-block text-muted small" style="font-size: 0.75rem;">{{ __('relief.id_number') }}: {{ $person->id_number }}</span>
                  </div>
                </li>
              @empty
                <li class="list-group-item text-center py-4 text-muted" style="font-size: 0.85rem;">
                  <i class="ti ti-info-circle fs-3 d-block mb-2 text-secondary"></i>
                  {{ app()->getLocale() === 'ar' ? 'لا يوجد مستفيدون مرتبطون حالياً.' : 'No beneficiaries assigned yet.' }}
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
