@extends('layouts.app')

@php
  $familyMembers = old('family_members', ($family?->members ?? collect())->map(fn($member) => [
    'id_number' => $member->id_number,
    'first_name' => $member->first_name,
    'second_name' => $member->second_name,
    'third_name' => $member->third_name,
    'last_name' => $member->last_name,
    'mother_name' => $member->mother_name,
    'relationship' => $member->relation,
    'gender' => $member->gender,
    'date_of_birth' => optional($member->date_of_birth)->format('Y-m-d'),
    'marital_status' => $member->marital_status,
    'health_status' => $member->health_status,
    'damage_type' => $member->damage_type,
    'housing_address' => $member->housing_address,
    'origin_gov_name' => $member->origin_gov_name,
    'origin_reg_name' => $member->origin_reg_name,
    'is_sgaza_matched' => $member->is_sgaza_matched,
  ])->values()->all());
@endphp

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" class="row g-4" id="beneficiary-form">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <div class="col-12">
        <h6 class="mb-1">بيانات المستفيد الأساسية</h6>
        <small class="text-muted">يتم جلب بيانات الهوية تلقائياً من سجل sgaza فور إدخال 9 أرقام.</small>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="beneficiary-id-number">رقم الهوية</label>
        <input class="form-control" name="id_number" id="beneficiary-id-number" inputmode="numeric" maxlength="9" value="{{ old('id_number', $person->id_number) }}" required>
        <small class="text-muted">لن يتم تنفيذ البحث قبل اكتمال 9 أرقام.</small>
        <div id="beneficiary-lookup-message" class="mt-2"></div>
      </div>
      <div class="col-md-8">
        <label class="form-label" for="beneficiary-full-name">الاسم الرباعي</label>
        <input class="form-control" id="beneficiary-full-name" value="{{ trim(implode(' ', array_filter([old('first_name', $person->first_name), old('second_name', $person->second_name), old('third_name', $person->third_name), old('last_name', $person->last_name)]))) }}" readonly>
      </div>

      <input type="hidden" name="is_sgaza_matched" id="beneficiary-is-sgaza-matched" value="{{ old('is_sgaza_matched', $person->is_sgaza_matched ? 1 : 0) }}">
      <input type="hidden" name="origin_gov_id" id="beneficiary-origin-gov-id" value="{{ old('origin_gov_id', $person->origin_gov_id) }}">
      <input type="hidden" name="origin_reg_id" id="beneficiary-origin-reg-id" value="{{ old('origin_reg_id', $person->origin_reg_id) }}">

      <div class="col-md-3">
        <label class="form-label">الاسم الأول</label>
        <input class="form-control beneficiary-name" name="first_name" id="beneficiary-first-name" value="{{ old('first_name', $person->first_name) }}" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">الاسم الثاني</label>
        <input class="form-control beneficiary-name" name="second_name" id="beneficiary-second-name" value="{{ old('second_name', $person->second_name) }}">
      </div>
      <div class="col-md-3">
        <label class="form-label">الاسم الثالث</label>
        <input class="form-control beneficiary-name" name="third_name" id="beneficiary-third-name" value="{{ old('third_name', $person->third_name) }}">
      </div>
      <div class="col-md-3">
        <label class="form-label">اسم العائلة</label>
        <input class="form-control beneficiary-name" name="last_name" id="beneficiary-last-name" value="{{ old('last_name', $person->last_name) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">اسم الأم</label>
        <input class="form-control" name="mother_name" id="beneficiary-mother-name" value="{{ old('mother_name', $person->mother_name) }}">
      </div>
      <div class="col-md-4">
        <label class="form-label">رقم الهاتف للتواصل</label>
        <input class="form-control" name="phone" inputmode="tel" value="{{ old('phone', $person->phone) }}" placeholder="مثال: 0590000000">
      </div>
      <div class="col-md-4">
        <label class="form-label">الجنس</label>
        <input class="form-control" name="gender" id="beneficiary-gender" value="{{ old('gender', $person->gender) }}" readonly>
      </div>
      <div class="col-md-4">
        <label class="form-label">الحالة الاجتماعية</label>
        <select class="form-select" name="marital_status">
          <option value="">اختر الحالة الاجتماعية</option>
          @foreach ($maritalStatuses as $status)
            <option value="{{ $status }}" @selected(old('marital_status', $person->marital_status) === $status)>{{ $maritalStatusLabels[$status] ?? $status }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">المنطقة الحالية</label>
        <select class="form-select" name="area_id" required>
          @foreach ($areas as $area)
            <option value="{{ $area->id }}" @selected(old('area_id', $person->area_id) == $area->id)>{{ $area->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">الحي الحالي</label>
        <select class="form-select" name="zone_id" required>
          @foreach ($zones as $zone)
            <option value="{{ $zone->id }}" @selected(old('zone_id', $person->zone_id) == $zone->id)>{{ $zone->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">الحالة</label>
        <select class="form-select" name="status">
          @foreach ($personStatusLabels as $status => $label)
            <option value="{{ $status }}" @selected(old('status', $person->status?->value ?? $person->status ?? 'not-approved') === $status)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الوضع الصحي</label>
        <select class="form-select" name="health_status">
          <option value="">اختر الوضع الصحي</option>
          @foreach ($healthStatuses as $status)
            <option value="{{ $status }}" @selected(old('health_status', $person->health?->health_status) === $status)>{{ $healthStatusLabels[$status] ?? $status }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">نوع الضرر</label>
        <select class="form-select" name="damage_type">
          <option value="">اختر نوع الضرر</option>
          @foreach ($damageTypes as $type)
            <option value="{{ $type }}" @selected(old('damage_type', $person->health?->damage_type) === $type)>{{ $damageTypeLabels[$type] ?? $type }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">مكان النزوح</label>
        <input class="form-control" name="displacement_place" value="{{ old('displacement_place', $person->displacement_place) }}">
      </div>

      <div class="col-md-8">
        <label class="form-label">عنوان السكن</label>
        <input class="form-control" name="housing_address" id="beneficiary-housing-address" value="{{ old('housing_address', $person->housing_address) }}" readonly>
      </div>
      <div class="col-md-4">
        <label class="form-label">تاريخ الميلاد</label>
        <input class="form-control" type="date" name="date_of_birth" id="beneficiary-date-of-birth" value="{{ old('date_of_birth', optional($person->date_of_birth)->format('Y-m-d')) }}">
      </div>

      <div class="col-12">
        <hr class="my-1">
      </div>

      <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-1">أفراد العائلة</h6>
          <small class="text-muted">يدعم النظام إضافة عدد غير محدود من أفراد العائلة والزوجات ضمن نفس العملية.</small>
        </div>
        <button class="btn btn-outline-primary" type="button" id="add-family-member-btn">إضافة فرد</button>
      </div>

      <div class="col-12" id="family-members-wrapper"></div>

      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('relief.people.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>

<template id="family-member-template">
  <div class="card border member-card mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="mb-0">فرد عائلة</h6>
        <button type="button" class="btn btn-sm btn-outline-danger remove-member-btn">حذف</button>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">رقم الهوية</label>
          <input class="form-control member-id-number" data-field="id_number" inputmode="numeric" maxlength="9">
          <small class="text-muted">يتم الجلب تلقائياً عند اكتمال 9 أرقام.</small>
          <div class="lookup-message mt-2"></div>
        </div>
        <div class="col-md-8">
          <label class="form-label">الاسم الرباعي</label>
          <input class="form-control member-full-name" readonly>
        </div>

        <input type="hidden" class="member-sgaza-matched" data-field="is_sgaza_matched" value="0">

        <div class="col-md-3">
          <label class="form-label">الاسم الأول</label>
          <input class="form-control member-name" data-field="first_name">
        </div>
        <div class="col-md-3">
          <label class="form-label">الاسم الثاني</label>
          <input class="form-control member-name" data-field="second_name">
        </div>
        <div class="col-md-3">
          <label class="form-label">الاسم الثالث</label>
          <input class="form-control member-name" data-field="third_name">
        </div>
        <div class="col-md-3">
          <label class="form-label">اسم العائلة</label>
          <input class="form-control member-name" data-field="last_name">
        </div>

        <div class="col-md-4">
          <label class="form-label">اسم الأم</label>
          <input class="form-control" data-field="mother_name">
        </div>
        <div class="col-md-4">
          <label class="form-label">صلة القرابة</label>
          <select class="form-select" data-field="relationship">
            <option value="">اختر صلة القرابة</option>
            @foreach ($familyRelationships as $relationship)
              <option value="{{ $relationship }}">{{ $familyRelationshipLabels[$relationship] ?? $relationship }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الجنس</label>
          <input class="form-control" data-field="gender" readonly>
        </div>

        <div class="col-md-4">
          <label class="form-label">تاريخ الميلاد</label>
          <input class="form-control" type="date" data-field="date_of_birth">
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة الاجتماعية</label>
          <select class="form-select" data-field="marital_status">
            <option value="">اختر الحالة الاجتماعية</option>
            @foreach ($maritalStatuses as $status)
              <option value="{{ $status }}">{{ $maritalStatusLabels[$status] ?? $status }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الوضع الصحي</label>
          <select class="form-select" data-field="health_status">
            <option value="">اختر الوضع الصحي</option>
            @foreach ($healthStatuses as $status)
              <option value="{{ $status }}">{{ $healthStatusLabels[$status] ?? $status }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">نوع الضرر</label>
          <select class="form-select" data-field="damage_type">
            <option value="">اختر نوع الضرر</option>
            @foreach ($damageTypes as $type)
              <option value="{{ $type }}">{{ $damageTypeLabels[$type] ?? $type }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-12">
          <label class="form-label">عنوان السكن</label>
          <input class="form-control" data-field="housing_address" readonly>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
const sgazaLookupUrl = @json(route('relief.sgaza.lookup'));
const initialFamilyMembers = @json($familyMembers);
let familyMemberIndex = 0;

function digitsOnly(value) {
  return (value || '').replace(/\D+/g, '');
}

function updateFullName(parts, target) {
  target.value = [parts.first_name, parts.second_name, parts.third_name, parts.last_name].filter(Boolean).join(' ');
}

function renderLookupMessage(container, type, text) {
  container.innerHTML = text ? `<div class="alert alert-${type} py-2 px-3 mb-0">${text}</div>` : '';
}

function setNameLockState(container, selector, matched) {
  container.querySelectorAll(selector).forEach((input) => {
    input.readOnly = matched;
  });
}

async function lookupSgaza(idNumber) {
  const response = await fetch(`${sgazaLookupUrl}?id_number=${encodeURIComponent(idNumber)}`, {
    headers: { 'Accept': 'application/json' }
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(data.message || 'لم يتم العثور على بيانات.');
  }

  return data.data;
}

function attachAutoLookup(input, handler) {
  let lastFetchedValue = '';

  input.addEventListener('input', async () => {
    const normalized = digitsOnly(input.value);
    input.value = normalized;

    if (normalized.length < 9) {
      lastFetchedValue = '';
      handler.reset();
      return;
    }

    if (normalized.length > 9) {
      return;
    }

    if (normalized === lastFetchedValue) {
      return;
    }

    lastFetchedValue = normalized;
    await handler.lookup(normalized);
  });
}

function updateBeneficiaryFullName() {
  updateFullName({
    first_name: document.getElementById('beneficiary-first-name').value,
    second_name: document.getElementById('beneficiary-second-name').value,
    third_name: document.getElementById('beneficiary-third-name').value,
    last_name: document.getElementById('beneficiary-last-name').value,
  }, document.getElementById('beneficiary-full-name'));
}

function clearBeneficiaryLookupMessage() {
  renderLookupMessage(document.getElementById('beneficiary-lookup-message'), '', '');
}

function setBeneficiaryLockState(matched) {
  setNameLockState(document, '.beneficiary-name', matched);
}

function resetBeneficiaryLookupState() {
  document.getElementById('beneficiary-is-sgaza-matched').value = '0';
  setBeneficiaryLockState(false);
  clearBeneficiaryLookupMessage();
}

async function lookupBeneficiary(idNumber) {
  const messageBox = document.getElementById('beneficiary-lookup-message');

  try {
    const data = await lookupSgaza(idNumber);
    document.getElementById('beneficiary-first-name').value = data.first_name || '';
    document.getElementById('beneficiary-second-name').value = data.second_name || '';
    document.getElementById('beneficiary-third-name').value = data.third_name || '';
    document.getElementById('beneficiary-last-name').value = data.last_name || '';
    document.getElementById('beneficiary-mother-name').value = data.mother_name || '';
    document.getElementById('beneficiary-gender').value = data.gender || '';
    document.getElementById('beneficiary-date-of-birth').value = data.date_of_birth || '';
    document.getElementById('beneficiary-origin-gov-id').value = data.origin_gov_id || '';
    document.getElementById('beneficiary-origin-reg-id').value = data.origin_reg_id || '';
    document.getElementById('beneficiary-housing-address').value = data.housing_address || '';
    document.getElementById('beneficiary-is-sgaza-matched').value = '1';
    setBeneficiaryLockState(true);
    updateBeneficiaryFullName();
    renderLookupMessage(messageBox, 'success', 'تم جلب البيانات تلقائياً من سجل sgaza.');
  } catch (error) {
    document.getElementById('beneficiary-is-sgaza-matched').value = '0';
    document.getElementById('beneficiary-housing-address').value = '';
    document.getElementById('beneficiary-gender').value = '';
    setBeneficiaryLockState(false);
    renderLookupMessage(messageBox, 'warning', error.message || 'لم يتم العثور على بيانات.');
  }
}

function buildMemberFullName(card) {
  return {
    first_name: card.querySelector('[data-field="first_name"]').value,
    second_name: card.querySelector('[data-field="second_name"]').value,
    third_name: card.querySelector('[data-field="third_name"]').value,
    last_name: card.querySelector('[data-field="last_name"]').value,
  };
}

function setMemberLockState(card, matched) {
  setNameLockState(card, '.member-name', matched);
}

function buildMemberRow(member = {}) {
  const template = document.getElementById('family-member-template');
  const fragment = template.content.cloneNode(true);
  const card = fragment.querySelector('.member-card');

  card.querySelectorAll('[data-field]').forEach((field) => {
    const key = field.dataset.field;
    field.name = `family_members[${familyMemberIndex}][${key}]`;
    field.value = member[key] ?? '';
  });

  const fullNameInput = card.querySelector('.member-full-name');
  const idInput = card.querySelector('.member-id-number');
  const messageBox = card.querySelector('.lookup-message');
  const matchedInput = card.querySelector('.member-sgaza-matched');

  updateFullName(member, fullNameInput);
  setMemberLockState(card, Boolean(Number(member.is_sgaza_matched || 0)));

  card.querySelectorAll('.member-name').forEach((input) => {
    input.addEventListener('input', () => updateFullName(buildMemberFullName(card), fullNameInput));
  });

  card.querySelector('.remove-member-btn').addEventListener('click', () => card.remove());

  attachAutoLookup(idInput, {
    reset() {
      matchedInput.value = '0';
      setMemberLockState(card, false);
      renderLookupMessage(messageBox, '', '');
    },
    async lookup(idNumber) {
      try {
        const data = await lookupSgaza(idNumber);
        ['first_name', 'second_name', 'third_name', 'last_name', 'mother_name', 'gender', 'date_of_birth', 'housing_address'].forEach((key) => {
          const field = card.querySelector(`[data-field="${key}"]`);
          if (field) {
            field.value = data[key] || '';
          }
        });
        matchedInput.value = '1';
        updateFullName(data, fullNameInput);
        setMemberLockState(card, true);
        renderLookupMessage(messageBox, 'success', 'تم جلب بيانات الفرد تلقائياً من سجل sgaza.');
      } catch (error) {
        matchedInput.value = '0';
        card.querySelector('[data-field="housing_address"]').value = '';
        card.querySelector('[data-field="gender"]').value = '';
        setMemberLockState(card, false);
        renderLookupMessage(messageBox, 'warning', error.message || 'لم يتم العثور على بيانات.');
      }
    }
  });

  document.getElementById('family-members-wrapper').appendChild(fragment);
  familyMemberIndex++;
}

document.querySelectorAll('.beneficiary-name').forEach((input) => {
  input.addEventListener('input', updateBeneficiaryFullName);
});

attachAutoLookup(document.getElementById('beneficiary-id-number'), {
  reset: resetBeneficiaryLookupState,
  lookup: lookupBeneficiary
});

document.getElementById('add-family-member-btn').addEventListener('click', () => buildMemberRow());

if (initialFamilyMembers.length) {
  initialFamilyMembers.forEach((member) => buildMemberRow(member));
}

updateBeneficiaryFullName();
setBeneficiaryLockState(Boolean(Number(document.getElementById('beneficiary-is-sgaza-matched').value)));
</script>
@endsection
