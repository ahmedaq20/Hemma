@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif
      <div class="mb-4">
        <label class="form-label">اسم الحي</label>
        <input class="form-control" name="name" value="{{ old('name', $zone->name) }}" required />
      </div>
      <div class="mb-4">
        <label class="form-label">المنطقة</label>
        <select class="form-select" name="area_id" required>
          @foreach ($areas as $area)
            <option value="{{ $area->id }}" @selected(old('area_id', $zone->area_id) == $area->id)>{{ $area->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('relief.zones.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection
