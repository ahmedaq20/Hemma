@extends('layouts.app')

@php
  $accessLabel = \App\Support\AccessLabel::class;
  $pageTitle = __('sidebar.roles');
  $avatarColors = ['primary', 'success', 'info', 'warning', 'danger', 'secondary'];
@endphp

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('users.roles_management') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'الأدوار تتحكم في صلاحيات الوصول لكل مستخدم داخل النظام.' : 'Roles control access permissions for each user within the system.' }}</p>
  </div>
</div>
<style>
  .luxury-corp-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
      position: relative;
      transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
      overflow: hidden;
      z-index: 1;
  }
  .luxury-corp-card::before {
      content: '';
      position: absolute;
      top: 0; bottom: 0;
      inset-inline-end: 0;
      width: 4px;
      background: #10b981;
      transition: width 0.3s ease, background-color 0.3s ease;
      z-index: 2;
  }
  .luxury-corp-card:hover {
      box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
      transform: translateY(-4px);
      border-color: rgba(203, 213, 225, 0.8);
  }
  .luxury-corp-card:hover::before {
      width: 6px;
  }
  .luxury-icon-box {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--icon-bg, #f8fafc);
      border: 1px solid rgba(255, 255, 255, 0.9);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 4px 12px rgba(0,0,0,0.03);
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .luxury-corp-card:hover .luxury-icon-box {
      transform: translateY(-2px) scale(1.05);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 8px 20px rgba(0,0,0,0.06);
  }
  .luxury-btn-edit {
      background: #65C4B7;
      border: none;
      color: #ffffff !important;
      font-weight: 600;
      font-size: 0.95rem;
      border-radius: 6px;
      transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
      box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
      letter-spacing: 0.3px;
  }
  .luxury-btn-edit:hover {
      background: #059669;
      color: #ffffff !important;
      box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
      transform: translateY(-2px);
  }
  .luxury-footer {
      border-top: 1px solid rgba(226, 232, 240, 0.8);
      background: #fcfcfd;
  }
</style>

{{-- بطاقة إضافة دور جديد --}}
<div class="row mb-5">
  <div class="col-12">
    <div class="luxury-corp-card" style="--card-accent: #10b981;">
      <div class="row align-items-center p-2">
        <div class="col-sm-7 order-2">
          <div class="card-body text-center text-sm-end d-flex flex-column align-items-center align-items-sm-end justify-content-center h-100 pe-sm-5 py-5">
            <a href="{{ route('access.roles.create') }}" class="btn px-5 py-3 d-flex align-items-center gap-3 mb-4 text-nowrap add-new-role"
                    style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 12px; font-weight: 700; font-size: 1.15rem; box-shadow: 0 8px 25px rgba(68, 126, 242, 0.3); width: fit-content;">
              <span>{{ __('permission.role-create') }}</span>
              <i class="ti ti-plus fs-3"></i>
            </a>
            <p class="mb-0 text-secondary fw-bold" style="font-size: 1.25rem; max-width: 500px; line-height: 1.6;">
              {{ app()->getLocale() === 'ar' ? 'أضف دورًا جديدًا مع الصلاحيات المناسبة للتحكم في النظام.' : 'Add a new role with appropriate permissions to manage the system.' }}
            </p>
          </div>
        </div>
        <div class="col-sm-5 order-1 text-center text-sm-start">
          <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
               class="img-fluid" alt="add-role" style="max-height: 220px;">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-6">
  {{-- ── بطاقة لكل دور ── --}}
  @foreach ($roles as $role)
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="luxury-corp-card h-100 d-flex flex-column" style="--card-accent: #3b82f6;">
        <div class="p-4 flex-grow-1">
          <!-- Header (Role Title & Icon) -->
          <div class="d-flex align-items-start justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
               <div>
                 <h5 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.2px;">{{ $accessLabel::role($role->name) }}</h5>
                 <span class="text-secondary" style="font-size: 0.85rem;" dir="ltr">{{ $role->name }}</span>
               </div>
            </div>
          </div>

          <!-- Users Info -->
          <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
            <span class="fw-semibold text-dark" style="font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? "إجمالي {$role->users->count()} مستخدم" : "Total {$role->users->count()} users" }}</span>
            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
              @forelse ($role->users->take(4) as $user)
                @php
                  $ul = mb_strtoupper(mb_substr($user->name, 0, 1));
                  $uc = $avatarColors[crc32($user->name) % count($avatarColors)];
                @endphp
                <li class="avatar pull-up" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $user->name }}">
                  <span class="avatar-initial rounded-circle bg-label-{{ $uc }}">{{ $ul }}</span>
                </li>
              @empty
                <li class="avatar">
                  <span class="avatar-initial rounded-circle bg-label-secondary">—</span>
                </li>
              @endforelse
              @if ($role->users->count() > 4)
                <li class="avatar">
                  <span class="avatar-initial rounded-circle pull-up bg-label-secondary"
                        data-bs-toggle="tooltip" data-bs-placement="top"
                        title="{{ $role->users->count() - 4 }} {{ app()->getLocale() === 'ar' ? 'آخرون' : 'others' }}">
                    +{{ $role->users->count() - 4 }}
                  </span>
                </li>
              @endif
            </ul>
          </div>

          <!-- Permissions -->
          @if ($role->permissions->isNotEmpty())
            <div class="mt-3">
              @foreach ($role->permissions->take(5) as $permission)
                <span class="badge bg-label-info rounded-2 px-3 me-1 mb-1">{{ $accessLabel::permission($permission->name) }}</span>
              @endforeach
              @if ($role->permissions->count() > 5)
                <span class="badge bg-label-secondary rounded-2 px-3 mb-1">+{{ $role->permissions->count() - 5 }}</span>
              @endif
            </div>
          @else
            <p class="text-muted" style="font-size: 0.85rem;">{{ __('users.no_roles') }}</p>
          @endif
        </div>

        <!-- Footer -->
        <div class="luxury-footer p-3 px-4 d-flex align-items-center justify-content-between mt-auto">
           <!-- Delete Action -->
           <div class="d-flex align-items-center gap-2 actions-colored">
             <x-delete-form :action="route('access.roles.destroy', $role)" />
           </div>
           
           <!-- Edit Button -->
           <a href="{{ route('access.roles.edit', $role) }}" class="btn luxury-btn-edit px-4 py-2 d-flex align-items-center gap-2" title="{{ __('common.edit') }}">
              <i class="ti ti-edit fs-5"></i>
           </a>
        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection
