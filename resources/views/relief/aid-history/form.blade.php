@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" class="row g-4">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif
      <div class="col-md-6">
        <label class="form-label">المستفيد</label>
        <select class="form-select" name="person_id" required>
          @foreach ($people as $person)
            <option value="{{ $person->id }}" @selected(old('person_id', $record->person_id) == $person->id)>{{ $person->first_name }} {{ $person->last_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">المشروع</label>
        <select class="form-select" name="project_id" required>
          @foreach ($projects as $project)
            <option value="{{ $project->id }}" @selected(old('project_id', $record->project_id) == $project->id)>{{ $project->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">نوع المساعدة</label><input class="form-control" name="aid_type" value="{{ old('aid_type', $record->aid_type) }}" required /></div>
      <div class="col-md-4"><label class="form-label">الكمية</label><input class="form-control" type="number" step="0.01" name="quantity" value="{{ old('quantity', $record->quantity) }}" required /></div>
      <div class="col-md-4"><label class="form-label">تاريخ التسليم</label><input class="form-control" type="datetime-local" name="delivered_at" value="{{ old('delivered_at', $record->delivered_at?->format('Y-m-d\TH:i')) }}" required /></div>
      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('relief.aid-history.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection
