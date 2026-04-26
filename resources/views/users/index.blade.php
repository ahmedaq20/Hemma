@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = 'المستخدمون')
@php($totalUsers = $users->count())
@php($usersWithArea = $users->filter(fn($user) => filled($user->area_id))->count())
@php($activeUsers = $users->filter(fn($user) => method_exists($user, 'getRoleNames') && $user->getRoleNames()->isNotEmpty())->count())
@php($pendingUsers = max($totalUsers - $activeUsers, 0))

@section('content')
<div class="row g-6 mb-6">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">إجمالي المستخدمين</span>
            <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $totalUsers }}</h4></div>
            <small class="mb-0">المستخدمون المسجلون في النظام</small>
          </div>
          <div class="avatar"><span class="avatar-initial rounded bg-label-primary"><i class="ti ti-users ti-26px"></i></span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">مستخدمون مرتبطون بمنطقة</span>
            <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $usersWithArea }}</h4></div>
            <small class="mb-0">تم تحديد منطقة عمل لهم</small>
          </div>
          <div class="avatar"><span class="avatar-initial rounded bg-label-danger"><i class="ti ti-map-pin ti-26px"></i></span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">مستخدمون بأدوار</span>
            <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $activeUsers }}</h4></div>
            <small class="mb-0">تم تعيين أدوار لهم</small>
          </div>
          <div class="avatar"><span class="avatar-initial rounded bg-label-success"><i class="ti ti-user-check ti-26px"></i></span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">بانتظار الإسناد</span>
            <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $pendingUsers }}</h4></div>
            <small class="mb-0">بدون أدوار فعالة</small>
          </div>
          <div class="avatar"><span class="avatar-initial rounded bg-label-warning"><i class="ti ti-user-search ti-26px"></i></span></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card massar-table-card">
  <div class="card-header border-bottom d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">قائمة المستخدمين</h5>
      <small class="text-muted">مستوحاة من شاشة Vuexy `app-user-list`</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">إضافة مستخدم</a>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن مستخدم" data-head-label="إدارة المستخدمين">
      <thead>
        <tr>
          <th>المستخدم</th>
          <th>الدور</th>
          <th>المنطقة</th>
          <th>الحالة</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($users as $user)
          @php($roleNames = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : collect())
          <tr>
            <td>
              <div class="d-flex justify-content-start align-items-center">
                <div class="avatar-wrapper">
                  <div class="avatar avatar-sm me-4">
                    <span class="avatar-initial rounded-circle bg-label-primary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                  </div>
                </div>
                <div class="d-flex flex-column">
                  <span class="text-heading fw-medium">{{ $user->name }}</span>
                  <small class="text-body" dir="ltr">{{ '@'.$user->username }}</small>
                  <small class="text-muted">{{ $user->email }}</small>
                </div>
              </div>
            </td>
            <td>
              @if ($roleNames->isNotEmpty())
                <div class="d-flex flex-column gap-1">
                  @foreach ($roleNames as $roleName)
                    <div>
                      <span class="badge bg-label-primary">{{ $accessLabel::role($roleName) }}</span>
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
              <span class="badge {{ $roleNames->isNotEmpty() ? 'bg-label-success' : 'bg-label-warning' }}">
                {{ $roleNames->isNotEmpty() ? 'مفعل' : 'بانتظار الإسناد' }}
              </span>
            </td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('users.destroy', $user)" />
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-5">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
