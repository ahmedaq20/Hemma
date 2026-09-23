@extends('layouts.app')

@php
  $sectionLabels = [
    'hero'     => __('homepage.sections.hero.label'),
    'about'    => __('homepage.sections.about.label'),
    'stats'    => __('homepage.sections.stats.label'),
    'programs' => __('homepage.sections.programs.label'),
    'map'      => __('homepage.sections.map.label'),
    'news'     => __('homepage.sections.news.label'),
    'contact'  => __('homepage.sections.contact.label'),
  ];
  $currentLabel = $sectionLabels[$section->section_key] ?? $section->section_key;
  $pageTitle = __('common.edit') . ': ' . $currentLabel;
  $c = $section->content ?? [];
  $items = $c['items'] ?? [];
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-9 col-xl-8 mx-auto">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">{{ __('homepage.title') }}</a></li>
        <li class="breadcrumb-item active">{{ $currentLabel }}</li>
      </ol>
    </nav>

    <form action="{{ route('homepage.update', $section) }}" method="POST" id="sectionForm">
      @csrf
      @method('PUT')

      <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
        <div class="card-header d-flex align-items-start justify-content-between p-4" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
          <div>
            <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">{{ $currentLabel }}</h5>
            <p class="mb-0 small" style="font-size: 0.85rem; line-height: 1.5; color: var(--ds-text-muted, #64748b);">{{ __('homepage.edit_section_desc') }}</p>
          </div>
          <div class="d-flex align-items-center gap-2 p-2" style="background: var(--ds-surface-muted, #f3f6fa); border-radius: 10px; border: 1px solid var(--ds-border, #e5eaf1);">
            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" role="switch" id="isVisible" name="is_visible" value="1"
                @checked($section->is_visible)>
              <label class="form-check-label fw-medium" for="isVisible" style="color: var(--ds-text-soft, #334155);">{{ __('homepage.show_in_homepage') }}</label>
            </div>
          </div>
        </div>

        <div class="card-body p-4">

          {{-- ==================== HERO ==================== --}}
          @if($section->section_key === 'hero')
            <x-homepage-field-pair :label="__('homepage.main_title')" key="title" :c="$c" />
            <x-homepage-field-pair :label="__('homepage.subtitle_label')" key="subtitle" :c="$c" type="textarea" />
            <x-homepage-field-pair :label="__('homepage.cta_button_text')" key="cta_text" :c="$c" />

          {{-- ==================== ABOUT ==================== --}}
          @elseif($section->section_key === 'about')
            <x-homepage-field-pair :label="app()->getLocale() === 'ar' ? 'العنوان' : 'Title'" key="title" :c="$c" />
            <x-homepage-field-pair :label="app()->getLocale() === 'ar' ? 'النص التعريفي' : 'Introduction / Mission'" key="body" :c="$c" type="textarea" />
            <x-homepage-field-pair :label="app()->getLocale() === 'ar' ? 'نص الرؤية' : 'Vision Statement'" key="vision" :c="$c" type="textarea" />

          {{-- ==================== STATS ==================== --}}
          @elseif($section->section_key === 'stats')
            <div class="alert d-flex gap-2 align-items-start mb-4" style="background: var(--ds-info-soft, #eef8ff); border: 1px solid rgba(2, 132, 199, 0.15); color: var(--ds-info, #0284c7); border-radius: 12px; font-size: 0.85rem; line-height: 1.6;">
              <i class="ti ti-info-circle mt-1 flex-shrink-0" style="font-size: 1.2rem;"></i>
              <div>
                {{ __('homepage.stats_notice') }}
              </div>
            </div>
            <x-homepage-field-pair :label="__('homepage.section_title')" key="title" :c="$c" />

          {{-- ==================== PROGRAMS ==================== --}}
          @elseif($section->section_key === 'programs')
            <x-homepage-field-pair :label="__('homepage.section_title')" key="title" :c="$c" />
            <x-homepage-field-pair :label="__('homepage.subtitle_label')" key="subtitle" :c="$c" type="textarea" />

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="mb-0">{{ app()->getLocale() === 'ar' ? 'البرامج' : 'Programs' }}</h6>
              <button type="button" class="btn btn-sm btn-outline-primary" id="addProgram">
                <i class="ti ti-plus me-1"></i> {{ app()->getLocale() === 'ar' ? 'إضافة برنامج' : 'Add Program' }}
              </button>
            </div>

            <div id="programsContainer">
              @foreach($items as $i => $item)
                <div class="program-item card bg-light mb-3" data-index="{{ $i }}">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <strong class="text-muted small">{{ app()->getLocale() === 'ar' ? 'برنامج ' : 'Program ' }}{{ $i + 1 }}</strong>
                      <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item">
                        <i class="ti ti-trash"></i>
                      </button>
                    </div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالعربية' : 'Arabic Title' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_ar]" value="{{ $item['title_ar'] ?? '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالإنجليزية' : 'English Title' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_en]" value="{{ $item['title_en'] ?? '' }}" dir="ltr">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف بالعربية' : 'Arabic Description' }}</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_ar]" rows="2">{{ $item['body_ar'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف بالإنجليزية' : 'English Description' }}</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_en]" rows="2" dir="ltr">{{ $item['body_en'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الأيقونة (Tabler Icon)' : 'Icon (Tabler Icon)' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][icon]" value="{{ $item['icon'] ?? 'heart' }}" dir="ltr" placeholder="e.g. home, heart, truck">
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

          {{-- ==================== MAP ==================== --}}
          @elseif($section->section_key === 'map')
            <div class="alert d-flex gap-2 align-items-start mb-4" style="background: var(--ds-info-soft, #eef8ff); border: 1px solid rgba(2, 132, 199, 0.15); color: var(--ds-info, #0284c7); border-radius: 12px; font-size: 0.85rem; line-height: 1.6;">
              <i class="ti ti-info-circle mt-1 flex-shrink-0" style="font-size: 1.2rem;"></i>
              <div>
                {{ __('homepage.map_notice') }}
              </div>
            </div>
            <x-homepage-field-pair :label="__('homepage.section_title')" key="title" :c="$c" />
            <x-homepage-field-pair :label="__('homepage.subtitle_label')" key="subtitle" :c="$c" type="textarea" />

          {{-- ==================== NEWS ==================== --}}
          @elseif($section->section_key === 'news')
            <x-homepage-field-pair :label="__('homepage.section_title')" key="title" :c="$c" />
            <x-homepage-field-pair :label="__('homepage.subtitle_label')" key="subtitle" :c="$c" type="textarea" />

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="mb-0">{{ app()->getLocale() === 'ar' ? 'الأخبار' : 'News' }}</h6>
              <button type="button" class="btn btn-sm btn-outline-primary" id="addNews">
                <i class="ti ti-plus me-1"></i> {{ app()->getLocale() === 'ar' ? 'إضافة خبر' : 'Add News Item' }}
              </button>
            </div>

            <div id="newsContainer">
              @foreach($items as $i => $item)
                <div class="news-item card bg-light mb-3" data-index="{{ $i }}">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <strong class="text-muted small">{{ app()->getLocale() === 'ar' ? 'خبر ' : 'News ' }}{{ $i + 1 }}</strong>
                      <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item">
                        <i class="ti ti-trash"></i>
                      </button>
                    </div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التاريخ بالعربية' : 'Arabic Date' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][date_ar]" value="{{ $item['date_ar'] ?? '' }}" placeholder="مثال: أبريل ٢٠٢٥">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التاريخ بالإنجليزية' : 'English Date' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][date_en]" value="{{ $item['date_en'] ?? '' }}" dir="ltr" placeholder="e.g. April 2025">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالعربية' : 'Arabic Title' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_ar]" value="{{ $item['title_ar'] ?? '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالإنجليزية' : 'English Title' }}</label>
                        <input type="text" class="form-control" name="items[{{ $i }}][title_en]" value="{{ $item['title_en'] ?? '' }}" dir="ltr">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الملخص بالعربية' : 'Arabic Summary' }}</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_ar]" rows="2">{{ $item['body_ar'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الملخص بالإنجليزية' : 'English Summary' }}</label>
                        <textarea class="form-control" name="items[{{ $i }}][body_en]" rows="2" dir="ltr">{{ $item['body_en'] ?? '' }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

          {{-- ==================== CONTACT ==================== --}}
          @elseif($section->section_key === 'contact')
            <x-homepage-field-pair :label="app()->getLocale() === 'ar' ? 'العنوان' : 'Title'" key="title" :c="$c" />
            <x-homepage-field-pair :label="app()->getLocale() === 'ar' ? 'نص المقدمة' : 'Introduction'" key="body" :c="$c" type="textarea" />

            <hr class="my-3">
            <h6 class="mb-3 text-muted">{{ app()->getLocale() === 'ar' ? 'بيانات التواصل' : 'Contact Information' }}</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                <input type="email" class="form-control" name="email" value="{{ $c['email'] ?? '' }}" dir="ltr">
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Phone Number' }}</label>
                <input type="text" class="form-control" name="phone" value="{{ $c['phone'] ?? '' }}" dir="ltr">
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالعربية' : 'Arabic Address' }}</label>
                <input type="text" class="form-control" name="address_ar" value="{{ $c['address_ar'] ?? '' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان بالإنجليزية' : 'English Address' }}</label>
                <input type="text" class="form-control" name="address_en" value="{{ $c['address_en'] ?? '' }}" dir="ltr">
              </div>
            </div>

          @endif

        </div>

        <div class="card-footer p-4 d-flex justify-content-between align-items-center gap-2" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
          <a href="{{ route('homepage.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
            <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i> {{ __('common.back') }}
          </a>
          <button type="submit" class="btn px-4 py-2 border-0" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff;">
            <i class="ti ti-device-floppy me-1"></i> {{ __('common.save_changes') }}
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
  const isAr = @json(app()->getLocale() === 'ar');
  function reindexItems(container) {
    container.querySelectorAll('[data-index]').forEach(function (item, newIdx) {
      item.dataset.index = newIdx;
      item.querySelectorAll('[name]').forEach(function (input) {
        input.name = input.name.replace(/items\[\d+\]/, 'items[' + newIdx + ']');
      });
      const label = item.querySelector('strong');
      if (label) {
        if (container.id === 'programsContainer') {
          label.textContent = (isAr ? 'برنامج ' : 'Program ') + (newIdx + 1);
        } else {
          label.textContent = (isAr ? 'خبر ' : 'News ') + (newIdx + 1);
        }
      }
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
      const progLabel = isAr ? 'برنامج ' : 'Program ';
      const html = `<div class="program-item card bg-light mb-3" data-index="${idx}">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="text-muted small">${progLabel} ${idx + 1}</strong>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item"><i class="ti ti-trash"></i></button>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">${isAr ? 'العنوان بالعربية' : 'Arabic Title'}</label><input type="text" class="form-control" name="items[${idx}][title_ar]"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'العنوان بالإنجليزية' : 'English Title'}</label><input type="text" class="form-control" name="items[${idx}][title_en]" dir="ltr"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'الوصف بالعربية' : 'Arabic Description'}</label><textarea class="form-control" name="items[${idx}][body_ar]" rows="2"></textarea></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'الوصف بالإنجليزية' : 'English Description'}</label><textarea class="form-control" name="items[${idx}][body_en]" rows="2" dir="ltr"></textarea></div>
            <div class="col-md-4"><label class="form-label">${isAr ? 'الأيقونة' : 'Icon'}</label><input type="text" class="form-control" name="items[${idx}][icon]" value="heart" dir="ltr" placeholder="e.g. home, heart"></div>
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
      const newsLabel = isAr ? 'خبر ' : 'News ';
      const html = `<div class="news-item card bg-light mb-3" data-index="${idx}">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="text-muted small">${newsLabel} ${idx + 1}</strong>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger remove-item"><i class="ti ti-trash"></i></button>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">${isAr ? 'التاريخ بالعربية' : 'Arabic Date'}</label><input type="text" class="form-control" name="items[${idx}][date_ar]" placeholder="مثال: أبريل ٢٠٢٥"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'التاريخ بالإنجليزية' : 'English Date'}</label><input type="text" class="form-control" name="items[${idx}][date_en]" dir="ltr" placeholder="April 2025"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'العنوان بالعربية' : 'Arabic Title'}</label><input type="text" class="form-control" name="items[${idx}][title_ar]"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'العنوان بالإنجليزية' : 'English Title'}</label><input type="text" class="form-control" name="items[${idx}][title_en]" dir="ltr"></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'الملخص بالعربية' : 'Arabic Summary'}</label><textarea class="form-control" name="items[${idx}][body_ar]" rows="2"></textarea></div>
            <div class="col-md-6"><label class="form-label">${isAr ? 'الملخص بالإنجليزية' : 'English Summary'}</label><textarea class="form-control" name="items[${idx}][body_en]" rows="2" dir="ltr"></textarea></div>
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
