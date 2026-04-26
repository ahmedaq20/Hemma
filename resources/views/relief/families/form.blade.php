@extends('layouts.app')

@php($existingMembers = old('members', $family->exists ? $family->members->map(fn($member) => ['id_number' => $member->id_number, 'first_name' => $member->first_name, 'second_name' => $member->second_name, 'third_name' => $member->third_name, 'last_name' => $member->last_name, 'relation' => $member->relation])->values()->all() : [['id_number' => '', 'first_name' => '', 'second_name' => '', 'third_name' => '', 'last_name' => '', 'relation' => '']]))

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif
      <div class="row g-4">
        <div class="col-md-6"><label class="form-label">رقم الأسرة</label><input class="form-control" name="family_number" value="{{ old('family_number', $family->family_number) }}" required /></div>
        <div class="col-md-6">
          <label class="form-label">رب الأسرة</label>
          <select class="form-select" name="head_person_id" required>
            @foreach ($people as $person)
              <option value="{{ $person->id }}" @selected(old('head_person_id', $family->head_person_id) == $person->id)>{{ $person->full_name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <hr class="my-4">
      <h6>الأفراد</h6>
      <div id="family-members-wrapper">
        @foreach ($existingMembers as $index => $member)
          <div class="row g-3 align-items-end mb-3 member-row">
            <div class="col-md-2"><label class="form-label">رقم الهوية</label><input class="form-control" name="members[{{ $index }}][id_number]" value="{{ $member['id_number'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">الاسم الأول</label><input class="form-control" name="members[{{ $index }}][first_name]" value="{{ $member['first_name'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">الثاني</label><input class="form-control" name="members[{{ $index }}][second_name]" value="{{ $member['second_name'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">الثالث</label><input class="form-control" name="members[{{ $index }}][third_name]" value="{{ $member['third_name'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">العائلة</label><input class="form-control" name="members[{{ $index }}][last_name]" value="{{ $member['last_name'] ?? '' }}"></div>
            <div class="col-md-1"><label class="form-label">القرابة</label><input class="form-control" name="members[{{ $index }}][relation]" value="{{ $member['relation'] ?? '' }}"></div>
            <div class="col-md-1"><button class="btn btn-outline-danger w-100" type="button" onclick="this.closest('.member-row').remove()">حذف</button></div>
          </div>
        @endforeach
      </div>
      <button class="btn btn-outline-primary my-3" type="button" onclick="addFamilyMemberRow()">إضافة فرد</button>
      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('relief.families.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
<script>
let familyMemberIndex = {{ count($existingMembers) }};
function addFamilyMemberRow() {
  const wrapper = document.getElementById('family-members-wrapper');
  wrapper.insertAdjacentHTML('beforeend', `
    <div class="row g-3 align-items-end mb-3 member-row">
      <div class="col-md-2"><label class="form-label">رقم الهوية</label><input class="form-control" name="members[${familyMemberIndex}][id_number]"></div>
      <div class="col-md-2"><label class="form-label">الاسم الأول</label><input class="form-control" name="members[${familyMemberIndex}][first_name]"></div>
      <div class="col-md-2"><label class="form-label">الثاني</label><input class="form-control" name="members[${familyMemberIndex}][second_name]"></div>
      <div class="col-md-2"><label class="form-label">الثالث</label><input class="form-control" name="members[${familyMemberIndex}][third_name]"></div>
      <div class="col-md-2"><label class="form-label">العائلة</label><input class="form-control" name="members[${familyMemberIndex}][last_name]"></div>
      <div class="col-md-1"><label class="form-label">القرابة</label><input class="form-control" name="members[${familyMemberIndex}][relation]"></div>
      <div class="col-md-1"><button class="btn btn-outline-danger w-100" type="button" onclick="this.closest('.member-row').remove()">حذف</button></div>
    </div>
  `);
  familyMemberIndex++;
}
</script>
@endsection
