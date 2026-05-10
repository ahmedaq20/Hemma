@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@section('content')

<div class="row g-6">

  {{-- ── العمود الأيمن: البيانات الأساسية ── --}}
  <div class="col-xl-8">
    <div class="card mb-6">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="ti ti-user-edit me-2"></i>{{ $pageTitle }}
        </h5>
      </div>
      <div class="card-body">
        <form action="{{ $formAction }}" method="POST" id="user-form">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          <div class="row g-5">

            {{-- الاسم --}}
            <div class="col-md-6">
              <label class="form-label" for="name">الاسم الكامل <span class="text-danger">*</span></label>
              <input class="form-control @error('name') is-invalid @enderror"
                     id="name" name="name"
                     value="{{ old('name', $user->name) }}"
                     placeholder="مثال: أحمد محمد عبد الله"
                     required />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- اسم المستخدم --}}
            <div class="col-md-6">
              <label class="form-label" for="username">اسم المستخدم <span class="text-danger">*</span></label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="ti ti-at"></i></span>
                <input class="form-control @error('username') is-invalid @enderror"
                       id="username" name="username"
                       dir="ltr"
                       value="{{ old('username', $user->username) }}"
                       placeholder="field_officer_01"
                       required />
                @error('username')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <small class="text-muted">حروف إنجليزية وأرقام وشرطة سفلية فقط — يُستخدم لتسجيل الدخول.</small>
            </div>

            {{-- البريد الإلكتروني --}}
            <div class="col-md-6">
              <label class="form-label" for="email">البريد الإلكتروني <span class="text-danger">*</span></label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="ti ti-mail"></i></span>
                <input class="form-control @error('email') is-invalid @enderror"
                       type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       placeholder="user@massar.ps"
                       required />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            {{-- كلمة المرور --}}
            <div class="col-md-6">
              <label class="form-label" for="password">
                كلمة المرور
                @if ($method === 'PUT')
                  <span class="text-muted fw-normal">(اتركها فارغة بدون تغيير)</span>
                @else
                  <span class="text-danger">*</span>
                @endif
              </label>
              <div class="input-group input-group-merge form-password-toggle">
                <span class="input-group-text"><i class="ti ti-lock"></i></span>
                <input class="form-control"
                       type="password" id="password" name="password"
                       placeholder="············"
                       {{ $method === 'POST' ? 'required' : '' }} />
                <span class="input-group-text cursor-pointer">
                  <i class="ti ti-eye-off"></i>
                </span>
              </div>
            </div>

            {{-- المنطقة --}}
            <div class="col-md-6">
              <label class="form-label" for="area_id">المنطقة</label>
              <select class="form-select @error('area_id') is-invalid @enderror"
                      id="area_id" name="area_id">
                <option value="">— بدون منطقة —</option>
                @foreach ($areas as $area)
                  <option value="{{ $area->id }}" @selected(old('area_id', $user->area_id) == $area->id)>
                    {{ $area->name }}
                  </option>
                @endforeach
              </select>
              @error('area_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>{{-- /row --}}

          {{-- ── أزرار الحفظ ── --}}
          <div class="d-flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary waves-effect waves-light">
              <i class="ti ti-device-floppy me-1"></i>حفظ التغييرات
            </button>
            <a href="{{ route('users.index') }}" class="btn btn-label-secondary">
              <i class="ti ti-x me-1"></i>إلغاء
            </a>
          </div>

        </form>
      </div>
    </div>
  </div>

  {{-- ── العمود الأيسر: الأدوار ── --}}
  <div class="col-xl-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="ti ti-shield-check me-2"></i>الدور الوظيفي
        </h5>
        <small class="text-muted d-block mt-1">حدد الدور المناسب لطبيعة عمل المستخدم</small>
      </div>
      <div class="card-body">
        @error('roles')
          <div class="alert alert-danger mb-4">{{ $message }}</div>
        @enderror
        <div class="d-flex flex-column gap-3">
          @foreach ($roles as $role)
            <div class="form-check custom-option custom-option-basic border rounded p-3 {{ in_array($role->name, old('roles', $selectedRoles)) ? 'border-primary' : '' }}"
                 style="margin:0;">
              <label class="form-check-label custom-option-content w-100 cursor-pointer"
                     for="role-{{ $role->id }}">
                <input class="form-check-input"
                       type="checkbox"
                       name="roles[]"
                       form="user-form"
                       value="{{ $role->name }}"
                       id="role-{{ $role->id }}"
                       @checked(in_array($role->name, old('roles', $selectedRoles))) />
                <div class="d-flex align-items-start justify-content-between mt-1">
                  <div>
                    <span class="fw-semibold text-heading d-block">{{ $accessLabel::role($role->name) }}</span>
                    <small class="text-muted">{{ $accessLabel::roleDescription($role->name) }}</small>
                  </div>
                  <span class="badge bg-label-secondary ms-2 flex-shrink-0">{{ $role->name }}</span>
                </div>
              </label>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

</div>{{-- /row --}}
@endsection
