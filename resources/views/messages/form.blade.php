@extends('layouts.app')

@php($pageTitle = $replyTo ? (app()->getLocale() === 'ar' ? 'رد على رسالة' : 'Reply to Message') : (app()->getLocale() === 'ar' ? 'رسالة جديدة' : 'New Message'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/app-email.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/katex.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/editor.css') }}" />
  <style>
    .compose-card .card-body { padding: 0; }

    .compose-field-row {
      display: flex;
      align-items: center;
      padding: .75rem 1.5rem;
      border-bottom: 1px solid var(--bs-border-color);
      gap: .75rem;
    }
    .compose-field-row label {
      min-width: 80px;
      font-weight: 500;
      color: var(--bs-secondary-color);
      margin-bottom: 0;
      flex-shrink: 0;
    }
    .compose-field-row .form-control,
    .compose-field-row .select2-container {
      border: 0 !important;
      box-shadow: none !important;
      flex-grow: 1;
    }
    .compose-field-row .select2-container--default .select2-selection--multiple {
      border: 0;
      background: transparent;
      padding-inline-start: 0;
    }

    .compose-editor-toolbar {
      padding: .5rem 1.5rem;
      border-bottom: 1px solid var(--bs-border-color);
    }
    .compose-editor .ql-container {
      border: 0;
      min-height: 220px;
      font-size: 1rem;
    }
    .compose-editor .ql-editor { padding: 1rem 1.5rem; }

    .compose-actions-bar {
      padding: .75rem 1.5rem;
      border-top: 1px solid var(--bs-border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }
  </style>
@endpush

@section('content')
<div class="row g-6">

  {{-- ── نموذج الإنشاء ── --}}
  <div class="{{ $replyTo ? 'col-lg-8' : 'col-lg-9 col-xl-8 mx-auto' }}">
    <div class="card compose-card">

      {{-- رأس البطاقة --}}
      <div class="card-header d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('messages.index') }}" class="btn btn-icon btn-text-secondary rounded-pill" data-bs-toggle="tooltip" title="{{ __('common.back') }}">
            <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} ti-md"></i>
          </a>
          <div>
            <h5 class="mb-0">{{ $replyTo ? (app()->getLocale() === 'ar' ? 'رد على رسالة' : 'Reply to Message') : (app()->getLocale() === 'ar' ? 'إنشاء رسالة جديدة' : 'Compose Message') }}</h5>
            @if ($replyTo)
              <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'رد على' : 'Replying to' }}: {{ $replyTo->subject }}</small>
            @endif
          </div>
        </div>
        @if ($users->isEmpty())
          <span class="badge bg-label-warning">
            <i class="ti ti-alert-triangle me-1"></i>{{ app()->getLocale() === 'ar' ? 'لا يوجد مستلمون متاحون' : 'No available recipients' }}
          </span>
        @endif
      </div>

      <div class="card-body">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" data-message-compose-form>
          @csrf
          @if ($replyTo)
            <input type="hidden" name="parent_id" value="{{ $replyTo->id }}">
          @endif

          {{-- إلى --}}
          <div class="compose-field-row">
            <label for="emailContacts">{{ app()->getLocale() === 'ar' ? 'إلى:' : 'To:' }}</label>
            <select class="select2-primary"
                    id="emailContacts"
                    name="recipient_ids[]"
                    multiple
                    required
                    data-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن مستلم...' : 'Search recipient...' }}"
                    style="width:100%">
              @foreach ($users as $user)
                <option value="{{ $user->id }}"
                        @selected(collect(old('recipient_ids', $replyTo ? [$replyTo->sender_id] : []))->contains($user->id))>
                  {{ $user->name }} — {{ $user->area?->name ?? (app()->getLocale() === 'ar' ? 'بدون منطقة' : 'No Area') }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- الموضوع --}}
          <div class="compose-field-row">
            <label for="compose-subject">{{ app()->getLocale() === 'ar' ? 'الموضوع:' : 'Subject:' }}</label>
            <input type="text"
                   class="form-control border-0 shadow-none"
                   id="compose-subject"
                   name="subject"
                   placeholder="{{ app()->getLocale() === 'ar' ? 'موضوع الرسالة' : 'Message subject' }}"
                   value="{{ old('subject', $replyTo ? (app()->getLocale() === 'ar' ? 'رد: '.$replyTo->subject : 'Re: '.$replyTo->subject) : '') }}"
                   required />
          </div>

          {{-- شريط أدوات المحرر --}}
          <div class="compose-editor-toolbar email-editor-toolbar">
            <span class="ql-formats">
              <button class="ql-bold"></button>
              <button class="ql-italic"></button>
              <button class="ql-underline"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-list" value="ordered"></button>
              <button class="ql-list" value="bullet"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-link"></button>
              <button class="ql-blockquote"></button>
            </span>
          </div>

          {{-- منطقة الكتابة --}}
          <div class="compose-editor email-editor"></div>
          <input type="hidden" name="content"
                 value="{{ old('content', $replyTo ? (app()->getLocale() === 'ar' ? "\n\n—\nالرسالة الأصلية:\n".strip_tags($replyTo->content) : "\n\n—\nOriginal Message:\n".strip_tags($replyTo->content)) : '') }}">

          {{-- شريط الإجراءات --}}
          <div class="compose-actions-bar">
            <div class="d-flex align-items-center gap-2">
              <button type="submit"
                      class="btn btn-primary waves-effect waves-light"
                      @disabled($users->isEmpty())>
                <i class="ti ti-send me-2 scaleX-n1-rtl"></i>{{ app()->getLocale() === 'ar' ? 'إرسال' : 'Send' }}
              </button>

              {{-- زر المرفق --}}
              <label for="attachments-input"
                     class="btn btn-icon btn-text-secondary rounded-pill"
                     data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'إضافة مرفق' : 'Attach file' }}">
                <i class="ti ti-paperclip ti-md"></i>
              </label>
              <input type="file" name="attachments[]" id="attachments-input"
                     class="d-none" multiple
                     accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx,.xls,.xlsx,.txt" />
              <small id="attachments-label" class="text-muted"></small>
            </div>

            <a href="{{ route('messages.index') }}" class="btn btn-icon btn-text-secondary rounded-pill"
               data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'تجاهل' : 'Discard' }}">
              <i class="ti ti-trash ti-md"></i>
            </a>
          </div>
        </form>
      </div>
    </div>

    {{-- تنبيه المرفقات --}}
    <small class="text-muted d-block mt-2 px-1">
      <i class="ti ti-info-circle me-1"></i>
      {{ app()->getLocale() === 'ar' ? 'الأنواع المسموحة: PDF، صور، Word، Excel، TXT — بحد أقصى 5MB لكل ملف.' : 'Allowed types: PDF, Images, Word, Excel, TXT — max 5MB per file.' }}
    </small>
  </div>

  {{-- ── الرسالة الأصلية (عند الرد) ── --}}
  @if ($replyTo)
    <div class="col-lg-4">
      <?php
        $origName   = $replyTo->sender?->name ?? 'U';
        $origLetter = mb_strtoupper(mb_substr($origName, 0, 1));
        $origColors = ['primary','success','info','warning','danger','secondary'];
        $origColor  = $origColors[crc32($origName) % count($origColors)];
      ?>
      <div class="card h-100">
        <div class="card-header border-bottom">
          <h6 class="card-title mb-0">
            <i class="ti ti-mail me-2"></i>{{ app()->getLocale() === 'ar' ? 'الرسالة الأصلية' : 'Original Message' }}
          </h6>
        </div>
        <div class="card-body d-flex flex-column gap-4">

          {{-- المرسل --}}
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-{{ $origColor }}">{{ $origLetter }}</span>
            </div>
            <div>
              <div class="text-heading fw-medium">{{ $replyTo->sender?->name ?? (app()->getLocale() === 'ar' ? 'مستخدم' : 'User') }}</div>
              <small class="text-muted">{{ $replyTo->sender?->email }}</small>
            </div>
          </div>

          {{-- الموضوع --}}
          <div>
            <div class="text-muted small mb-1">{{ app()->getLocale() === 'ar' ? 'الموضوع' : 'Subject' }}</div>
            <div class="fw-medium">{{ $replyTo->subject }}</div>
          </div>

          {{-- التاريخ --}}
          <div>
            <div class="text-muted small mb-1">{{ __('common.date') }}</div>
            <div class="fw-medium" dir="ltr">{{ $replyTo->created_at?->format('Y-m-d H:i') }}</div>
          </div>

          {{-- المحتوى --}}
          <div class="flex-grow-1">
            <div class="text-muted small mb-1">{{ app()->getLocale() === 'ar' ? 'المحتوى' : 'Content' }}</div>
            <div class="border rounded p-3 bg-lighter" style="max-height:200px;overflow-y:auto;">
              {{ \Illuminate\Support\Str::limit(strip_tags($replyTo->content), 350) }}
            </div>
          </div>

          <a href="{{ route('messages.show', $replyTo) }}" class="btn btn-sm btn-label-secondary">
            <i class="ti ti-external-link me-1"></i>{{ app()->getLocale() === 'ar' ? 'فتح الرسالة الأصلية' : 'Open Original Message' }}
          </a>
        </div>
      </div>
    </div>
  @endif

</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
  <script src="{{ asset('assets/js/messages.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const isAr = @json(app()->getLocale() === 'ar');
      if (typeof $.fn.select2 !== 'undefined') {
        $('#emailContacts').select2({
          placeholder: isAr ? 'ابحث عن مستلم...' : 'Search recipient...',
          allowClear: true,
          dir: isAr ? 'rtl' : 'ltr',
        });
      }

      const attachInput = document.getElementById('attachments-input');
      const attachLabel = document.getElementById('attachments-label');
      if (attachInput && attachLabel) {
        attachInput.addEventListener('change', function () {
          const count = this.files.length;
          attachLabel.textContent = count > 0
            ? (isAr ? `${count} ملف مرفق` : `${count} attached file(s)`)
            : '';
        });
      }
    });
  </script>
@endpush
