@extends('layouts.app')

@php
  $sectionLabels = [
    'hero'     => 'البانر الرئيسي',
    'about'    => 'من نحن',
    'stats'    => 'الإحصائيات',
    'programs' => 'برامجنا',
    'map'      => 'الخريطة الجغرافية',
    'news'     => 'آخر الأخبار',
    'contact'  => 'تواصل معنا',
  ];
  $pageTitle = 'تعديل: ' . ($sectionLabels[$section->section_key] ?? $section->section_key);
  $c = $section->content ?? [];
  $items = $c['items'] ?? [];
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-9 col-xl-8 mx-auto">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">الصفحة الرئيسية</a></li>
        <li class="breadcrumb-item active">{{ $sectionLabels[$section->section_key] ?? $section->section_key }}</li>
      </ol>
    </nav>

    <form action="{{ route('homepage.update', $section) }}" method="POST" id="sectionForm">
      @csrf
      @method('PUT')

      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title mb-0">{{ $sectionLabels[$section->section_key] ?? $section->section_key }}</h5>
            <small class="text-muted">تعديل محتوى هذا القسم بالعربية والإنجليزية</small>
          </div>
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" id="isVisible" name="is_visible" value="1"
              @checked($section->is_visible)>
            <label class="form-check-label" for="isVisible">عرض القسم</label>
          </div>
        </div>

        <div class="card-body">

          {{-- ==================== HERO ==================== --}}
          @if($section->section_key === 'hero')
            <x-homepage-field-pair label="العنوان الرئيسي" key="title" :c="$c" />
            <x-homepage-field-pair label="النص التوضيحي" key="subtitle" :c="$c" type="textarea" />
            <x-homepage-field-pair label="نص زر الدعوة للعمل" key="cta_text" :c="$c" />

          {{-- ==================== ABOUT ==================== --}}
          @elseif($section->section_key === 'about')
            <x-homepage-field-pair label="العنوان" key="title" :c="$c" />
            <x-homepage-field-pair label="النص التعريفي" key="body" :c="$c" type="textarea" />
            <x-homepage-field-pair label="نص الرؤية" key="vision" :c="$c" type="textarea" />

          {{-- ==================== STATS ==================== --}}
          @elseif($section->section_key === 'stats')
            <div class="alert alert-info d-flex gap-2 align-items-start">
              <i class="ti ti-info-circle mt-1 flex-shrink-0"></i>
              <div>
                الأرقام الإحصائية (عدد الأسر، المشاريع، إلخ) تُستخرج تلقائياً من قاعدة البيانات ولا تحتاج إلى إدخال يدوي.
                يمكنك فقط تعديل عنوان هذا القسم.
              </div>
            </div>
            <x-homepage-field-pair label="عنوان القسم" key="title" :c="$c" />

          {{-- ==================== PROGRAMS ==================== --}}
          @elseif($section->section_key === 'programs')
            <x-homepage-field-pair label="عنوان القسم" key="title" :c="$c" />
            <x-homepage-field-pair label="النص التوضيحي" key="subtitle" :c="$c" type="textarea" />

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="mb-0">البرامج</h6>
              <button type="button" class="btn btn-sm btn-outline-primary" id="addProgram">
                <i class="ti ti-plus me-1"></i> إضافة برنامج
              </button>
            </div>

            <div id="programsContainer">
              @foreach($items as $i => $item)
                <div class="program-item card bg-light mb-3" data-index="{{ $i }}">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <strong class="text-muted small">برنامج {{ $i + 1 }}</strong>
                      <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item">
                        <i class="ti ti-trash"></i>
                      </button>
                    </div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label">العنوان بالعربية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_ar]" value="{{ $item['title_ar'] ?? '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">العنوان بالإنجليزية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_en]" value="{{ $item['title_en'] ?? '' }}" dir="ltr">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">الوصف بالعربية</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_ar]" rows="2">{{ $item['body_ar'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">الوصف بالإنجليزية</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_en]" rows="2" dir="ltr">{{ $item['body_en'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">الأيقونة (Tabler Icon)</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][icon]" value="{{ $item['icon'] ?? 'heart' }}" dir="ltr" placeholder="e.g. home, heart, truck">
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

          {{-- ==================== MAP ==================== --}}
          @elseif($section->section_key === 'map')
            <div class="alert alert-info d-flex gap-2 align-items-start">
              <i class="ti ti-info-circle mt-1 flex-shrink-0"></i>
              <div>
                بيانات الخريطة (الحدود الجغرافية للمناطق) تُستخرج تلقائياً من جدول المناطق.
                يمكنك تعديل عنوان ونص هذا القسم فقط.
              </div>
            </div>
            <x-homepage-field-pair label="عنوان القسم" key="title" :c="$c" />
            <x-homepage-field-pair label="النص التوضيحي" key="subtitle" :c="$c" type="textarea" />

          {{-- ==================== NEWS ==================== --}}
          @elseif($section->section_key === 'news')
            <x-homepage-field-pair label="عنوان القسم" key="title" :c="$c" />
            <x-homepage-field-pair label="النص التوضيحي" key="subtitle" :c="$c" type="textarea" />

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="mb-0">الأخبار</h6>
              <button type="button" class="btn btn-sm btn-outline-primary" id="addNews">
                <i class="ti ti-plus me-1"></i> إضافة خبر
              </button>
            </div>

            <div id="newsContainer">
              @foreach($items as $i => $item)
                <div class="news-item card bg-light mb-3" data-index="{{ $i }}">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <strong class="text-muted small">خبر {{ $i + 1 }}</strong>
                      <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item">
                        <i class="ti ti-trash"></i>
                      </button>
                    </div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label">التاريخ بالعربية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][date_ar]" value="{{ $item['date_ar'] ?? '' }}" placeholder="مثال: أبريل ٢٠٢٥">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">التاريخ بالإنجليزية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][date_en]" value="{{ $item['date_en'] ?? '' }}" dir="ltr" placeholder="e.g. April 2025">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">العنوان بالعربية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_ar]" value="{{ $item['title_ar'] ?? '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">العنوان بالإنجليزية</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_en]" value="{{ $item['title_en'] ?? '' }}" dir="ltr">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">الملخص بالعربية</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_ar]" rows="2">{{ $item['body_ar'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">الملخص بالإنجليزية</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_en]" rows="2" dir="ltr">{{ $item['body_en'] ?? '' }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

          {{-- ==================== CONTACT ==================== --}}
          @elseif($section->section_key === 'contact')
            <x-homepage-field-pair label="العنوان" key="title" :c="$c" />
            <x-homepage-field-pair label="نص المقدمة" key="body" :c="$c" type="textarea" />

            <hr class="my-3">
            <h6 class="mb-3 text-muted">بيانات التواصل</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" class="form-control" name="email" value="{{ $c['email'] ?? '' }}" dir="ltr">
              </div>
              <div class="col-md-6">
                <label class="form-label">رقم الهاتف</label>
                <input type="text" class="form-control" name="phone" value="{{ $c['phone'] ?? '' }}" dir="ltr">
              </div>
              <div class="col-md-6">
                <label class="form-label">العنوان بالعربية</label>
                <input type="text" class="form-control" name="address_ar" value="{{ $c['address_ar'] ?? '' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">العنوان بالإنجليزية</label>
                <input type="text" class="form-control" name="address_en" value="{{ $c['address_en'] ?? '' }}" dir="ltr">
              </div>
            </div>

          @endif

        </div>{{-- /card-body --}}

        <div class="card-footer d-flex justify-content-between align-items-center gap-2">
          <a href="{{ route('homepage.index') }}" class="btn btn-outline-secondary">
            <i class="ti ti-arrow-right me-1"></i> رجوع
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-device-floppy me-1"></i> حفظ التغييرات
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  // ── Repeatable items (programs / news) ──────────────────────────────────────
  function reindexItems(container) {
    container.querySelectorAll('[data-index]').forEach(function (item, newIdx) {
      item.dataset.index = newIdx;
      item.querySelectorAll('[name]').forEach(function (input) {
        input.name = input.name.replace(/items\[\d+\]/, 'items[' + newIdx + ']');
      });
      const label = item.querySelector('strong');
      if (label) label.textContent = (container.id === 'programsContainer' ? 'برنامج ' : 'خبر ') + (newIdx + 1);
    });
  }

  function addRemoveListeners(container) {
    container.querySelectorAll('.remove-item').forEach(function (btn) {
      btn.onclick = function () {
        btn.closest('[data-index]').remove();
        reindexItems(container);
      };
    });
  }

  // Programs
  const programsContainer = document.getElementById('programsContainer');
  const addProgramBtn = document.getElementById('addProgram');
  if (programsContainer && addProgramBtn) {
    addRemoveListeners(programsContainer);
    addProgramBtn.addEventListener('click', function () {
      const idx = programsContainer.querySelectorAll('[data-index]').length;
      const html = `<div class="program-item card bg-light mb-3" data-index="${idx}">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="text-muted small">برنامج ${idx + 1}</strong>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item"><i class="ti ti-trash"></i></button>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">العنوان بالعربية</label><input type="text" class="form-control" name="items[${idx}][title_ar]"></div>
            <div class="col-md-6"><label class="form-label">العنوان بالإنجليزية</label><input type="text" class="form-control" name="items[${idx}][title_en]" dir="ltr"></div>
            <div class="col-md-6"><label class="form-label">الوصف بالعربية</label><textarea class="form-control" name="items[${idx}][body_ar]" rows="2"></textarea></div>
            <div class="col-md-6"><label class="form-label">الوصف بالإنجليزية</label><textarea class="form-control" name="items[${idx}][body_en]" rows="2" dir="ltr"></textarea></div>
            <div class="col-md-4"><label class="form-label">الأيقونة</label><input type="text" class="form-control" name="items[${idx}][icon]" value="heart" dir="ltr" placeholder="e.g. home, heart"></div>
          </div>
        </div>
      </div>`;
      programsContainer.insertAdjacentHTML('beforeend', html);
      addRemoveListeners(programsContainer);
    });
  }

  // News
  const newsContainer = document.getElementById('newsContainer');
  const addNewsBtn = document.getElementById('addNews');
  if (newsContainer && addNewsBtn) {
    addRemoveListeners(newsContainer);
    addNewsBtn.addEventListener('click', function () {
      const idx = newsContainer.querySelectorAll('[data-index]').length;
      const html = `<div class="news-item card bg-light mb-3" data-index="${idx}">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="text-muted small">خبر ${idx + 1}</strong>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item"><i class="ti ti-trash"></i></button>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">التاريخ بالعربية</label><input type="text" class="form-control" name="items[${idx}][date_ar]" placeholder="مثال: أبريل ٢٠٢٥"></div>
            <div class="col-md-6"><label class="form-label">التاريخ بالإنجليزية</label><input type="text" class="form-control" name="items[${idx}][date_en]" dir="ltr" placeholder="April 2025"></div>
            <div class="col-md-6"><label class="form-label">العنوان بالعربية</label><input type="text" class="form-control" name="items[${idx}][title_ar]"></div>
            <div class="col-md-6"><label class="form-label">العنوان بالإنجليزية</label><input type="text" class="form-control" name="items[${idx}][title_en]" dir="ltr"></div>
            <div class="col-md-6"><label class="form-label">الملخص بالعربية</label><textarea class="form-control" name="items[${idx}][body_ar]" rows="2"></textarea></div>
            <div class="col-md-6"><label class="form-label">الملخص بالإنجليزية</label><textarea class="form-control" name="items[${idx}][body_en]" rows="2" dir="ltr"></textarea></div>
          </div>
        </div>
      </div>`;
      newsContainer.insertAdjacentHTML('beforeend', html);
      addRemoveListeners(newsContainer);
    });
  }
})();
</script>
@endpush
