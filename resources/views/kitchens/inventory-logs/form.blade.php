@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST">
      @csrf
      <div class="row g-4">
        <div class="col-md-4">
          <label class="form-label">المطبخ</label>
          <select class="form-select" name="kitchen_id" required>
            <option value="">-- اختر مطبخ --</option>
            @foreach ($kitchens as $kitchen)
              <option value="{{ $kitchen->id }}" @selected(old('kitchen_id') == $kitchen->id)>{{ $kitchen->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">المادة</label>
          <select class="form-select" name="resource_id" required>
            <option value="">-- اختر مادة --</option>
            @foreach ($resources as $resource)
              <option value="{{ $resource->id }}" @selected(old('resource_id') == $resource->id)>
                {{ $resource->name }} ({{ $resource->unit }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">النوع</label>
          <select class="form-select" name="type" required>
            @foreach ($types as $type)
              <option value="{{ $type }}" @selected(old('type', 'in') === $type)>{{ $typeLabels[$type] ?? $type }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الكمية</label>
          <input type="number" min="0.01" step="0.01" class="form-control" name="quantity" value="{{ old('quantity') }}" required>
        </div>
        <div class="col-12">
          <label class="form-label">ملاحظة</label>
          <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('kitchens.inventory-logs.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

