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

      <div class="row g-4">
        <div class="col-md-4">
          <label class="form-label">اسم المادة</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $resource->name) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">النوع</label>
          <select class="form-select" name="type" required>
            @foreach ($resourceTypes as $type)
              <option value="{{ $type }}" @selected(old('type', $resource->type ?: 'food') === $type)>{{ $resourceTypeLabels[$type] ?? $type }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الوحدة</label>
          <input type="text" class="form-control" name="unit" value="{{ old('unit', $resource->unit) }}" placeholder="كغم / صندوق / لتر" required>
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('kitchens.resources.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

