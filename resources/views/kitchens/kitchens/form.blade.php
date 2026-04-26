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
        <div class="col-md-6">
          <label class="form-label">اسم المطبخ</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $kitchen->name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">المسؤول (Chef)</label>
          <select class="form-select" name="chef_id">
            <option value="">-- بدون مسؤول --</option>
            @foreach ($users as $user)
              <option value="{{ $user->id }}" @selected(old('chef_id', $kitchen->chef_id) == $user->id)>{{ $user->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('kitchens.kitchens.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
  </div>
</div>
@endsection

