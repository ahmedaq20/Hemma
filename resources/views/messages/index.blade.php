@extends('layouts.app')

@php($pageTitle = __('sidebar.messages'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/app-email.css') }}" />
  <style>
    .message-index-page .email-list-item.active {
      background-color: rgba(var(--bs-primary-rgb), 0.08);
      border-inline-start: 3px solid var(--bs-primary);
    }
    .message-index-page.card {
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.9);
        overflow: hidden;
    }
    .email-filter-folders li {
        border-radius: 8px;
        margin: 0 10px;
        padding: 6px 12px;
        transition: all 0.2s ease;
    }
    .email-filter-folders li.active {
        background-color: rgba(68, 126, 242, 0.1) !important;
        border: none !important;
    }
    .email-filter-folders li.active a, .email-filter-folders li.active i {
        color: #447ef2 !important;
        font-weight: 600;
    }
    .email-filter-folders li:hover:not(.active) {
        background-color: #f8fafc;
    }
    .app-email-search-wrapper {
        background-color: #f8fafc;
        border-radius: 8px;
        padding: 4px 10px;
        border: 1px solid #e2e8f0;
    }
    .app-email-search-wrapper input {
        background-color: transparent !important;
    }
    .app-email-search-wrapper input:focus {
        background-color: transparent !important;
        box-shadow: none;
    }
  </style>
@endpush

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.messages') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة كافة الرسائل الواردة والصادرة والتواصل الداخلي للنظام.' : 'Manage internal communication, incoming, outgoing, and broadcast messages.' }}
    </p>
  </div>
</div>

<div class="app-email card message-index-page luxury-corp-card">
  <div class="row g-0">
    <div class="col app-email-sidebar border-end flex-grow-0" id="app-email-sidebar">
      <div class="btn-compost-wrapper d-grid">
        @if ($canCompose)
          <a href="{{ route('messages.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); height: 2.8rem;">
            <i class="ti ti-pencil fs-5"></i>{{ app()->getLocale() === 'ar' ? 'رسالة جديدة' : 'Compose' }}
          </a>
        @else
          <button type="button" class="btn btn-label-secondary" style="border-radius: 8px; font-weight: 600; height: 2.8rem;" disabled>
            {{ app()->getLocale() === 'ar' ? 'لا تملك صلاحية الإرسال' : 'No compose permissions' }}
          </button>
        @endif
      </div>

      <div class="email-filters pt-4 pb-2">
        <ul class="email-filter-folders list-unstyled">
          <li class="{{ $folder === 'inbox' ? 'active' : '' }} d-flex justify-content-between align-items-center mb-1">
            <a href="{{ route('messages.index', ['folder' => 'inbox']) }}" class="d-flex flex-wrap align-items-center">
              <i class="ti ti-mail"></i>
              <span class="align-middle ms-2">{{ app()->getLocale() === 'ar' ? 'الوارد' : 'Inbox' }}</span>
            </a>
            <div class="badge bg-label-primary rounded-pill">{{ $inboxCount }}</div>
          </li>
          <li class="{{ $folder === 'sent' ? 'active' : '' }} d-flex justify-content-between align-items-center mb-1">
            <a href="{{ route('messages.index', ['folder' => 'sent']) }}" class="d-flex flex-wrap align-items-center">
              <i class="ti ti-send"></i>
              <span class="align-middle ms-2">{{ app()->getLocale() === 'ar' ? 'الصادر' : 'Sent' }}</span>
            </a>
            <div class="badge bg-label-secondary rounded-pill">{{ $sentCount }}</div>
          </li>
          <li class="d-flex justify-content-between align-items-center mb-1">
            <a href="javascript:void(0);" class="d-flex flex-wrap align-items-center text-muted">
              <i class="ti ti-mail-opened"></i>
              <span class="align-middle ms-2">{{ app()->getLocale() === 'ar' ? 'غير المقروء' : 'Unread' }}</span>
            </a>
            <div class="badge bg-label-warning rounded-pill">{{ $unreadCount }}</div>
          </li>
        </ul>
      </div>
    </div>

    <div class="col app-emails-list">
      <div class="card shadow-none border-0 rounded-0">
        <div class="card-body emails-list-header p-3 py-2">
          <div class="d-flex justify-content-between align-items-center px-3 mt-2">
            <div class="d-flex align-items-center w-100">
              <i class="ti ti-menu-2 ti-lg cursor-pointer d-block d-lg-none me-4 mb-4" data-email-sidebar-toggle></i>
              <div class="mb-4 w-100">
                <div class="input-group input-group-merge shadow-none app-email-search-wrapper">
                  <span class="input-group-text border-0 ps-0 py-0 bg-transparent" id="email-search"><i class="ti ti-search ti-md text-muted"></i></span>
                  <input
                    type="text"
                    class="form-control email-search-input border-0 py-0"
                    placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في الرسائل' : 'Search mail...' }}"
                    aria-label="{{ app()->getLocale() === 'ar' ? 'ابحث في الرسائل' : 'Search mail...' }}"
                    aria-describedby="email-search" />
                </div>
              </div>
            </div>
          </div>
          <hr class="mx-n3 emails-list-header-hr mb-2" />

          <div class="d-flex justify-content-between align-items-center ps-1">
            <div class="d-flex align-items-center">
              <div class="form-check mb-0 ms-2">
                <input class="form-check-input" type="checkbox" id="email-select-all" />
                <label class="form-check-label" for="email-select-all"></label>
              </div>
              <span class="btn btn-icon btn-text-secondary rounded-pill me-1"><i class="ti ti-trash ti-md" style="color: #ea5455;"></i></span>
              <span class="btn btn-icon btn-text-secondary rounded-pill me-1"><i class="ti ti-mail-opened ti-md" style="color: #447ef2;"></i></span>
            </div>
            <div class="d-flex align-items-center">
              <a href="{{ route('messages.index', ['folder' => $folder]) }}" class="btn btn-icon btn-text-secondary rounded-pill me-1">
                <i class="ti ti-refresh ti-md scaleX-n1-rtl"></i>
              </a>
              @if ($canCompose)
                <a href="{{ route('messages.create') }}" class="btn btn-sm" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25);">{{ app()->getLocale() === 'ar' ? 'رسالة جديدة' : 'Compose' }}</a>
              @endif
            </div>
          </div>
        </div>

        <hr class="container-m-nx m-0" />

        <div class="email-list pt-0">
          <ul class="list-unstyled m-0">
            @forelse ($messages as $message)
              @php($recipientMeta = $message->recipients->first())
              @php($isUnread = $folder === 'inbox' && $recipientMeta && $recipientMeta->read_at === null)
              @php($isActive = $selectedMessage && $selectedMessage->id === $message->id)
              <li class="email-list-item {{ $isUnread ? '' : 'email-marked-read' }} d-flex align-items-center {{ $isActive ? 'active' : '' }}" data-open-message-view>
                <div class="d-flex align-items-center w-100">
                  <div class="form-check mb-0 ms-2">
                    <input class="email-list-item-input form-check-input" type="checkbox" id="email-{{ $message->id }}" />
                    <label class="form-check-label" for="email-{{ $message->id }}"></label>
                  </div>
                  <span class="ms-sm-3 me-4 d-sm-inline-block d-none"><i class="email-list-item-bookmark ti ti-star ti-md cursor-pointer"></i></span>
                  <?php
                    $avatarName   = $folder === 'sent'
                        ? ($message->recipientUsers->first()?->name ?? 'U')
                        : ($message->sender?->name ?? 'U');
                    $avatarLetter = mb_strtoupper(mb_substr($avatarName, 0, 1));
                    $avatarColors = ['primary','success','info','warning','danger','secondary'];
                    $avatarColor  = $avatarColors[crc32($avatarName) % count($avatarColors)];
                  ?>
                  <div class="avatar avatar-sm d-block flex-shrink-0 me-sm-2 me-0">
                    <span class="avatar-initial rounded-circle bg-label-{{ $avatarColor }}"
                          style="font-size:.8rem;">{{ $avatarLetter }}</span>
                  </div>

                  <a href="{{ route('messages.index', ['folder' => $folder, 'message_id' => $message->id]) }}" class="email-list-item-content ms-2 ms-sm-0 me-2 text-reset text-decoration-none flex-grow-1 overflow-hidden">
                    <span class="email-list-item-username me-2 text-heading">
                      {{ $folder === 'sent' ? (app()->getLocale() === 'ar' ? 'إلى: ' : 'To: ').$message->recipientUsers->pluck('name')->implode('، ') : ($message->sender?->name ?? (app()->getLocale() === 'ar' ? 'مستخدم' : 'User')) }}
                    </span>
                    <small class="email-list-item-subject d-xl-inline-block d-block">
                      {{ \Illuminate\Support\Str::limit(strip_tags($message->subject.' - '.$message->content), 90) }}
                    </small>
                  </a>

                  <div class="email-list-item-meta ms-auto d-flex align-items-center">
                    @if ($message->attachments->isNotEmpty())
                      <span class="email-list-item-attachment ti ti-paperclip ti-md cursor-pointer me-2 float-end float-sm-none"></span>
                    @endif
                    @if ($isUnread)
                      <span class="email-list-item-label badge badge-dot bg-warning d-none d-md-inline-block me-2"></span>
                    @endif
                    <small class="email-list-item-time text-muted" dir="ltr">{{ $message->created_at?->format('Y-m-d H:i') }}</small>
                    <ul class="list-inline email-list-item-actions">
                      <li class="list-inline-item">
                        <a href="{{ route('messages.show', $message) }}" class="btn btn-icon btn-text-secondary rounded-pill" data-bs-toggle="tooltip" title="{{ app()->getLocale() === 'ar' ? 'فتح' : 'View' }}">
                          <i class="ti ti-eye ti-md"></i>
                        </a>
                      </li>
                      @if ($canDelete)
                        <li class="list-inline-item">
                          <form action="{{ route('messages.destroy', $message) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-icon btn-text-secondary rounded-pill" type="submit" data-bs-toggle="tooltip" title="{{ __('common.delete') }}" data-confirm="{{ app()->getLocale() === 'ar' ? 'سيتم حذف الرسالة من قائمتك فقط. هل تريد المتابعة؟' : 'This will remove message from your view. Continue?' }}" data-confirm-title="{{ app()->getLocale() === 'ar' ? 'حذف الرسالة' : 'Delete Message' }}" data-confirm-type="danger" data-confirm-btn="{{ app()->getLocale() === 'ar' ? 'نعم، حذف' : 'Yes, Delete' }}">
                              <i class="ti ti-trash ti-md"></i>
                            </button>
                          </form>
                        </li>
                      @endif
                    </ul>
                  </div>
                </div>
              </li>
            @empty
              <li class="email-list-empty text-center py-8">
                <div class="d-flex flex-column align-items-center gap-3 text-muted py-4">
                  <span class="avatar avatar-lg">
                    <span class="avatar-initial rounded-circle bg-label-secondary">
                      <i class="ti ti-mail-off ti-xl"></i>
                    </span>
                  </span>
                  <div>
                    <p class="mb-1 fw-medium">{{ $folder === 'sent' ? (app()->getLocale() === 'ar' ? 'لا توجد رسائل صادرة' : 'No sent messages') : (app()->getLocale() === 'ar' ? 'صندوق الوارد فارغ' : 'Inbox is empty') }}</p>
                    <small>{{ $folder === 'inbox' ? (app()->getLocale() === 'ar' ? 'ستظهر الرسائل الجديدة هنا فور وصولها.' : 'Incoming messages will appear here.') : (app()->getLocale() === 'ar' ? 'الرسائل التي أرسلتها ستظهر هنا.' : 'Messages you send will appear here.') }}</small>
                  </div>
                  @if ($canCompose && $folder === 'inbox')
                    <a href="{{ route('messages.create') }}" class="btn d-flex align-items-center justify-content-center gap-2 mt-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
                      <i class="ti ti-pencil fs-5"></i>{{ app()->getLocale() === 'ar' ? 'ابدأ بإرسال رسالة' : 'Send a Message' }}
                    </a>
                  @endif
                </div>
              </li>
            @endforelse
          </ul>
        </div>
      </div>
      <div class="app-overlay"></div>
    </div>

    <div class="col app-email-view {{ $selectedMessage ? 'show' : '' }} flex-grow-0 bg-lighter" id="app-email-view">
      @if ($selectedMessage)
        <div class="card shadow-none border-0 rounded-0 app-email-view-header p-5 pt-md-4 py-2">
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center overflow-hidden">
              <span class="ms-sm-2 me-4"><i class="ti ti-chevron-left ti-md cursor-pointer d-lg-none" data-email-sidebar-toggle></i></span>
              <h6 class="text-truncate mb-0 me-2 fw-normal">{{ $selectedMessage->subject }}</h6>
              <span class="badge bg-label-{{ $selectedMessage->parent_id ? 'warning' : 'primary' }} rounded-pill">{{ $selectedMessage->parent_id ? (app()->getLocale() === 'ar' ? 'رد' : 'Reply') : (app()->getLocale() === 'ar' ? 'رسالة' : 'Message') }}</span>
            </div>
            <div class="d-flex align-items-center">
              @if ($canReply)
                <a href="{{ route('messages.create', ['reply_to' => $selectedMessage->id]) }}" class="btn btn-icon p-0 me-2 text-muted" title="{{ app()->getLocale() === 'ar' ? 'رد' : 'Reply' }}"><i class="ti ti-corner-up-left ti-md"></i></a>
              @endif
              <a href="{{ route('messages.show', $selectedMessage) }}" class="btn btn-icon p-0 text-muted" title="{{ app()->getLocale() === 'ar' ? 'تكبير' : 'Open' }}"><i class="ti ti-arrows-maximize ti-md"></i></a>
            </div>
          </div>
          <hr class="app-email-view-hr mx-n5 mb-2" />
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
              @if ($canDelete)
                <form action="{{ route('messages.destroy', $selectedMessage) }}" method="POST" class="d-inline me-1">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-icon btn-text-secondary rounded-pill p-0" type="submit" data-confirm="{{ app()->getLocale() === 'ar' ? 'سيتم حذف الرسالة من قائمتك فقط. هل تريد المتابعة؟' : 'Delete message from your view?' }}" data-confirm-title="{{ app()->getLocale() === 'ar' ? 'حذف الرسالة' : 'Delete Message' }}" data-confirm-type="danger" data-confirm-btn="{{ app()->getLocale() === 'ar' ? 'نعم، حذف' : 'Yes, Delete' }}"><i class="ti ti-trash ti-md"></i></button>
                </form>
              @endif
              <span class="btn btn-icon btn-text-secondary rounded-pill p-0 me-1"><i class="ti ti-mail-opened ti-md"></i></span>
            </div>
            <small class="text-muted" dir="ltr">{{ $selectedMessage->created_at?->format('Y-m-d H:i') }}</small>
          </div>
        </div>
        <hr class="m-0" />

        <div class="app-email-view-content py-4">
          @if ($selectedMessage->parent)
            <?php
              $pName   = $selectedMessage->parent->sender?->name ?? 'U';
              $pLetter = mb_strtoupper(mb_substr($pName, 0, 1));
              $pColors = ['primary','success','info','warning','danger','secondary'];
              $pColor  = $pColors[crc32($pName) % count($pColors)];
            ?>
            <div class="card email-card-prev mx-sm-6 mx-3 mb-4">
              <div class="card-header d-flex justify-content-between align-items-center flex-wrap border-bottom">
                <div class="d-flex align-items-center mb-sm-0 mb-3">
                  <div class="avatar flex-shrink-0 me-4">
                    <span class="avatar-initial rounded-circle bg-label-{{ $pColor }}">{{ $pLetter }}</span>
                  </div>
                  <div class="flex-grow-1 ms-1">
                    <h6 class="m-0 fw-normal">{{ $selectedMessage->parent->sender?->name ?? (app()->getLocale() === 'ar' ? 'مستخدم' : 'User') }}</h6>
                    <small class="text-body">{{ $selectedMessage->parent->sender?->email }}</small>
                  </div>
                </div>
                <p class="mb-0 me-4 text-muted" dir="ltr">{{ $selectedMessage->parent->created_at?->format('Y-m-d H:i') }}</p>
              </div>
              <div class="card-body pt-5">
                <div>{!! \App\Support\HtmlSanitizer::clean($selectedMessage->parent->content) !!}</div>
              </div>
            </div>
          @endif

          <?php
            $sName   = $selectedMessage->sender?->name ?? 'U';
            $sLetter = mb_strtoupper(mb_substr($sName, 0, 1));
            $sColors = ['primary','success','info','warning','danger','secondary'];
            $sColor  = $sColors[crc32($sName) % count($sColors)];
          ?>
          <div class="card email-card-last mx-sm-6 mx-3 mt-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap border-bottom">
              <div class="d-flex align-items-center mb-sm-0 mb-3">
                <div class="avatar flex-shrink-0 me-4">
                  <span class="avatar-initial rounded-circle bg-label-{{ $sColor }}">{{ $sLetter }}</span>
                </div>
                <div class="flex-grow-1 ms-1">
                  <h6 class="m-0 fw-normal">{{ $selectedMessage->sender?->name ?? (app()->getLocale() === 'ar' ? 'مستخدم' : 'User') }}</h6>
                  <small class="text-body">{{ $selectedMessage->sender?->email }}</small>
                </div>
              </div>
              <div class="d-flex align-items-center">
                <p class="mb-0 me-4 text-muted" dir="ltr">{{ $selectedMessage->created_at?->format('Y-m-d H:i') }}</p>
                @if ($selectedMessage->attachments->isNotEmpty())
                  <span class="btn btn-icon btn-text-secondary rounded-pill"><i class="ti ti-paperclip ti-md"></i></span>
                @endif
              </div>
            </div>
            <div class="card-body pt-5">
              <div>{!! \App\Support\HtmlSanitizer::clean($selectedMessage->content) !!}</div>
              @if ($selectedMessage->attachments->isNotEmpty())
                <hr />
                <p class="text-muted mb-2">{{ app()->getLocale() === 'ar' ? 'المرفقات' : 'Attachments' }}</p>
                @foreach ($selectedMessage->attachments as $attachment)
                  <div class="cursor-pointer mb-2">
                    <a href="{{ route('messages.attachments.download', $attachment) }}" class="text-body text-decoration-none">
                      <i class="ti ti-file"></i>
                      <span class="align-middle ms-1">{{ $attachment->original_name }}</span>
                    </a>
                  </div>
                @endforeach
              @endif
            </div>
          </div>

          @if ($canInlineReply)
            <div class="email-reply card mt-4 mx-sm-6 mx-3 mb-4">
              <h6 class="card-header border-0 fw-normal pb-4">{{ app()->getLocale() === 'ar' ? 'رد سريع' : 'Quick Reply' }}</h6>
              <div class="card-body pt-0 ps-3">
                <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data" data-message-compose-form>
                  @csrf
                  <input type="hidden" name="parent_id" value="{{ $selectedMessage->id }}">
                  <input type="hidden" name="return_message_id" value="{{ $selectedMessage->id }}">
                  @foreach ($replyRecipientIds as $recipientId)
                    <input type="hidden" name="recipient_ids[]" value="{{ $recipientId }}">
                  @endforeach
                  <input type="hidden" name="subject" value="{{ (app()->getLocale() === 'ar' ? 'رد: ' : 'Re: ') . $selectedMessage->subject }}">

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

                  <div class="d-flex justify-content-end align-items-center mt-4">
                    <input type="file" class="form-control form-control-sm me-3" name="attachments[]" multiple style="max-width: 220px;">
                    <button class="btn btn-primary">
                      <span class="align-middle">{{ app()->getLocale() === 'ar' ? 'إرسال' : 'Send' }}</span>
                      <i class="ti ti-send ti-16px ms-2 scaleX-n1-rtl"></i>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          @endif
        </div>
      @else
        <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted p-6 gap-3">
          <span class="avatar avatar-xl">
            <span class="avatar-initial rounded-circle bg-label-secondary">
              <i class="ti ti-mail ti-2xl"></i>
            </span>
          </span>
          <div class="text-center">
            <p class="mb-1 fw-medium text-heading">{{ app()->getLocale() === 'ar' ? 'اختر رسالة للعرض' : 'Select a message to view' }}</p>
            <small>{{ app()->getLocale() === 'ar' ? 'انقر على أي رسالة من القائمة لعرض تفاصيلها هنا.' : 'Click on any message in the list to read details.' }}</small>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
  <script src="{{ asset('assets/js/messages.js') }}"></script>
@endpush
