@extends('layouts.app')

@php
  $pageTitle = $employee->exists ? __('education.edit_employee') . ': ' . $employee->name : __('education.add_employee');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-briefcase text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">
            {{ app()->getLocale() === 'ar' ? 'تسجيل بيانات الموظف الوظيفية والأكاديمية مع سحب تلقائي لبيانات sgaza' : 'Register employee operational and academic profile with automated census lookup' }}
          </p>
        </div>
        <a href="{{ route('education.employees.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST') @method($method) @endif
          <input type="hidden" name="is_sgaza_matched" id="employee-is-sgaza-matched" value="{{ old('is_sgaza_matched', $employee->is_sgaza_matched ? 1 : 0) }}">

          {{-- ── القسم 1: بيانات التعريف ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-id-badge-2 fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ __('education.personal_info') }}</h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'أدخل رقم الهوية ليتم سحب الاسم الرباعي تلقائياً من قاعدة sgaza' : 'Enter national ID for automated quadruple name lookup' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.id_number') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="id_number" id="employee-id-number" maxlength="9" inputmode="numeric" value="{{ old('id_number', $employee->id_number) }}" required placeholder="9 digits" style="font-family: monospace; border-radius: 8px;">
              <small class="text-muted" style="font-size: 0.8rem;">{{ app()->getLocale() === 'ar' ? 'يتم الجلب تلقائيًا عند اكتمال 9 أرقام.' : 'Auto-fetches upon 9 digits.' }}</small>
              <div id="employee-lookup-message" class="mt-2"></div>
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.full_name') }}
              </label>
              <input type="text" class="form-control" id="employee-full-name" value="{{ trim(implode(' ', array_filter([old('first_name', $employee->first_name), old('second_name', $employee->second_name), old('third_name', $employee->third_name), old('last_name', $employee->last_name)]))) }}" readonly style="border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);" />
              <input type="hidden" name="name" id="employee-name" value="{{ old('name', $employee->name) }}">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.first_name') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control employee-name-part" name="first_name" id="employee-first-name" value="{{ old('first_name', $employee->first_name) }}" required style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.second_name') }}
              </label>
              <input type="text" class="form-control employee-name-part" name="second_name" id="employee-second-name" value="{{ old('second_name', $employee->second_name) }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.third_name') }}
              </label>
              <input type="text" class="form-control employee-name-part" name="third_name" id="employee-third-name" value="{{ old('third_name', $employee->third_name) }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.last_name') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control employee-name-part" name="last_name" id="employee-last-name" value="{{ old('last_name', $employee->last_name) }}" required style="border-radius: 8px;">
            </div>
          </div>

          {{-- ── القسم 2: البيانات الوظيفية ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-certificate fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--ds-text, #0f172a);">
                  {{ app()->getLocale() === 'ar' ? 'البيانات الوظيفية والأكاديمية' : 'Employment & Academic Details' }}
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.8rem;">
                  {{ app()->getLocale() === 'ar' ? 'حدد المسمى الوظيفي والدرجة العلمية والمدرسة التابع لها' : 'Specify job title, scientific degree, and school of employment' }}
                </p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.job_title') }} <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="job_title" value="{{ old('job_title', $employee->job_title) }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: معلم رياضيات' : 'e.g. Mathematics Teacher' }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.degree') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="scientific_degree" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر الدرجة --' : '-- Select Degree --' }}</option>
                @foreach ($degrees as $degree)
                  <option value="{{ $degree }}" @selected(old('scientific_degree', $employee->scientific_degree) === $degree)>
                    {{ __('education.degrees.' . $degree, [], null) !== 'education.degrees.' . $degree ? __('education.degrees.' . $degree) : ($degreeLabels[$degree] ?? $degree) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.schools') }} <span class="text-danger">*</span>
              </label>
              <select class="form-select" name="school_id" required style="border-radius: 8px;">
                <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر مدرسة --' : '-- Select School --' }}</option>
                @foreach ($schools as $school)
                  <option value="{{ $school->id }}" @selected(old('school_id', $employee->school_id) == $school->id)>{{ $school->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ __('education.previous_school') }}
              </label>
              <input type="text" class="form-control" name="previous_school" value="{{ old('previous_school', $employee->previous_school) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'اسم المدرسة السابقة إن وجد' : 'Previous school if any' }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ app()->getLocale() === 'ar' ? 'عنوان السكن القديم (من sgaza)' : 'Previous Address (from Census)' }}
              </label>
              <input type="text" class="form-control" name="old_housing_address" id="employee-old-housing-address" value="{{ old('old_housing_address', $employee->old_housing_address) }}" readonly style="border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                {{ app()->getLocale() === 'ar' ? 'عنوان السكن الجديد' : 'Current Residence Address' }}
              </label>
              <input type="text" class="form-control" name="new_housing_address" value="{{ old('new_housing_address', $employee->new_housing_address) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'عنوان السكن الحالي' : 'Current residential address' }}" style="border-radius: 8px;">
            </div>
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('education.employees.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
              <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; background: var(--ds-blue-600, #2563eb); color: #fff; box-shadow: 0 4px 12px rgba(37,99,235,0.2);">
              <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const sgazaLookupUrl = @json($sgazaLookupUrl);
      const isAr = @json(app()->getLocale() === 'ar');
      const idInput = document.getElementById('employee-id-number');
      const matchedInput = document.getElementById('employee-is-sgaza-matched');
      const messageBox = document.getElementById('employee-lookup-message');
      const oldAddressInput = document.getElementById('employee-old-housing-address');
      const nameInput = document.getElementById('employee-name');
      const fullNameInput = document.getElementById('employee-full-name');
      const namePartFields = [
        document.getElementById('employee-first-name'),
        document.getElementById('employee-second-name'),
        document.getElementById('employee-third-name'),
        document.getElementById('employee-last-name')
      ];
      let lastFetched = '';
      const digitsOnly = value => (value || '').replace(/\D+/g, '');
      const renderMessage = (type, text) => {
        messageBox.innerHTML = text ? `<div class="alert bg-label-${type === 'success' ? 'success' : 'warning'} border-0 d-flex align-items-center gap-2 py-2 px-3 mb-0" style="border-radius:8px;font-size:0.85rem;"><i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-triangle'} fs-5"></i>${text}</div>` : '';
      };
      const fullName = () => namePartFields.map(i => i?.value || '').filter(Boolean).join(' ');
      const syncFullName = () => { const v = fullName(); fullNameInput.value = v; nameInput.value = v; };
      const setNameLock = locked => { namePartFields.forEach(input => { if (input) input.readOnly = locked; }); };

      async function lookupSgaza(idNumber) {
        const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, { headers: { Accept: 'application/json' } });
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(body.message || (isAr ? 'لم يتم العثور على بيانات.' : 'No records found.'));
        return body.data;
      }

      idInput.addEventListener('input', async () => {
        const normalized = digitsOnly(idInput.value);
        idInput.value = normalized;
        if (normalized.length < 9) { matchedInput.value = '0'; lastFetched = ''; setNameLock(false); renderMessage('', ''); return; }
        if (normalized.length !== 9 || normalized === lastFetched) return;
        lastFetched = normalized;
        try {
          const data = await lookupSgaza(normalized);
          document.getElementById('employee-first-name').value = data.first_name || '';
          document.getElementById('employee-second-name').value = data.second_name || '';
          document.getElementById('employee-third-name').value = data.third_name || '';
          document.getElementById('employee-last-name').value = data.last_name || '';
          oldAddressInput.value = data.housing_address || '';
          matchedInput.value = '1'; setNameLock(true); syncFullName();
          renderMessage('success', isAr ? 'تم جلب الاسم الرباعي وعنوان السكن القديم من sgaza.' : 'Full name & previous address fetched from census.');
        } catch (error) {
          matchedInput.value = '0'; setNameLock(false);
          renderMessage('warning', error.message || (isAr ? 'لم يتم العثور على بيانات.' : 'No records found.'));
        }
      });

      namePartFields.forEach(input => input?.addEventListener('input', syncFullName));
      if (Number(matchedInput.value) === 1) { setNameLock(true); }
      syncFullName();
    })();
  </script>
@endpush
