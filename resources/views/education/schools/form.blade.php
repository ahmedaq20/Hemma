@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <div class="row g-4">
        <div class="col-md-6">
          <label class="form-label">اسم المدرسة</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $school->name) }}" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">مدير المدرسة</label>
          <select class="form-select" name="user_id">
            <option value="">-- بدون تحديد --</option>
            @foreach ($managers as $manager)
              <option value="{{ $manager->id }}" @selected(old('user_id', $school->user_id) == $manager->id)>
                {{ $manager->name }} ({{ $manager->email }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">حالة المدرسة</label>
          <select class="form-select" name="status" required>
            @foreach ($schoolStatuses as $status)
              <option value="{{ $status }}" @selected(old('status', $school->status ?: 'active') === $status)>
                {{ $schoolStatusLabels[$status] ?? $status }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">الحد الأقصى للطلاب في الصف</label>
          <input type="number" min="1" max="200" class="form-control" name="max_students_per_room" value="{{ old('max_students_per_room', $school->setting?->max_students_per_room ?? 35) }}" />
        </div>
        <div class="col-md-8">
          <label class="form-label">العنوان</label>
          <input type="text" class="form-control" name="address" value="{{ old('address', $school->address) }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label">شعار المدرسة</label>
          <input type="file" class="form-control" name="logo" accept=".jpg,.jpeg,.png,.webp">
          @if ($school->logo_path)
            <div class="mt-2">
              <img src="{{ asset('storage/'.$school->logo_path) }}" alt="logo" style="height:48px;width:48px;object-fit:cover;border-radius:8px;">
            </div>
          @endif
        </div>
        <div class="col-12">
          <label class="form-label">ملاحظات</label>
          <textarea class="form-control" name="notes" rows="4">{{ old('notes', $school->notes) }}</textarea>
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('education.schools.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection
