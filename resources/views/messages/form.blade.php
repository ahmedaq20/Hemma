@extends('layouts.app')

@php($pageTitle = $replyTo ? 'رد على رسالة' : 'رسالة جديدة')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/app-email.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/katex.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/editor.css') }}" />
  <style>
    /* ── Vuexy-style compose card ── */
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

  {{-- ── نموذج الإنشاء — نمط Vuexy compose card ── --}}
  <div class="{{ $replyTo ? 'col-lg-8' : 'col-lg-9 col-xl-8 mx-auto' }}">
    <div class="card compose-card">

      {{-- رأس البطاقة --}}
      <div class="card-header d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('messages.index') }}" class="btn btn-icon btn-text-secondary rounded-pill" data-bs-toggle="tooltip" title="العودة للبريد">
            <i class="ti ti-arrow-right ti-md"></i>
          </a>
          <div>
            <h5 class="mb-0">{{ $replyTo ? 'رد على رسالة' : 'إنشاء رسالة جديدة' }}</h5>
            @if ($replyTo)
              <small class="text-muted">رد على: {{ $replyTo->subject }}</small>
            @endif
          </div>
        </div>
        @if ($users->isEmpty())
          <span class="badge bg-label-warning">
            <i class="ti ti-alert-triangle me-1"></i>لا يوجد مستلمون متاحون
          </span>
        @endif
      </div>

      {{-- نموذج بنمط Vuexy (بدون border على الحقول، الفصل بـ border-bottom بين الصفوف) --}}
      <div class="card-body">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" data-message-compose-form>
          @csrf
          @if ($replyTo)
            <input type="hidden" name="parent_id" value="{{ $replyTo->id }}">
          @endif

          {{-- إلى --}}
          <div class="compose-field-row">
            <label for="emailContacts">إلى:</label>
            <select class="select2-primary"
                    id="emailContacts"
                    name="recipient_ids[]"
                    multiple
                    required
                    data-placeholder="ابحث عن مستلم..."
                    style="width:100%">
              @foreach ($users as $user)
                <option value="{{ $user->id }}"
                        @selected(collect(old('recipient_ids', $replyTo ? [$replyTo->sender_id] : []))->contains($user->id))>
                  {{ $user->name }} — {{ $user->area?->name ?? 'بدون منطقة' }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- الموضوع --}}
          <div class="compose-field-row">
            <label for="compose-subject">الموضوع:</label>
            <input type="text"
                   class="form-control border-0 shadow-none"
                   id="compose-subject"
                   name="subject"
                   placeholder="موضوع الرسالة"
                   value="{{ old('subject', $replyTo ? 'رد: '.$replyTo->subject : '') }}"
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
                 value="{{ old('content', $replyTo ? "\n\n—\nالرسالة الأصلية:\n".strip_tags($replyTo->content) : '') }}">

          {{-- شريط الإجراءات --}}
          <div class="compose-actions-bar">
            <div class="d-flex align-items-center gap-2">
              <button type="submit"
                      class="btn btn-primary waves-effect waves-light"
                      @disabled($users->isEmpty())>
                <i class="ti ti-send me-2 scaleX-n1-rtl"></i>إرسال
              </button>

              {{-- زر المرفق --}}
              <label for="attachments-input"
                     class="btn btn-icon btn-text-secondary rounded-pill"
                     data-bs-toggle="tooltip" title="إضافة مرفق">
                <i class="ti ti-paperclip ti-md"></i>
              </label>
              <input type="file" name="attachments[]" id="attachments-input"
                     class="d-none" multiple
                     accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx,.xls,.xlsx,.txt" />
              <small id="attachments-label" class="text-muted"></small>
            </div>

            <a href="{{ route('messages.index') }}" class="btn btn-icon btn-text-secondary rounded-pill"
               data-bs-toggle="tooltip" title="تجاهل">
              <i class="ti ti-trash ti-md"></i>
            </a>
          </div>
        </form>
      </div>
    </div>

    {{-- تنبيه المرفقات --}}
    <small class="text-muted d-block mt-2 px-1">
      <i class="ti ti-info-circle me-1"></i>
      الأنواع المسموحة: PDF، صور، Word، Excel، TXT — بحد أقصى 5MB لكل ملف.
    </small>
  </div>

  {{-- ── الرسالة الأصلية (عند الرد) ── --}}
  @if ($replyTo)
    <div class="col-lg-4">
      <?php
        $origName   = $replyTo->sender?->name ?? 'م';
        $origLetter = mb_strtoupper(mb_substr($origName, 0, 1));
        $origColors = ['primary','success','info','warning','danger','secondary'];
        $origColor  = $origColors[crc32($origName) % count($origColors)];
      ?>
      <div class="card h-100">
        <div class="card-header border-bottom">
          <h6 class="card-title mb-0">
            <i class="ti ti-mail me-2"></i>الرسالة الأصلية
          </h6>
        </div>
        <div class="card-body d-flex flex-column gap-4">

          {{-- المرسل --}}
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-{{ $origColor }}">{{ $origLetter }}</span>
            </div>
            <div>
              <div class="text-heading fw-medium">{{ $replyTo->sender?->name ?? 'مستخدم' }}</div>
              <small class="text-muted">{{ $replyTo->sender?->email }}</small>
            </div>
          </div>

          {{-- الموضوع --}}
          <div>
            <div class="text-muted small mb-1">الموضوع</div>
            <div class="fw-medium">{{ $replyTo->subject }}</div>
          </div>

          {{-- التاريخ --}}
          <div>
            <div class="text-muted small mb-1">التاريخ</div>
            <div class="fw-medium">{{ $replyTo->created_at?->format('Y-m-d H:i') }}</div>
          </div>

          {{-- المحتوى --}}
          <div class="flex-grow-1">
            <div class="text-muted small mb-1">المحتوى</div>
            <div class="border rounded p-3 bg-lighter" style="max-height:200px;overflow-y:auto;">
              {{ \Illuminate\Support\Str::limit(strip_tags($replyTo->content), 350) }}
            </div>
          </div>

          <a href="{{ route('messages.show', $replyTo) }}" class="btn btn-sm btn-label-secondary">
            <i class="ti ti-external-link me-1"></i>فتح الرسالة الأصلية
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
    // تفعيل Select2 على حقل المستلمين بنمط Vuexy
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof $.fn.select2 !== 'undefined') {
        $('#emailContacts').select2({
          placeholder: 'ابحث عن مستلم...',
          allowClear: true,
          dir: 'rtl',
        });
      }

      // عرض أسماء الملفات المرفقة
      const attachInput = document.getElementById('attachments-input');
      const attachLabel = document.getElementById('attachments-label');
      if (attachInput && attachLabel) {
        attachInput.addEventListener('change', function () {
          const count = this.files.length;
          attachLabel.textContent = count > 0
            ? `${count} ملف${count > 1 ? ' مرفق' : ' مرفق'}`
            : '';
        });
      }
    });
  </script>
@endpush
