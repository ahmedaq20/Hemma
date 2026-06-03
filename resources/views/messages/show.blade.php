@extends('layouts.app')

@php($pageTitle = 'عرض الرسالة')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/app-email.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/katex.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/editor.css') }}" />
  <style>
    .message-show-page .app-email-view {
      position: relative;
      right: auto;
      width: 100%;
      height: auto;
      z-index: 1;
    }

    .message-show-page .app-email-view .app-email-view-content {
      height: auto;
      overflow: visible;
    }
  </style>
@endpush

@section('content')
<div class="app-email card message-show-page">
  <div class="border-0">
    <div class="row g-0">
      <div class="col app-email-view show flex-grow-1 bg-lighter">
        <div class="card shadow-none border-0 rounded-0 app-email-view-header p-5 pt-md-4 py-2">
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center overflow-hidden">
              <a href="{{ route('messages.index') }}" class="ms-sm-2 me-4 text-muted">
                <i class="ti ti-chevron-right ti-md"></i>
              </a>
              <h6 class="text-truncate mb-0 me-2 fw-normal">{{ $message->subject }}</h6>
              <span class="badge bg-label-{{ $message->parent_id ? 'warning' : 'primary' }} rounded-pill">
                {{ $message->parent_id ? 'رد' : 'رسالة' }}
              </span>
            </div>
            <div class="d-flex align-items-center">
              @if ($canReply)
                <a href="{{ route('messages.create', ['reply_to' => $message->id]) }}" class="btn btn-icon btn-text-secondary rounded-pill p-0 me-1" data-bs-toggle="tooltip" title="رد">
                  <i class="ti ti-corner-up-left ti-md"></i>
                </a>
              @endif
              @if ($canDelete)
                <form action="{{ route('messages.destroy', $message) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-icon btn-text-secondary rounded-pill p-0" data-bs-toggle="tooltip" title="حذف" data-confirm="سيتم حذف الرسالة من قائمتك فقط. هل تريد المتابعة؟" data-confirm-title="حذف الرسالة" data-confirm-type="danger" data-confirm-btn="نعم، حذف">
                    <i class="ti ti-trash ti-md"></i>
                  </button>
                </form>
              @endif
            </div>
          </div>
          <hr class="app-email-view-hr mx-n5 mb-2" />
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
              <span class="btn btn-icon btn-text-secondary rounded-pill me-1">
                <i class="ti ti-mail-opened ti-md"></i>
              </span>
              <span class="btn btn-icon btn-text-secondary rounded-pill me-1">
                <i class="ti ti-tag ti-md"></i>
              </span>
            </div>
            <small class="text-muted">{{ $message->created_at?->format('Y-m-d H:i') }}</small>
          </div>
        </div>
        <hr class="m-0" />

        <div class="app-email-view-content py-4">
          @if ($message->parent)
            <?php
              $ppName   = $message->parent->sender?->name ?? 'م';
              $ppLetter = mb_strtoupper(mb_substr($ppName, 0, 1));
              $ppColors = ['primary','success','info','warning','danger','secondary'];
              $ppColor  = $ppColors[crc32($ppName) % count($ppColors)];
            ?>
            <div class="card email-card-prev mx-sm-6 mx-3 mb-4">
              <div class="card-header d-flex justify-content-between align-items-center flex-wrap border-bottom">
                <div class="d-flex align-items-center mb-sm-0 mb-3">
                  <div class="avatar flex-shrink-0 me-4">
                    <span class="avatar-initial rounded-circle bg-label-{{ $ppColor }}">{{ $ppLetter }}</span>
                  </div>
                  <div class="flex-grow-1 ms-1">
                    <h6 class="m-0 fw-normal">{{ $message->parent->sender?->name ?? 'مستخدم' }}</h6>
                    <small class="text-body">{{ $message->parent->sender?->email }}</small>
                  </div>
                </div>
                <p class="mb-0 me-1 text-muted">{{ $message->parent->created_at?->format('Y-m-d H:i') }}</p>
              </div>
              <div class="card-body pt-5">
                <p class="fw-medium">الرسالة السابقة</p>
                <div>{!! \App\Support\HtmlSanitizer::clean($message->parent->content) !!}</div>
              </div>
            </div>
          @endif

          <?php
            $msName   = $message->sender?->name ?? 'م';
            $msLetter = mb_strtoupper(mb_substr($msName, 0, 1));
            $msColors = ['primary','success','info','warning','danger','secondary'];
            $msColor  = $msColors[crc32($msName) % count($msColors)];
          ?>
          <div class="card email-card-last mx-sm-6 mx-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap border-bottom">
              <div class="d-flex align-items-center mb-sm-0 mb-3">
                <div class="avatar flex-shrink-0 me-4">
                  <span class="avatar-initial rounded-circle bg-label-{{ $msColor }}">{{ $msLetter }}</span>
                </div>
                <div class="flex-grow-1 ms-1">
                  <h6 class="m-0 fw-normal">{{ $message->sender?->name ?? 'مستخدم' }}</h6>
                  <small class="text-body">{{ $message->sender?->email }}</small>
                </div>
              </div>
              <div class="d-flex align-items-center">
                <p class="mb-0 me-4 text-muted">{{ $message->created_at?->format('Y-m-d H:i') }}</p>
                @if ($message->attachments->isNotEmpty())
                  <span class="btn btn-icon btn-text-secondary rounded-pill" data-bs-toggle="tooltip" title="يوجد مرفقات">
                    <i class="ti ti-paperclip ti-md"></i>
                  </span>
                @endif
              </div>
            </div>
            <div class="card-body pt-5">
              <p class="fw-medium">نص الرسالة</p>
              <div>{!! \App\Support\HtmlSanitizer::clean($message->content) !!}</div>

              @if ($message->attachments->isNotEmpty())
                <hr />
                <p class="text-muted mb-2">المرفقات</p>
                @foreach ($message->attachments as $attachment)
                  <a href="{{ route('messages.attachments.download', $attachment) }}" class="d-inline-flex align-items-center text-body me-4 mb-2">
                    <i class="ti ti-file me-2"></i>
                    <span>{{ $attachment->original_name }}</span>
                    <small class="text-muted ms-2">({{ number_format($attachment->size / 1024, 1) }} KB)</small>
                  </a>
                @endforeach
              @endif
            </div>
          </div>

          @if ($canReply)
            <div class="email-reply card mt-4 mx-sm-6 mx-3 mb-4" id="reply-box">
              <h6 class="card-header border-0 fw-normal pb-4">رد على {{ $message->sender?->name ?? 'المرسل' }}</h6>
              <div class="card-body pt-0 ps-3">
                <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data" data-message-compose-form>
                  @csrf
                  <input type="hidden" name="parent_id" value="{{ $message->id }}">
                  <input type="hidden" name="return_message_id" value="{{ $message->id }}">
                  @foreach ($replyRecipientIds as $recipientId)
                    <input type="hidden" name="recipient_ids[]" value="{{ $recipientId }}">
                  @endforeach
                  <input type="hidden" name="subject" value="{{ 'رد: '.$message->subject }}">

                  <div class="d-flex justify-content-start">
                    <div class="email-editor-toolbar email-reply-toolbar border-0 w-100 ps-0 pb-4">
                      <span class="ql-formats me-0">
                        <button class="ql-bold"></button>
                        <button class="ql-italic"></button>
                        <button class="ql-underline"></button>
                        <button class="ql-list" value="ordered"></button>
                        <button class="ql-list" value="bullet"></button>
                        <button class="ql-link"></button>
                      </span>
                    </div>
                  </div>

                  <div class="email-editor email-reply-editor"></div>
                  <input type="hidden" name="content" value="">

                  <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="cursor-pointer btn btn-text-secondary text-secondary me-4 p-0">
                      <i class="ti ti-paperclip ti-16px text-heading me-2"></i>
                      <span class="align-middle">مرفقات</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <input type="file" class="form-control form-control-sm" name="attachments[]" multiple style="max-width: 220px;">
                      <button class="btn btn-primary">
                        <span class="align-middle">إرسال</span>
                        <i class="ti ti-send ti-16px ms-2 scaleX-n1-rtl"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
  <script src="{{ asset('assets/js/messages.js') }}"></script>
@endpush
