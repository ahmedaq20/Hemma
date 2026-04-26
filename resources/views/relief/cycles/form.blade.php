@extends('layouts.app')

@section('content')
<div class="row g-6">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
      <div class="card-body">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif
          <div class="mb-4">
            <label class="form-label">اسم الدورة</label>
            <input class="form-control" name="name" value="{{ old('name', $cycle->name) }}" required />
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">حفظ</button>
            <a href="{{ route('relief.cycles.index') }}" class="btn btn-label-secondary">إلغاء</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  @if ($cycle->exists)
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><h5 class="mb-0">إلحاق مستفيد</h5></div>
        <div class="card-body">
          <form action="{{ route('relief.cycles.assign-person', $cycle) }}" method="POST">
            @csrf
            <div class="mb-4">
              <select class="form-select" name="person_id" required>
                @foreach ($people as $person)
                  <option value="{{ $person->id }}">{{ $person->first_name }} {{ $person->last_name }}</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-outline-primary" type="submit">إسناد</button>
          </form>
          <hr>
          <ul class="list-group">
            @forelse ($cycle->people as $person)
              <li class="list-group-item">{{ $person->first_name }} {{ $person->last_name }}</li>
            @empty
              <li class="list-group-item">لا يوجد مستفيدون مرتبطون.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
