@extends('layouts.app')

@php($pageTitle = 'الملف الشخصي')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-profile.css') }}" />
@endpush

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card mb-6">
        <div class="user-profile-header-banner">
          <img src="{{ asset('assets/img/pages/profile-banner.png') }}" alt="Profile Banner" class="rounded-top">
        </div>
        <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-5">
          <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
            <div class="avatar avatar-xl bg-primary text-white rounded ms-0 ms-sm-6">
              <span class="avatar-initial rounded fs-3">{{ mb_substr($user->name, 0, 1) }}</span>
            </div>
          </div>
          <div class="flex-grow-1 mt-3 mt-lg-5">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
              <div class="user-profile-info">
                <h4 class="mb-2">{{ $user->name }}</h4>
                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4">
                  <li class="list-inline-item d-flex gap-2 align-items-center">
                    <i class="ti ti-user-code"></i>
                    <span dir="ltr">{{ '@'.$user->username }}</span>
                  </li>
                  <li class="list-inline-item d-flex gap-2 align-items-center">
                    <i class="ti ti-mail"></i>
                    <span>{{ $user->email }}</span>
                  </li>
                  <li class="list-inline-item d-flex gap-2 align-items-center">
                    <i class="ti ti-map-pin"></i>
                    <span>{{ $user->area?->name ?? 'بدون منطقة' }}</span>
                  </li>
                </ul>
              </div>
              <a href="{{ route('dashboard') }}" class="btn btn-label-secondary">
                <i class="ti ti-arrow-right me-1"></i>
                العودة للوحة
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-6">
    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="mb-1">بيانات الحساب</h5>
          <small class="text-muted">تحديث الاسم واسم المستخدم والبريد الإلكتروني الخاصين بك.</small>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('profile.update') }}" class="row g-4">
            @csrf
            @method('PUT')
            <div class="col-12">
              <label class="form-label">الاسم</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-user"></i></span>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">اسم المستخدم</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-user-code"></i></span>
                <input type="text" name="username" class="form-control" dir="ltr" value="{{ old('username', $user->username) }}" required>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">البريد الإلكتروني</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-mail"></i></span>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
              </div>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy me-1"></i>
                حفظ البيانات
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="mb-1">تغيير كلمة المرور</h5>
          <small class="text-muted">استخدم كلمة مرور قوية وغير مستخدمة سابقًا.</small>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('profile.password') }}" class="row g-4">
            @csrf
            @method('PUT')
            <div class="col-12">
              <label class="form-label">كلمة المرور الحالية</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-lock"></i></span>
                <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">كلمة المرور الجديدة</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-key"></i></span>
                <input type="password" name="password" class="form-control" autocomplete="new-password" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">تأكيد كلمة المرور</label>
              <div class="input-group">
                <span class="input-group-text"><i class="ti ti-key"></i></span>
                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
              </div>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-shield-lock me-1"></i>
                تحديث كلمة المرور
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
