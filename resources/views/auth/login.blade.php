@extends('layouts.auth')

@section('content')
<div class="auth-page">

  {{-- ══════════════════════════════════════
       خلفية متحركة + جزيئات عائمة
  ══════════════════════════════════════ --}}
  <div class="auth-bg-animated"></div>
  <div class="auth-particles">
    <div class="auth-particle"></div>
    <div class="auth-particle"></div>
    <div class="auth-particle"></div>
    <div class="auth-particle"></div>
    <div class="auth-particle"></div>
  </div>

  {{-- ══════════════════════════════════════
       الحاوية الرئيسية
  ══════════════════════════════════════ --}}
  <div class="auth-container">

    {{-- ─── Panel العرض التوضيحي ─────────── --}}
    <div class="auth-showcase">
      {{-- حلقات زخرفية --}}
      <div class="auth-deco-ring"></div>
      <div class="auth-deco-ring"></div>
      <div class="auth-deco-ring"></div>

      <div class="auth-showcase-content">
        {{-- الشعار --}}
        <div class="auth-logo-wrapper">
          <img src="{{ asset('assets/img/hemma logo.png') }}" alt="شعار همَّة" />
        </div>

        <h1 class="auth-showcase-title">همَّة</h1>
        <p class="auth-showcase-subtitle">
          منصة متكاملة لإدارة المساعدات الإنسانية<br>وتوزيعها في قطاع غزة
        </p>

        {{-- بطاقات إحصاء --}}
        <div class="auth-stats">
          <div class="auth-stat-card">
            <div class="auth-stat-number" data-target="12000" data-prefix="+">+٠</div>
            <div class="auth-stat-label">أسرة مستفيدة</div>
          </div>
          <div class="auth-stat-card">
            <div class="auth-stat-number" data-target="47">٠</div>
            <div class="auth-stat-label">مشروعاً نشطاً</div>
          </div>
          <div class="auth-stat-card">
            <div class="auth-stat-number" data-target="5">٠</div>
            <div class="auth-stat-label">محافظات مغطّاة</div>
          </div>
        </div>

        <div class="auth-glow-line"></div>
      </div>
    </div>
    {{-- /Panel التوضيحي --}}

    {{-- ─── نموذج تسجيل الدخول ──────────── --}}
    <div class="auth-form-panel">
      <div class="auth-form-card">

        {{-- شعار الموبايل --}}
        <a href="{{ route('welcome') }}" class="auth-mobile-brand">
          <span class="auth-mobile-brand-icon">
            <img src="{{ asset('assets/img/logo.png') }}" alt="همَّة" />
          </span>
          <span class="auth-mobile-brand-text">همَّة</span>
        </a>

        {{-- العنوان --}}
        <div class="auth-form-header">
          <h4 class="auth-form-title">أهلاً بك مجدداً! 👋</h4>
          <p class="auth-form-desc">سجّل دخولك للوصول إلى لوحة الإدارة</p>
        </div>

        {{-- رسالة خطأ --}}
        @if ($errors->any())
          <div class="auth-alert" role="alert">
            <i class="ti ti-alert-triangle"></i>
            <span>{{ $errors->first() }}</span>
            <button type="button" class="auth-alert-close" onclick="this.parentElement.remove()">
              <i class="ti ti-x"></i>
            </button>
          </div>
        @endif

        <form id="loginForm" action="{{ route('login.store') }}" method="POST">
          @csrf

          {{-- اسم المستخدم --}}
          <div class="auth-field">
            <label class="auth-field-label" for="username">اسم المستخدم</label>
            <div class="auth-input-group @error('username') is-invalid @enderror">
              <span class="auth-input-icon">
                <i class="ti ti-user"></i>
              </span>
              <input
                type="text"
                class="auth-input"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="أدخل اسم المستخدم"
                autocomplete="username"
                autofocus
                required />
            </div>
          </div>

          {{-- كلمة المرور --}}
          <div class="auth-field">
            <label class="auth-field-label" for="password">كلمة المرور</label>
            <div class="auth-input-group">
              <span class="auth-input-icon">
                <i class="ti ti-lock"></i>
              </span>
              <input
                type="password"
                id="password"
                class="auth-input"
                name="password"
                placeholder="············"
                autocomplete="current-password"
                required />
              <button type="button" class="auth-toggle-password" tabindex="-1" title="إظهار/إخفاء كلمة المرور">
                <i class="ti ti-eye-off"></i>
              </button>
            </div>
          </div>

          {{-- تذكرني --}}
          <label class="auth-remember">
            <input class="auth-remember-input" type="checkbox" name="remember" value="1" />
            <span class="auth-remember-label">تذكرني</span>
          </label>

          {{-- زر الدخول --}}
          <button class="auth-submit-btn" type="submit" id="loginSubmitBtn">
            <span class="auth-btn-text">
              <i class="ti ti-login-2"></i>
              <span>تسجيل الدخول</span>
            </span>
            <div class="auth-btn-spinner"></div>
          </button>
        </form>

        {{-- Footer --}}
        <div class="auth-form-footer">
          <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} — همَّة</p>
          <p class="auth-version">الإصدار 2.0</p>
        </div>

      </div>
    </div>
    {{-- /نموذج تسجيل الدخول --}}

  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Password Toggle ──────────────────────────────
  const toggleBtn = document.querySelector('.auth-toggle-password');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const input = this.closest('.auth-input-group').querySelector('.auth-input');
      const icon  = this.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('ti-eye-off', 'ti-eye');
      } else {
        input.type = 'password';
        icon.classList.replace('ti-eye', 'ti-eye-off');
      }
    });
  }

  // ── Submit Loading State ─────────────────────────
  const form = document.getElementById('loginForm');
  const btn  = document.getElementById('loginSubmitBtn');
  if (form && btn) {
    form.addEventListener('submit', function () {
      btn.classList.add('is-loading');
    });
  }

  // ── Counter Animation ────────────────────────────
  const counters = document.querySelectorAll('.auth-stat-number[data-target]');
  const arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

  function toArabicNum(num) {
    return num.toString().replace(/\d/g, d => arabicDigits[d]);
  }

  function animateCounter(el) {
    const target = parseInt(el.dataset.target);
    const prefix = el.dataset.prefix || '';
    const duration = 2000;
    const startTime = performance.now();

    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      // easeOutQuart
      const eased = 1 - Math.pow(1 - progress, 4);
      const current = Math.floor(eased * target);
      el.textContent = (prefix ? '+' : '') + toArabicNum(current);
      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = (prefix ? '+' : '') + toArabicNum(target);
      }
    }

    requestAnimationFrame(update);
  }

  // Use IntersectionObserver for lazy counter start
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
  } else {
    counters.forEach(el => animateCounter(el));
  }

});
</script>
@endpush
