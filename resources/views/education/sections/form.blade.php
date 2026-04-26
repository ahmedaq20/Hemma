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

      <div class="row g-4">
        <div class="col-md-4">
          <label class="form-label">المدرسة / الصف</label>
          <select class="form-select" name="room_id" required>
            <option value="">-- اختر الصف --</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" @selected(old('room_id', $section->room_id) == $room->id)>
                {{ $room->school?->name }} - {{ $room->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">اسم الشعبة</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $section->name) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">السعة (اختياري)</label>
          <input type="number" min="1" class="form-control" name="capacity" value="{{ old('capacity', $section->capacity) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select class="form-select" name="status" required>
            @foreach ($statuses as $status)
              <option value="{{ $status }}" @selected(old('status', $section->status ?: 'active') === $status)>
                {{ $statusLabels[$status] ?? $status }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">ملاحظات</label>
          <textarea class="form-control" name="notes" rows="3">{{ old('notes', $section->notes) }}</textarea>
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('education.sections.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

