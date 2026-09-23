@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = __('users.title'))
@php($totalUsers = $users->count())
@php($usersWithArea = $users->filter(fn($user) => filled($user->area_id))->count())
@php($activeUsers = $users->filter(fn($user) => method_exists($user, 'getRoleNames') && $user->getRoleNames()->isNotEmpty())->count())
@php($pendingUsers = max($totalUsers - $activeUsers, 0))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('users.title') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ __('users.subtitle') }}</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('users.create') }}" class="btn px-4 py-2 d-flex align-items-center gap-2" style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); letter-spacing: 0.3px;">
      <i class="ti ti-user-plus fs-5"></i>
      <span>{{ __('users.add_user') }}</span>
    </a>
  </div>
</div>

<style>
  .premium-stat-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
      transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .premium-stat-card:hover {
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
      transform: translateY(-2px);
      border-color: rgba(203, 213, 225, 0.8);
  }
  .stat-icon-box {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
  }
  .actions-colored form button i.ti-trash {
      color: #ea5455 !important;
  }
</style>

<div class="row g-4 mb-5">
  <!-- Card 1 -->
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-primary text-primary flex-shrink-0">
            <i class="ti ti-users fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'إجمالي المستخدمين' : 'Total Users' }}</span>
            <small class="text-muted" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'المستخدمون المسجلون في النظام' : 'Registered system users' }}</small>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark ms-2" style="letter-spacing: -0.5px;">{{ $totalUsers }}</h3>
      </div>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-warning text-warning flex-shrink-0">
            <i class="ti ti-map-pin fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'مرتبطون بمنطقة' : 'With Area' }}</span>
            <small class="text-muted" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'تم تحديد منطقة عمل لهم' : 'Assigned to work area' }}</small>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark ms-2" style="letter-spacing: -0.5px;">{{ $usersWithArea }}</h3>
      </div>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-success text-success flex-shrink-0">
            <i class="ti ti-user-check fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'مستخدمون بأدوار' : 'With Roles' }}</span>
            <small class="text-muted" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'تم تعيين أدوار لهم' : 'Assigned active roles' }}</small>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark ms-2" style="letter-spacing: -0.5px;">{{ $activeUsers }}</h3>
      </div>
    </div>
  </div>

  <!-- Card 4 -->
  <div class="col-sm-6 col-xl-3">
    <div class="premium-stat-card h-100">
      <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon-box bg-label-info text-info flex-shrink-0">
            <i class="ti ti-user-search fs-4"></i>
          </div>
          <div class="d-flex flex-column">
            <span class="text-dark fw-bold" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'بانتظار الإسناد' : 'Pending Roles' }}</span>
            <small class="text-muted" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'بدون أدوار فعالة' : 'No roles assigned' }}</small>
          </div>
        </div>
        <h3 class="mb-0 fw-bolder text-dark ms-2" style="letter-spacing: -0.5px;">{{ $pendingUsers }}</h3>
      </div>
    </div>
  </div>
</div>

<div class="premium-table-container mt-2">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ __('common.search') }}...">
      <thead>
        <tr>
          <th class="text-start pe-4"><span class="th-content">{{ __('users.name') }}</span></th>
          <th><span class="th-content">{{ __('users.roles') }}</span></th>
          <th><span class="th-content">{{ __('users.area') }}</span></th>
          <th><span class="th-content">{{ __('common.status') }}</span></th>
          <th class="no-sort"><span class="th-content">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($users as $user)
          @php($roleNames = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : collect())
          <tr>
            <td>
              <div class="d-flex justify-content-start align-items-center">
                <div class="avatar-wrapper">
                  <div class="avatar me-3" style="width: 42px; height: 42px;">
                    <span class="avatar-initial rounded-3 bg-label-info text-info fw-bold" style="font-size: 1.1rem;">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                  </div>
                </div>
                <div class="d-flex flex-column">
                  <span class="text-dark fw-bold" style="font-size: 0.95rem;">{{ $user->name }}</span>
                  <small class="text-secondary" style="direction: ltr; display: block;">{{ '@'.$user->username }}</small>
                  <small class="text-secondary" style="direction: ltr; display: block;">{{ $user->email }}</small>
                </div>
              </div>
            </td>
            <td>
              @if ($roleNames->isNotEmpty())
                <div class="d-flex flex-column gap-1">
                  @foreach ($roleNames as $roleName)
                    <div>
                      <span class="badge bg-label-primary rounded-2 px-3">{{ $accessLabel::role($roleName) }}</span>
                      <small class="text-muted d-block mt-1">{{ $roleName }}</small>
                    </div>
                  @endforeach
                </div>
              @else
                -
              @endif
            </td>
            <td>{{ $user->area?->name ?? '-' }}</td>
            <td>
              <span class="badge rounded-2 px-3 {{ $roleNames->isNotEmpty() ? 'bg-label-success' : 'bg-label-warning' }}">
                {{ $roleNames->isNotEmpty() ? __('common.active') : (app()->getLocale() === 'ar' ? 'بانتظار الإسناد' : 'Pending') }}
              </span>
            </td>
            <td>
              <div class="massar-actions actions-colored d-flex justify-content-center align-items-center gap-2">
                <x-delete-form :action="route('users.destroy', $user)" />
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-icon waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit fs-5 text-success"></i>
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-5">{{ __('common.no_data') }}</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
