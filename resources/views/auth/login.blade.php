@extends('layouts.auth')

@section('content')
<div class="authentication-wrapper authentication-cover">

  {{-- ══════════════════════════════════════
       Panel الجانبي — اللوحة التوضيحية
  ══════════════════════════════════════ --}}
  <div class="d-none d-lg-flex col-lg-7 p-0">
    <div class="auth-cover-bg d-flex flex-column justify-content-center align-items-center"
         style="background: linear-gradient(145deg, #0f3d2a 0%, #1a6b4a 55%, #2e8b57 100%);
                position:relative; overflow:hidden; min-height:100vh; width:100%;">

      {{-- دوائر زخرفية --}}
      <div style="position:absolute;top:-100px;left:-80px;width:380px;height:380px;border-radius:50%;
                  background:rgba(255,255,255,.04);pointer-events:none;"></div>
      <div style="position:absolute;bottom:-80px;right:-60px;width:300px;height:300px;border-radius:50%;
                  background:rgba(255,255,255,.06);pointer-events:none;"></div>
      <div style="position:absolute;top:35%;right:5%;width:160px;height:160px;border-radius:50%;
                  background:rgba(255,255,255,.03);pointer-events:none;"></div>

      {{-- الشعار والعنوان الرئيسي --}}
      <div class="text-center mb-6" style="z-index:1;padding:0 2rem;">
        <div style="width:90px;height:90px;border-radius:22px;
                    background:rgba(255,255,255,.15);backdrop-filter:blur(10px);
                    display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
          <i class="ti ti-heart-handshake" style="font-size:2.8rem;color:#fff;"></i>
        </div>
        <h1 style="color:#fff;font-weight:800;font-size:2.8rem;margin-bottom:.5rem;">مسار</h1>
        <p style="color:rgba(255,255,255,.75);font-size:1rem;max-width:340px;line-height:1.8;margin:0 auto;">
          منصة متكاملة لإدارة المساعدات الإنسانية<br>وتوزيعها في قطاع غزة
        </p>
      </div>

      {{-- بطاقات إحصاء --}}
      <div class="d-flex gap-3 flex-wrap justify-content-center" style="z-index:1;padding:0 2rem;">
        <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(8px);
                    border:1px solid rgba(255,255,255,.15);border-radius:16px;
                    padding:1.1rem 1.5rem;text-align:center;min-width:100px;">
          <div style="font-size:1.5rem;font-weight:800;color:#fff;">+١٢٠٠٠</div>
          <div style="font-size:.75rem;color:rgba(255,255,255,.7);margin-top:3px;">أسرة مستفيدة</div>
        </div>
        <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(8px);
                    border:1px solid rgba(255,255,255,.15);border-radius:16px;
                    padding:1.1rem 1.5rem;text-align:center;min-width:100px;">
          <div style="font-size:1.5rem;font-weight:800;color:#fff;">٤٧</div>
          <div style="font-size:.75rem;color:rgba(255,255,255,.7);margin-top:3px;">مشروعاً نشطاً</div>
        </div>
        <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(8px);
                    border:1px solid rgba(255,255,255,.15);border-radius:16px;
                    padding:1.1rem 1.5rem;text-align:center;min-width:100px;">
          <div style="font-size:1.5rem;font-weight:800;color:#fff;">٥</div>
          <div style="font-size:.75rem;color:rgba(255,255,255,.7);margin-top:3px;">محافظات مغطّاة</div>
        </div>
      </div>

    </div>
  </div>
  {{-- /Panel التوضيحي --}}

  {{-- ══════════════════════════════════════
       نموذج تسجيل الدخول
  ══════════════════════════════════════ --}}
  <div class="d-flex col-12 col-lg-5 align-items-center authentication-bg p-sm-12 p-6">
    <div class="w-px-400 mx-auto">

      {{-- الشعار للموبايل فقط --}}
      <a href="{{ route('welcome') }}"
         class="app-brand d-lg-none d-flex align-items-center gap-2 text-decoration-none mb-6">
        <span class="d-flex align-items-center justify-content-center rounded-2"
              style="width:34px;height:34px;background:linear-gradient(135deg,#1a6b4a,#2e8b57);">
          <i class="ti ti-heart-handshake text-white" style="font-size:1rem;"></i>
        </span>
        <span class="fw-bold fs-5 text-heading">مسار</span>
      </a>

      <h4 class="mb-1">أهلاً بك مجدداً! 👋</h4>
      <p class="mb-6 text-muted">سجّل دخولك للوصول إلى لوحة الإدارة</p>

      {{-- رسالة خطأ --}}
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible mb-5" role="alert">
          <div class="d-flex align-items-center gap-2">
            <i class="ti ti-alert-triangle"></i>
            <span>{{ $errors->first() }}</span>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <form action="{{ route('login.store') }}" method="POST">
        @csrf

        {{-- اسم المستخدم --}}
        <div class="mb-5">
          <label for="username" class="form-label">اسم المستخدم</label>
          <div class="input-group input-group-merge">
            <span class="input-group-text"><i class="ti ti-user"></i></span>
            <input
              type="text"
              class="form-control @error('username') is-invalid @enderror"
              id="username"
              name="username"
              value="{{ old('username') }}"
              placeholder="أدخل اسم المستخدم"
              autocomplete="username"
              autofocus
              required />
          </div>
        </div>

        {{-- كلمة المرور مع زر الإظهار --}}
        <div class="mb-5 form-password-toggle">
          <label class="form-label" for="password">كلمة المرور</label>
          <div class="input-group input-group-merge">
            <span class="input-group-text"><i class="ti ti-lock"></i></span>
            <input
              type="password"
              id="password"
              class="form-control"
              name="password"
              placeholder="············"
              autocomplete="current-password"
              required />
            <span class="input-group-text cursor-pointer" title="إظهار/إخفاء كلمة المرور">
              <i class="ti ti-eye-off"></i>
            </span>
          </div>
        </div>

        {{-- تذكرني --}}
        <div class="mb-6">
          <div class="form-check ms-2">
            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" />
            <label class="form-check-label" for="remember">تذكرني</label>
          </div>
        </div>

        <button class="btn btn-primary d-grid w-100 waves-effect waves-light" type="submit">
          <span class="d-flex align-items-center justify-content-center gap-2">
            <i class="ti ti-login-2"></i>
            تسجيل الدخول
          </span>
        </button>
      </form>

    </div>
  </div>
  {{-- /نموذج تسجيل الدخول --}}

</div>
@endsection
