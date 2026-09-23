@extends('layouts.app')

@php($pageTitle = __('sidebar.notifications'))

@section('content')
  <div class="row g-6">
    <div class="col-xl-4 col-md-6">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center gap-4">
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-bell ti-28px"></i></span>
          </div>
          <div>
            <h4 class="mb-1">{{ $notifications->total() }}</h4>
            <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي الإشعارات' : 'Total Notifications' }}</p>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-6">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center gap-4">
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning"><i class="ti ti-mail-exclamation ti-28px"></i></span>
          </div>
          <div>
            <h4 class="mb-1">{{ $unreadCount }}</h4>
            <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'غير مقروءة' : 'Unread' }}</p>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center justify-content-between gap-4">
          <div>
            <h5 class="mb-1">{{ app()->getLocale() === 'ar' ? 'إدارة التنبيهات' : 'Notifications Action' }}</h5>
            <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'اجعل كل التنبيهات الحالية مقروءة.' : 'Mark all notifications as read.' }}</p>
          </div>
          <form action="{{ route('notifications.read') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
              <i class="ti ti-checks me-1"></i>
              {{ app()->getLocale() === 'ar' ? 'قراءة الكل' : 'Mark all read' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-6">
    <div class="card-header d-flex align-items-center justify-content-between gap-3">
      <div>
        <h5 class="mb-1">{{ app()->getLocale() === 'ar' ? 'سجل الإشعارات' : 'Notifications Feed' }}</h5>
        <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'آخر الرسائل والتنبيهات النظامية الخاصة بحسابك.' : 'Recent system alerts, transactions, and communication updates.' }}</p>
      </div>
      <a href="{{ route('dashboard') }}" class="btn btn-label-secondary">
        <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>
        {{ __('common.back') }}
      </a>
    </div>
    <div class="card-body p-0">
      <div class="list-group list-group-flush">
        @forelse ($notifications as $notification)
          <a href="{{ $notification['url'] ?? '#' }}" class="list-group-item list-group-item-action p-4">
            <div class="d-flex align-items-start gap-3">
              <span class="avatar flex-shrink-0">
                <span class="avatar-initial rounded-circle {{ $notification['read_at'] ? 'bg-label-secondary' : 'bg-label-primary' }}">
                  <i class="ti {{ $notification['icon'] ?? 'ti-bell' }}"></i>
                </span>
              </span>
              <div class="flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-1">
                  <h6 class="mb-0">{{ $notification['title'] }}</h6>
                  <small class="text-muted text-nowrap" dir="ltr">{{ $notification['created_at'] }}</small>
                </div>
                <p class="mb-1 text-body">
                  @if ($notification['sender'])
                    <span class="fw-medium">{{ $notification['sender'] }}:</span>
                  @endif
                  {{ $notification['body'] }}
                </p>
                <span class="badge {{ $notification['read_at'] ? 'bg-label-secondary' : 'bg-label-warning' }}">
                  {{ $notification['read_at'] ? (app()->getLocale() === 'ar' ? 'مقروء' : 'Read') : (app()->getLocale() === 'ar' ? 'غير مقروء' : 'Unread') }}
                </span>
              </div>
            </div>
          </a>
        @empty
          <div class="text-center text-muted py-8">
            <i class="ti ti-bell-off ti-36px d-block mb-2"></i>
            {{ app()->getLocale() === 'ar' ? 'لا توجد إشعارات بعد.' : 'No notifications yet.' }}
          </div>
        @endforelse
      </div>
    </div>
    @if ($notifications->hasPages())
      <div class="card-footer">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>
@endsection
