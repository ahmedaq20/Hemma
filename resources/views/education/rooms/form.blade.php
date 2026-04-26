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
          <label class="form-label">اسم الصف</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $room->name) }}" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">المدرسة</label>
          <select class="form-select" name="school_id" required>
            <option value="">-- اختر مدرسة --</option>
            @foreach ($schools as $school)
              <option value="{{ $school->id }}" @selected(old('school_id', $room->school_id) == $school->id)>{{ $school->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">نوع الصف</label>
          <select class="form-select" name="type" id="room-type" required>
            @foreach ($roomTypes as $type)
              <option value="{{ $type }}" @selected(old('type', $room->type ?: 'primary') === $type)>
                {{ $roomTypeLabels[$type] ?? $type }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4" id="room-track-wrapper">
          <label class="form-label">الفرع</label>
          <select class="form-select" name="track" id="room-track">
            <option value="">-- اختر الفرع --</option>
            @foreach ($tracks as $track)
              <option value="{{ $track }}" @selected(old('track', $room->track) === $track)>
                {{ $trackLabels[$track] ?? $track }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select class="form-select" name="status" required>
            @foreach ($roomStatuses as $status)
              <option value="{{ $status }}" @selected(old('status', $room->status ?: 'open') === $status)>
                {{ $roomStatusLabels[$status] ?? $status }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">ملاحظات</label>
          <textarea class="form-control" name="notes" rows="3">{{ old('notes', $room->notes) }}</textarea>
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('education.rooms.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    (function () {
      const roomType = document.getElementById('room-type');
      const trackWrapper = document.getElementById('room-track-wrapper');
      const trackInput = document.getElementById('room-track');

      if (!roomType || !trackWrapper || !trackInput) return;

      const toggleTrack = () => {
        const secondary = roomType.value === 'secondary';
        trackWrapper.style.display = secondary ? '' : 'none';
        trackInput.required = secondary;
        if (!secondary) trackInput.value = '';
      };

      roomType.addEventListener('change', toggleTrack);
      toggleTrack();
    })();
  </script>
@endpush
