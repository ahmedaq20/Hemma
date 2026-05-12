<!doctype html>
<html lang="ar" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="rtl" data-theme="theme-default" data-assets-path="{{ asset('assets/') }}/" data-template="vertical-menu-template" data-style="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $title ?? 'Massar Dashboard' }}</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/tabler-icons.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/toastr/toastr.css') }}" />
  @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
    @vite('resources/css/app.css')
  @endif
  <style>
    .massar-table-card .card-header {
      border-bottom: 1px solid var(--bs-border-color);
      padding-block: 1.125rem;
    }

    .massar-table-card .card-header .card-title {
      margin-bottom: .25rem;
    }

    .massar-table-card .card-header .text-muted {
      font-size: .8125rem;
    }

    .layout-navbar .layout-menu-toggle {
      color: var(--bs-heading-color);
    }

    .massar-actions {
      display: flex;
      align-items: center;
      gap: .15rem;
      flex-wrap: nowrap;
    }

    .massar-actions .btn {
      width: 2.1rem;
      height: 2.1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0;
    }

    .massar-actions .btn-icon {
      border: 0;
      border-radius: 999px;
      background: transparent;
      color: var(--bs-secondary-color);
      box-shadow: none;
    }

    .massar-actions .btn-icon:hover {
      background: rgba(var(--bs-primary-rgb), 0.08);
      color: var(--bs-primary);
    }

    .massar-actions .btn-icon.btn-text-danger:hover,
    .massar-actions .btn-icon.btn-outline-danger:hover {
      background: rgba(var(--bs-danger-rgb), 0.08);
      color: var(--bs-danger);
    }

    .massar-actions .btn-icon.btn-text-success:hover,
    .massar-actions .btn-icon.btn-outline-success:hover {
      background: rgba(var(--bs-success-rgb), 0.08);
      color: var(--bs-success);
    }

    .massar-actions .dropdown-toggle::after {
      display: none;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
      margin-bottom: 1rem;
    }

    .dataTables_wrapper .dataTables_filter input {
      min-width: 15rem;
    }

    .dataTables_wrapper .dataTables_length .form-select,
    .dataTables_wrapper .dataTables_filter .form-control {
      min-height: 2.75rem;
    }

    .dataTables_wrapper .dt-action-buttons {
      gap: .75rem;
    }

    .dataTables_wrapper .dt-action-buttons .btn {
      margin-inline-start: .5rem;
    }

    .dataTables_wrapper .head-label h5 {
      margin-bottom: 0;
      font-size: 1rem;
      font-weight: 600;
      color: var(--bs-heading-color);
    }

    .dataTables_wrapper .head-label {
      margin-inline-end: auto;
    }

    .dataTables_wrapper .dt-buttons .btn {
      margin-inline-start: 0;
    }

    .dataTables_wrapper .dataTables_paginate .pagination {
      gap: .25rem;
      justify-content: flex-end;
    }

    .dataTables_wrapper .page-link {
      border-radius: .5rem;
    }

    .massar-datatable.table > :not(caption) > * > * {
      vertical-align: middle;
    }

    .massar-navbar-actions {
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .massar-notifications-menu {
      width: min(24rem, calc(100vw - 2rem));
      max-height: 28rem;
      overflow: hidden;
    }

    .massar-notifications-list {
      max-height: 21rem;
      overflow-y: auto;
    }

    .massar-notification-item {
      display: flex;
      gap: .75rem;
      padding: .875rem 1rem;
      border-bottom: 1px solid var(--bs-border-color);
      color: inherit;
      text-decoration: none;
    }

    .massar-notification-item:hover {
      background: rgba(var(--bs-primary-rgb), .06);
    }

    .massar-notification-icon {
      width: 2.25rem;
      height: 2.25rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: rgba(var(--bs-primary-rgb), .1);
      color: var(--bs-primary);
      flex: 0 0 auto;
    }

    .massar-btn-loading {
      pointer-events: none;
      opacity: .75;
    }
  </style>
  @stack('styles')
  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>
<body class="massar-premium-theme">
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <aside id="layout-menu" class="layout-menu sidebar-premium menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold" style="font-size: 14pt">همة - لوحة التحكم</span>
          </a>
        </div>
        <div class="menu-inner-shadow"></div>
        <div class="sidebar-bg-silhouette">
            <svg viewBox="0 0 260 100" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                <path d="M0,100 L0,80 L40,40 L90,85 L140,30 L190,75 L230,20 L260,60 L260,100 Z" fill="rgba(255,255,255,0.05)"></path>
                <path d="M0,100 L0,90 L60,50 L120,95 L180,45 L220,85 L260,55 L260,100 Z" fill="rgba(255,255,255,0.03)"></path>
            </svg>
        </div>
        <ul class="menu-inner py-1">
          <li class="menu-header small">
              <span class="menu-header-text">الرئيسية</span>
              <div class="menu-header-line"></div>
          </li>

          <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link"><i class="menu-icon tf-icons ti ti-smart-home"></i><div>الرئيسية</div></a>
          </li>

          <li class="menu-header small">
              <span class="menu-header-text">النظام والإدارة</span>
              <div class="menu-header-line"></div>
          </li>

          @if(auth()->user()?->can('manage-users') || auth()->user()?->can('manage-roles') || auth()->user()?->can('manage-permissions') || auth()->user()?->can('view-activity-logs'))
            @can('manage-homepage')
            <li class="menu-item {{ request()->routeIs('homepage.*') ? 'active' : '' }}">
              <a href="{{ route('homepage.index') }}" class="menu-link"><i class="menu-icon tf-icons ti ti-layout-navbar"></i><div>إدارة العرض</div></a>
            </li>
          @endcan
            <li class="menu-item {{ request()->routeIs('users.*') || request()->routeIs('access.*') ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-settings"></i>
                <div>الإدارة</div>
              </a>
              <ul class="menu-sub">
                @can('manage-users')
                  <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" class="menu-link"><div>المستخدمون</div></a>
                  </li>
                @endcan
                @can('manage-roles')
                  <li class="menu-item {{ request()->routeIs('access.roles.*') ? 'active' : '' }}">
                    <a href="{{ route('access.roles.index') }}" class="menu-link"><div>الأدوار</div></a>
                  </li>
                @endcan
                @can('manage-permissions')
                  <li class="menu-item {{ request()->routeIs('access.permissions.*') ? 'active' : '' }}">
                    <a href="{{ route('access.permissions.index') }}" class="menu-link"><div>الصلاحيات</div></a>
                  </li>
                @endcan
                @can('view-activity-logs')
                  <li class="menu-item {{ request()->routeIs('access.activity-logs.*') ? 'active' : '' }}">
                    <a href="{{ route('access.activity-logs.index') }}" class="menu-link"><div>سجل العمليات</div></a>
                  </li>
                @endcan
              </ul>
            </li>
          @endif

          @can('view-messages')
            <li class="menu-item {{ request()->routeIs('messages.*') ? 'active' : '' }}">
              <a href="{{ route('messages.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-mail"></i>
                <div>المراسلات</div>
                @if (($layoutUnreadMessagesCount ?? 0) > 0)
                  <div class="badge bg-danger rounded-pill ms-auto" id="messages-unread-badge">{{ $layoutUnreadMessagesCount }}</div>
                @else
                  <div class="badge bg-danger rounded-pill ms-auto d-none" id="messages-unread-badge">0</div>
                @endif
              </a>
            </li>
          @endcan

          <li class="menu-header small">
              <span class="menu-header-text">القطاعات التشغيلية</span>
              <div class="menu-header-line"></div>
          </li>

          @can('view-relief')
            <li class="menu-item {{ request()->routeIs('relief.*') ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-heart-handshake"></i>
                <div>الإغاثة</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('relief.people.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.people.index') }}" class="menu-link"><div>المستفيدون</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.families.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.families.index') }}" class="menu-link"><div>الأسر</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.areas.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.areas.index') }}" class="menu-link"><div>المناطق</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.zones.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.zones.index') }}" class="menu-link"><div>الأحياء</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.cycles.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.cycles.index') }}" class="menu-link"><div>الدورات</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.projects.index', 'relief.projects.create', 'relief.projects.edit') ? 'active' : '' }}">
                  <a href="{{ route('relief.projects.index') }}" class="menu-link"><div>المشاريع</div></a>
                </li>
                @can('manage-relief')
                  <li class="menu-item {{ request()->routeIs('relief.projects.assignments.*') ? 'active' : '' }}">
                    <a href="{{ route('relief.projects.assignments.index') }}" class="menu-link"><div>التنسيب الجماعي</div></a>
                  </li>
                @endcan
                <li class="menu-item {{ request()->routeIs('relief.reports.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.reports.index') }}" class="menu-link"><div>تقارير الإغاثة</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.assignment-check*') ? 'active' : '' }}">
                  <a href="{{ route('relief.assignment-check') }}" class="menu-link"><div>فحص التنسيب والتسليم</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('relief.aid-history.*') ? 'active' : '' }}">
                  <a href="{{ route('relief.aid-history.index') }}" class="menu-link"><div>سجل المساعدات</div></a>
                </li>
              </ul>
            </li>
          @endcan

          @can('view-kitchens')
            <li class="menu-item {{ request()->routeIs('kitchens.*') ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-building-store"></i>
                <div>المطابخ</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('kitchens.kitchens.*') ? 'active' : '' }}">
                  <a href="{{ route('kitchens.kitchens.index') }}" class="menu-link"><div>المطابخ</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('kitchens.resources.*') ? 'active' : '' }}">
                  <a href="{{ route('kitchens.resources.index') }}" class="menu-link"><div>المواد</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('kitchens.inventory-logs.*') ? 'active' : '' }}">
                  <a href="{{ route('kitchens.inventory-logs.index') }}" class="menu-link"><div>المخزون</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('kitchens.orders.*') ? 'active' : '' }}">
                  <a href="{{ route('kitchens.orders.index') }}" class="menu-link"><div>الطلبات</div></a>
                </li>
                @can('view-kitchens-reports')
                  <li class="menu-item {{ request()->routeIs('kitchens.reports.*') ? 'active' : '' }}">
                    <a href="{{ route('kitchens.reports.index') }}" class="menu-link"><div>تقارير المطابخ</div></a>
                  </li>
                @endcan
              </ul>
            </li>
          @endcan

          @can('view-education')
            <li class="menu-item {{ request()->routeIs('education.*') ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-school"></i>
                <div>التعليم</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('education.schools.*') ? 'active' : '' }}">
                  <a href="{{ route('education.schools.index') }}" class="menu-link"><div>المدارس</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('education.rooms.*') ? 'active' : '' }}">
                  <a href="{{ route('education.rooms.index') }}" class="menu-link"><div>الصفوف</div></a>
                </li>
                @can('manage-rooms')
                  <li class="menu-item {{ request()->routeIs('education.sections.*') ? 'active' : '' }}">
                    <a href="{{ route('education.sections.index') }}" class="menu-link"><div>الشُعب</div></a>
                  </li>
                @endcan
                <li class="menu-item {{ request()->routeIs('education.students.*') ? 'active' : '' }}">
                  <a href="{{ route('education.students.index') }}" class="menu-link"><div>الطلاب</div></a>
                </li>
                @can('manage-students')
                  <li class="menu-item {{ request()->routeIs('education.attendance.*') ? 'active' : '' }}">
                    <a href="{{ route('education.attendance.index') }}" class="menu-link"><div>الحضور</div></a>
                  </li>
                  <li class="menu-item {{ request()->routeIs('education.transfers.*') ? 'active' : '' }}">
                    <a href="{{ route('education.transfers.index') }}" class="menu-link"><div>النقل بين الصفوف</div></a>
                  </li>
                @endcan
                @can('view-education-reports')
                  <li class="menu-item {{ request()->routeIs('education.reports.*') ? 'active' : '' }}">
                    <a href="{{ route('education.reports.index') }}" class="menu-link"><div>تقارير التعليم</div></a>
                  </li>
                @endcan
                <li class="menu-item {{ request()->routeIs('education.employees.*') ? 'active' : '' }}">
                  <a href="{{ route('education.employees.index') }}" class="menu-link"><div>الموظفون</div></a>
                </li>
              </ul>
            </li>
          @endcan
          <li class="menu-header small">
              <span class="menu-header-text">االتقارير</span>
              <div class="menu-header-line"></div>
          </li>
          @can('view-reports-center')
            <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
              <a href="{{ route('reports.index') }}" class="menu-link"><i class="menu-icon tf-icons ti ti-chart-donut-3"></i><div>مركز التقارير</div></a>
            </li>
          @endcan
        </ul>

        {{-- Mountain Silhouette Background --}}
        <div class="sidebar-bg-silhouette">
            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,200 L0,150 L50,100 L100,160 L150,80 L200,170 L250,120 L300,180 L300,200 Z" fill="rgba(255,255,255,0.03)" />
                <path d="M0,200 L0,170 L40,140 L80,180 L130,120 L180,190 L230,150 L280,195 L300,190 L300,200 Z" fill="rgba(255,255,255,0.05)" />
            </svg>
        </div>
      </aside>
      <div class="layout-page">
        <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="container-fluid d-flex align-items-center w-100" id="navbar-collapse">
            
            <!-- Right side: Toggle & Date -->
            <div class="navbar-nav align-items-center gap-2">
              <a class="nav-item nav-link px-0 layout-menu-toggle" href="javascript:void(0)">
                <i class="ti ti-menu-2 ti-md"></i>
              </a>
              <div class="nav-item d-none d-md-flex align-items-center gap-2 text-muted ms-2">
                <i class="ti ti-calendar ti-sm"></i>
                <span class="small fw-medium">{{ \Carbon\Carbon::now()->locale('ar')->translatedFormat('l، d F Y') }}</span>
              </div>
            </div>
            <div class="navbar-nav align-items-center flex-grow-1 justify-content-center px-4">
              <div class="nav-item navbar-search-wrapper w-100" style="max-width: 500px;">
                <div class="navbar-search-custom">
                  <input type="text" class="form-control" placeholder="ابحث عن موظف، خدمة، طلب..." aria-label="Search...">
                  <i class="ti ti-search"></i>
                </div>
              </div>
            </div>

            <div class="massar-navbar-actions d-flex align-items-center gap-2">
              <div class="dropdown">
                <button class="btn btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow position-relative" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="الإشعارات">
                  <i class="ti ti-bell ti-md"></i>
                  <span id="notifications-badge" class="badge bg-danger rounded-pill badge-notifications-premium d-none">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0 massar-notifications-menu" aria-labelledby="notificationsDropdown">
                  <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div>
                      <h6 class="mb-0">الإشعارات</h6>
                      <small class="text-muted">آخر التنبيهات والرسائل</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill" id="notifications-refresh" title="تحديث">
                      <i class="ti ti-refresh"></i>
                    </button>
                  </div>
                  <div id="notifications-list" class="massar-notifications-list">
                    <div class="text-center text-muted py-5">جاري تحميل الإشعارات...</div>
                  </div>
                  <div class="px-4 py-3 border-top">
                    <div class="d-grid gap-2">
                      <a href="{{ route('notifications.index') }}" class="btn btn-label-primary">
                        <i class="ti ti-list-details me-1"></i>
                        عرض كل الإشعارات
                      </a>
                      <button type="button" class="btn btn-primary" id="notifications-mark-read">
                        <i class="ti ti-checks me-1"></i>
                        تحديد الكل كمقروء
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Messages -->
              <div class="nav-item">
                <button class="btn btn-icon btn-text-secondary rounded-pill position-relative" type="button">
                  <i class="ti ti-mail ti-md"></i>
                  <span class="badge bg-primary rounded-pill badge-notifications-premium">5</span>
                </button>
              </div>

              <!-- Vertical Divider -->
              <div class="nav-item d-none d-md-block mx-2">
                <div class="vr h-100 opacity-10" style="min-height: 24px;"></div>
              </div>

              <div class="dropdown">
                <button class="btn btn-text-secondary rounded-pill dropdown-toggle hide-arrow d-flex align-items-center gap-3 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <div class="text-end d-none d-md-block">
                    <div class="fw-bold d-block text-dark" style="line-height: 1.2;">{{ auth()->user()->name }}</div>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">مدير النظام</small>
                  </div>
                  <div class="avatar avatar-md shadow-sm">
                    <span class="avatar-initial rounded bg-label-dark fw-bold" style="background-color: #232a3b !important; color: #fff !important;">S</span>
                  </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                      <i class="ti ti-user-check me-2 ti-sm"></i>
                      <span>ملفي الشخصي</span>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="dropdown-item d-flex align-items-center">
                        <i class="ti ti-logout me-2 ti-sm"></i>
                        <span>تسجيل الخروج</span>
                      </button>
                    </form>
                  </li>
                </ul>
              </div>

              <!-- Logout Shortcut -->
              <div class="nav-item">
                <form method="POST" action="{{ route('logout') }}" id="logout-form-quick">
                  @csrf
                  <a class="nav-link text-muted px-2" href="javascript:void(0);" onclick="document.getElementById('logout-form-quick').submit();">
                    <i class="ti ti-logout-2 ti-md"></i>
                  </a>
                </form>
              </div>
            </div>
          </div>
        </nav>
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            @if (session('status'))
              <div class="alert alert-success d-none">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
              <div class="alert alert-danger d-none">
                <ul class="mb-0 ps-3">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            @yield('content')
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/toastr/toastr.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
  @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
    @vite('resources/js/app.js')
  @endif
  <script>
    $(function () {
      toastr.options = {
        closeButton: true,
        progressBar: true,
        newestOnTop: true,
        rtl: true,
        positionClass: 'toast-top-left',
        timeOut: 5000
      };

      const dataTableLanguage = {
        search: '',
        lengthMenu: '_MENU_',
        info: 'إظهار _START_ إلى _END_ من أصل _TOTAL_ سجل',
        infoEmpty: 'لا توجد سجلات',
        infoFiltered: '(تمت التصفية من أصل _MAX_ سجل)',
        zeroRecords: 'لم يتم العثور على نتائج',
        emptyTable: 'لا توجد بيانات متاحة في الجدول',
        paginate: {
          first: 'الأول',
          previous: '<i class="ti ti-chevron-right ti-sm"></i>',
          next: '<i class="ti ti-chevron-left ti-sm"></i>',
          last: 'الأخير'
        }
      };

      $('.massar-datatable').each(function () {
        const $table = $(this);
        const exportable = String($table.data('exportable') || 'false') === 'true';
        const searchPlaceholder = $table.data('search-placeholder') || 'بحث...';
        const headLabel = $table.data('head-label') || '';
        const ajaxUrl = $table.data('ajax-url') || null;
        const buttons = [];

        if ($table.hasClass('dataTable')) {
          return;
        }

        const hasColspanPlaceholder = $table.find('tbody tr').length === 1 && $table.find('tbody tr:first td[colspan]').length > 0;
        if (hasColspanPlaceholder) {
          $table.find('tbody').empty();
        }

        if (exportable) {
          buttons.push({
            extend: 'collection',
            className: 'btn btn-label-secondary dropdown-toggle waves-effect waves-light',
            text: '<i class="ti ti-upload me-2 ti-xs"></i>تصدير',
            buttons: [
              { extend: 'print', text: '<i class="ti ti-printer me-2"></i>طباعة', className: 'dropdown-item' },
              { extend: 'csv', text: '<i class="ti ti-file-text me-2"></i>CSV', className: 'dropdown-item' },
              { extend: 'excel', text: '<i class="ti ti-file-spreadsheet me-2"></i>Excel', className: 'dropdown-item' },
              { extend: 'copy', text: '<i class="ti ti-copy me-2"></i>نسخ', className: 'dropdown-item' }
            ]
          });
        }

        const dataTableOptions = {
          pageLength: Number($table.data('page-length') || 10),
          responsive: true,
          autoWidth: false,
          language: dataTableLanguage,
          order: [],
          columnDefs: [
            {
              targets: 'no-sort',
              orderable: false,
              searchable: false
            }
          ],
          buttons,
          drawCallback: function () {
            this.api().table().container().querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
              bootstrap.Tooltip.getOrCreateInstance(element);
            });
          },
          dom:
            '<"row"' +
            '<"col-md-2"<"ms-n2"l>>' +
            '<"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-6 mb-md-0 mt-n2 mt-md-0"fB>>' +
            '>' +
            't' +
            '<"row"' +
            '<"col-sm-12 col-md-6"i>' +
            '<"col-sm-12 col-md-6"p>' +
            '>'
        };

        if (ajaxUrl) {
          dataTableOptions.processing = true;
          dataTableOptions.serverSide = true;
          dataTableOptions.ajax = ajaxUrl;
          dataTableOptions.columns = $table.find('thead th').map(function () {
            return {
              data: $(this).data('column'),
              name: $(this).data('column'),
              orderable: !$(this).hasClass('no-sort'),
              searchable: !$(this).hasClass('no-search')
            };
          }).get();
        }

        const dataTable = $table.DataTable(dataTableOptions);

        const $wrapper = $table.closest('.dataTables_wrapper');
        $wrapper.find('.dataTables_filter input').attr('placeholder', searchPlaceholder);
        $wrapper.find('.dataTables_filter label').contents().filter(function () {
          return this.nodeType === 3;
        }).remove();
        $wrapper.find('.dataTables_length label').contents().filter(function () {
          return this.nodeType === 3;
        }).remove();
        $wrapper.find('.dataTables_filter input').removeClass('form-control-sm');
        $wrapper.find('.dataTables_length select').removeClass('form-select-sm');

        if (headLabel) {
          $('<div class="head-label"><h5 class="card-title mb-0">' + headLabel + '</h5></div>').prependTo($wrapper.find('.dt-action-buttons'));
        }
      });

      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
      });

      @if (session('status'))
        toastr.success(@json(session('status')));
      @endif

      @if ($errors->any())
        toastr.error(@json($errors->first()));
      @endif

      (function setupNotifications() {
        const notificationBadge = document.getElementById('notifications-badge');
        const notificationList = document.getElementById('notifications-list');
        const refreshButton = document.getElementById('notifications-refresh');
        const markReadButton = document.getElementById('notifications-mark-read');
        const dropdownButton = document.getElementById('notificationsDropdown');
        const messagesBadge = document.getElementById('messages-unread-badge');
        const currentUserId = @json(auth()->id());
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        let hasRealtime = false;

        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#039;'
        }[char]));

        const setBadge = (badge, count) => {
          if (!badge) return;
          badge.textContent = count;
          badge.classList.toggle('d-none', Number(count) === 0);
        };

        const renderNotifications = (items) => {
          if (!notificationList) return;

          if (!items.length) {
            notificationList.innerHTML = '<div class="text-center text-muted py-5">لا توجد إشعارات.</div>';
            return;
          }

          notificationList.innerHTML = items.map(item => `
            <a class="massar-notification-item" href="${escapeHtml(item.url || '#')}">
              <span class="massar-notification-icon"><i class="ti ${escapeHtml(item.icon || 'ti-bell')}"></i></span>
              <span class="flex-grow-1">
                <span class="d-flex justify-content-between gap-3">
                  <span class="fw-medium text-heading">${escapeHtml(item.title || 'تنبيه')}</span>
                  <small class="text-muted text-nowrap">${escapeHtml(item.created_at || '')}</small>
                </span>
                <small class="text-muted d-block">${item.sender ? escapeHtml(item.sender) + ': ' : ''}${escapeHtml(item.body || '')}</small>
              </span>
            </a>
          `).join('');
        };

        const fetchNotifications = async () => {
          try {
            const response = await fetch(@json(route('notifications.summary')), {
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
              },
              credentials: 'same-origin'
            });

            if (!response.ok) return;

            const data = await response.json();
            setBadge(notificationBadge, Number(data.count || 0));
            renderNotifications(data.latest || []);
          } catch (error) {
          }
        };

        const markNotificationsRead = async () => {
          try {
            await fetch(@json(route('notifications.read')), {
              method: 'POST',
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
              },
              credentials: 'same-origin'
            });

            setBadge(notificationBadge, 0);
            fetchNotifications();
          } catch (error) {
          }
        };

        const applyMessageSummary = (data) => {
          const count = Number(data.count || 0);
          setBadge(messagesBadge, count);
        };

        async function fetchMessageSummary() {
          @cannot('view-messages')
            return;
          @endcannot

          try {
            const response = await fetch(@json(route('messages.unread-summary')), {
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
              },
              credentials: 'same-origin'
            });

            if (!response.ok) return;

            const data = await response.json();
            applyMessageSummary(data);
          } catch (error) {
          }
        }

        if (window.Echo && currentUserId) {
          hasRealtime = true;
          const userChannel = window.Echo.private(`App.Models.User.${currentUserId}`);

          userChannel
            .listen('.message.created', (event) => {
              fetchMessageSummary();
            });

          userChannel.notification((notification) => {
            toastr.info(`${notification.title || 'تنبيه'}: ${notification.body || ''}`);
            fetchNotifications();
            fetchMessageSummary();
          });
        }

        dropdownButton?.addEventListener('shown.bs.dropdown', markNotificationsRead);
        refreshButton?.addEventListener('click', fetchNotifications);
        markReadButton?.addEventListener('click', markNotificationsRead);

        fetchNotifications();
        fetchMessageSummary();
        setInterval(fetchNotifications, hasRealtime ? 120000 : 30000);
        setInterval(fetchMessageSummary, hasRealtime ? 120000 : 30000);
      })();

      document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
          const button = form.querySelector('button[type="submit"]:not([data-no-loading])');
          if (!button || button.classList.contains('massar-btn-loading')) return;

          button.classList.add('massar-btn-loading');
          button.dataset.originalHtml = button.innerHTML;
          button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + button.innerHTML;
        });
      });
    });
  </script>
  @include('components.api-helper')
  @stack('scripts')
</body>
</html>
