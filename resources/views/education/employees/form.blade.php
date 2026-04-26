@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <input type="hidden" name="is_sgaza_matched" id="employee-is-sgaza-matched" value="{{ old('is_sgaza_matched', $employee->is_sgaza_matched ? 1 : 0) }}">

      <div class="row g-4">
        <div class="col-md-4">
          <label class="form-label">رقم الهوية</label>
          <input type="text" class="form-control" name="id_number" id="employee-id-number" maxlength="9" inputmode="numeric" value="{{ old('id_number', $employee->id_number) }}" required />
          <small class="text-muted">يتم الجلب تلقائيًا عند اكتمال 9 أرقام.</small>
          <div id="employee-lookup-message" class="mt-2"></div>
        </div>
        <div class="col-md-8">
          <label class="form-label">الاسم الرباعي</label>
          <input type="text" class="form-control" id="employee-full-name" value="{{ trim(implode(' ', array_filter([old('first_name', $employee->first_name), old('second_name', $employee->second_name), old('third_name', $employee->third_name), old('last_name', $employee->last_name)]))) }}" readonly />
          <input type="hidden" name="name" id="employee-name" value="{{ old('name', $employee->name) }}">
        </div>

        <div class="col-md-3">
          <label class="form-label">الاسم الأول</label>
          <input type="text" class="form-control employee-name-part" name="first_name" id="employee-first-name" value="{{ old('first_name', $employee->first_name) }}" required />
        </div>
        <div class="col-md-3">
          <label class="form-label">الاسم الثاني</label>
          <input type="text" class="form-control employee-name-part" name="second_name" id="employee-second-name" value="{{ old('second_name', $employee->second_name) }}" />
        </div>
        <div class="col-md-3">
          <label class="form-label">الاسم الثالث</label>
          <input type="text" class="form-control employee-name-part" name="third_name" id="employee-third-name" value="{{ old('third_name', $employee->third_name) }}" />
        </div>
        <div class="col-md-3">
          <label class="form-label">اسم العائلة</label>
          <input type="text" class="form-control employee-name-part" name="last_name" id="employee-last-name" value="{{ old('last_name', $employee->last_name) }}" required />
        </div>

        <div class="col-md-4">
          <label class="form-label">المسمى الوظيفي</label>
          <input type="text" class="form-control" name="job_title" value="{{ old('job_title', $employee->job_title) }}" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">الدرجة العلمية</label>
          <select class="form-select" name="scientific_degree" required>
            <option value="">-- اختر الدرجة --</option>
            @foreach ($degrees as $degree)
              <option value="{{ $degree }}" @selected(old('scientific_degree', $employee->scientific_degree) === $degree)>
                {{ $degreeLabels[$degree] ?? $degree }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">المدرسة</label>
          <select class="form-select" name="school_id" required>
            <option value="">-- اختر مدرسة --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected(old('school_id', $employee->school_id) == $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">المدرسة القديمة</label>
          <input type="text" class="form-control" name="previous_school" value="{{ old('previous_school', $employee->previous_school) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">عنوان السكن القديم (من sgaza)</label>
          <input type="text" class="form-control" name="old_housing_address" id="employee-old-housing-address" value="{{ old('old_housing_address', $employee->old_housing_address) }}" readonly>
        </div>
        <div class="col-12">
          <label class="form-label">عنوان السكن الجديد</label>
          <input type="text" class="form-control" name="new_housing_address" value="{{ old('new_housing_address', $employee->new_housing_address) }}">
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('education.employees.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const sgazaLookupUrl = @json($sgazaLookupUrl);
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
        messageBox.innerHTML = text ? `<div class="alert alert-${type} py-2 px-3 mb-0">${text}</div>` : '';
      };
      const fullName = () => namePartFields.map(i => i?.value || '').filter(Boolean).join(' ');
      const syncFullName = () => {
        const value = fullName();
        fullNameInput.value = value;
        nameInput.value = value;
      };
      const setNameLock = locked => {
        namePartFields.forEach(input => {
          if (input) input.readOnly = locked;
        });
      };

      async function lookupSgaza(idNumber) {
        const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, {
          headers: { Accept: 'application/json' }
        });
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(body.message || 'لم يتم العثور على بيانات.');
        return body.data;
      }

      idInput.addEventListener('input', async () => {
        const normalized = digitsOnly(idInput.value);
        idInput.value = normalized;

        if (normalized.length < 9) {
          matchedInput.value = '0';
          lastFetched = '';
          setNameLock(false);
          renderMessage('', '');
          return;
        }

        if (normalized.length !== 9 || normalized === lastFetched) return;
        lastFetched = normalized;

        try {
          const data = await lookupSgaza(normalized);
          document.getElementById('employee-first-name').value = data.first_name || '';
          document.getElementById('employee-second-name').value = data.second_name || '';
          document.getElementById('employee-third-name').value = data.third_name || '';
          document.getElementById('employee-last-name').value = data.last_name || '';
          oldAddressInput.value = data.housing_address || '';
          matchedInput.value = '1';
          setNameLock(true);
          syncFullName();
          renderMessage('success', 'تم جلب الاسم الرباعي وعنوان السكن القديم من sgaza.');
        } catch (error) {
          matchedInput.value = '0';
          setNameLock(false);
          renderMessage('warning', error.message || 'لم يتم العثور على بيانات.');
        }
      });

      namePartFields.forEach(input => input?.addEventListener('input', syncFullName));

      if (Number(matchedInput.value) === 1) {
        setNameLock(true);
      }
      syncFullName();
    })();
  </script>
@endpush

