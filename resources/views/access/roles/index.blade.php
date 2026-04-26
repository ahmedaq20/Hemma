@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = 'الأدوار')

@section('content')
<h4 class="mb-1">قائمة الأدوار</h4>
<p class="mb-6">الأدوار تتحكم في صلاحيات الوصول لكل مستخدم داخل النظام.</p>

<div class="row g-6">

  {{-- ── بطاقة لكل دور ── --}}
  @foreach ($roles as $role)
    <?php
      $avatarColors = ['primary','success','info','warning','danger','secondary'];
    ?>
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-normal mb-0 text-body">إجمالي {{ $role->users->count() }} مستخدم</h6>
            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
              @forelse ($role->users->take(4) as $user)
                <?php
                  $ul = mb_strtoupper(mb_substr($user->name, 0, 1));
                  $uc = $avatarColors[crc32($user->name) % count($avatarColors)];
                ?>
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
                        title="{{ $role->users->count() - 4 }} آخرون">
                    +{{ $role->users->count() - 4 }}
                  </span>
                </li>
              @endif
            </ul>
          </div>

          <div class="d-flex justify-content-between align-items-end">
            <div class="role-heading">
              <h5 class="mb-1">{{ $accessLabel::role($role->name) }}</h5>
              <small class="text-muted d-block mb-1">{{ $role->name }}</small>
              <button class="btn btn-link p-0 text-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#editRoleModal-{{ $role->id }}">
                تعديل الدور
              </button>
            </div>
            <x-delete-form :action="route('access.roles.destroy', $role)" />
          </div>

          @if ($role->permissions->isNotEmpty())
            <div class="mt-3 pt-3 border-top">
              @foreach ($role->permissions->take(5) as $permission)
                <span class="badge bg-label-info me-1 mb-1">{{ $accessLabel::permission($permission->name) }}</span>
              @endforeach
              @if ($role->permissions->count() > 5)
                <span class="badge bg-label-secondary mb-1">+{{ $role->permissions->count() - 5 }}</span>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- مودال تعديل الدور --}}
    <div class="modal fade" id="editRoleModal-{{ $role->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
        <div class="modal-content">
          <div class="modal-body">
            <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="text-center mb-6">
              <h4 class="role-title mb-2">تعديل الدور</h4>
              <p class="text-muted">تعديل اسم الدور والصلاحيات المرتبطة به.</p>
            </div>
            <form action="{{ route('access.roles.update', $role) }}" method="POST" class="row g-5">
              @csrf
              @method('PUT')
              <div class="col-12">
                <label class="form-label">المعرف الداخلي للدور</label>
                <input type="text" class="form-control" name="name" value="{{ $role->name }}" required>
                <small class="text-muted mt-1 d-block">
                  الاسم الظاهر: <strong>{{ $accessLabel::role($role->name) }}</strong>
                </small>
              </div>
              <div class="col-12">
                <h5 class="mb-4">صلاحيات الدور</h5>
                <div class="table-responsive">
                  <table class="table table-flush-spacing">
                    <tbody>
                      <tr>
                        <td class="text-nowrap fw-medium text-heading">
                          صلاحيات الوصول الكاملة
                          <i class="ti ti-info-circle ms-1" data-bs-toggle="tooltip"
                             title="تحديد الكل يمنح الدور جميع الصلاحيات المتاحة"></i>
                        </td>
                        <td>
                          <div class="d-flex justify-content-end">
                            <div class="form-check mb-0">
                              <input class="form-check-input select-all-perms"
                                     type="checkbox"
                                     id="selectAll-{{ $role->id }}"
                                     data-target="role-{{ $role->id }}"
                                     @checked($role->permissions->count() === $permissions->count() && $permissions->count() > 0)>
                              <label class="form-check-label" for="selectAll-{{ $role->id }}">تحديد الكل</label>
                            </div>
                          </div>
                        </td>
                      </tr>
                      @foreach ($permissions as $permission)
                        <tr>
                          <td class="text-nowrap fw-medium text-heading">
                            {{ $accessLabel::permission($permission->name) }}
                            <small class="text-muted fw-normal d-block">{{ $permission->name }}</small>
                          </td>
                          <td>
                            <div class="d-flex justify-content-end">
                              <div class="form-check mb-0">
                                <input class="form-check-input perm-checkbox-role-{{ $role->id }}"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}"
                                       id="role-{{ $role->id }}-perm-{{ $permission->id }}"
                                       @checked($role->permissions->contains('id', $permission->id))>
                                <label class="form-check-label" for="role-{{ $role->id }}-perm-{{ $permission->id }}">
                                  {{ $accessLabel::permissionDescription($permission->name) ?: 'تفعيل' }}
                                </label>
                              </div>
                            </div>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary me-3">حفظ التعديلات</button>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  {{-- بطاقة إضافة دور جديد --}}
  <div class="col-xl-4 col-lg-6 col-md-6">
    <div class="card h-100">
      <div class="row h-100">
        <div class="col-sm-5">
          <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4">
            <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
                 class="img-fluid mt-sm-4 mt-md-0" alt="add-role" width="83">
          </div>
        </div>
        <div class="col-sm-7">
          <div class="card-body text-sm-end text-center ps-sm-0">
            <button class="btn btn-primary mb-4 text-nowrap add-new-role"
                    data-bs-toggle="modal" data-bs-target="#addRoleModal">
              إضافة دور جديد
            </button>
            <p class="mb-0">أضف دورًا جديدًا مع الصلاحيات المناسبة.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- جدول المستخدمين وأدوارهم --}}
  <div class="col-12">
    <h4 class="mt-2 mb-1">المستخدمون وأدوارهم</h4>
    <p class="mb-4 text-muted">قائمة بجميع المستخدمين والأدوار المُعيّنة لهم في النظام.</p>
  </div>

  <div class="col-12">
    <div class="card">
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن مستخدم">
          <thead>
            <tr>
              <th>المستخدم</th>
              <th>الأدوار</th>
              <th>الحالة</th>
              <th class="no-sort">الإجراءات</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $user)
              <?php
                $ul = mb_strtoupper(mb_substr($user->name, 0, 1));
                $uc = ['primary','success','info','warning','danger','secondary'][crc32($user->name) % 6];
              ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-sm">
                      <span class="avatar-initial rounded-circle bg-label-{{ $uc }}">{{ $ul }}</span>
                    </div>
                    <div>
                      <div class="fw-medium text-heading">{{ $user->name }}</div>
                      <small class="text-muted">{{ $user->email ?? $user->username ?? '' }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  @forelse ($user->roles as $role)
                    <span class="badge bg-label-primary me-1">{{ $accessLabel::role($role->name) }}</span>
                  @empty
                    <span class="text-muted">بدون دور</span>
                  @endforelse
                </td>
                <td>
                  @if ($user->is_active ?? true)
                    <span class="badge bg-label-success">نشط</span>
                  @else
                    <span class="badge bg-label-secondary">غير نشط</span>
                  @endif
                </td>
                <td>
                  <div class="massar-actions">
                    @can('edit-users')
                      <a href="{{ route('users.edit', $user) }}"
                         class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill"
                         title="تعديل المستخدم">
                        <i class="ti ti-edit"></i>
                      </a>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-5">
                  <div class="d-flex flex-column align-items-center gap-2 text-muted">
                    <i class="ti ti-users-group ti-2xl"></i>
                    <span>لا يوجد مستخدمون.</span>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

{{-- مودال إضافة دور جديد --}}
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-6">
          <h4 class="role-title mb-2">إضافة دور جديد</h4>
          <p class="text-muted">إنشاء دور جديد وربطه بالصلاحيات المناسبة.</p>
        </div>
        <form action="{{ route('access.roles.store') }}" method="POST" class="row g-5">
          @csrf
          <div class="col-12">
            <label class="form-label">المعرف الداخلي للدور</label>
            <input type="text" class="form-control" name="name" placeholder="مثال: finance-manager" required>
            <small class="text-muted mt-1 d-block">أدخل اسمًا داخليًا مختصرًا — سيُعرض داخل اللوحة بصيغة أوضح.</small>
          </div>
          <div class="col-12">
            <h5 class="mb-4">صلاحيات الدور</h5>
            <div class="table-responsive">
              <table class="table table-flush-spacing">
                <tbody>
                  <tr>
                    <td class="text-nowrap fw-medium text-heading">
                      صلاحيات الوصول الكاملة
                      <i class="ti ti-info-circle ms-1" data-bs-toggle="tooltip"
                         title="تحديد الكل يمنح الدور جميع الصلاحيات المتاحة"></i>
                    </td>
                    <td>
                      <div class="d-flex justify-content-end">
                        <div class="form-check mb-0">
                          <input class="form-check-input select-all-perms"
                                 type="checkbox"
                                 id="addSelectAll"
                                 data-target="add-role">
                          <label class="form-check-label" for="addSelectAll">تحديد الكل</label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @foreach ($permissions as $permission)
                    <tr>
                      <td class="text-nowrap fw-medium text-heading">
                        {{ $accessLabel::permission($permission->name) }}
                        <small class="text-muted fw-normal d-block">{{ $permission->name }}</small>
                      </td>
                      <td>
                        <div class="d-flex justify-content-end">
                          <div class="form-check mb-0">
                            <input class="form-check-input perm-checkbox-add-role"
                                   type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->name }}"
                                   id="add-perm-{{ $permission->id }}">
                            <label class="form-check-label" for="add-perm-{{ $permission->id }}">
                              {{ $accessLabel::permissionDescription($permission->name) ?: 'تفعيل' }}
                            </label>
                          </div>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary me-3">إنشاء الدور</button>
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">إلغاء</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Select All checkboxes logic
  document.querySelectorAll('.select-all-perms').forEach(function (selectAll) {
    const target = selectAll.dataset.target;
    const checkboxes = document.querySelectorAll('.perm-checkbox-' + target);

    selectAll.addEventListener('change', function () {
      checkboxes.forEach(cb => cb.checked = this.checked);
    });

    checkboxes.forEach(function (cb) {
      cb.addEventListener('change', function () {
        selectAll.checked = Array.from(checkboxes).every(c => c.checked);
        selectAll.indeterminate = !selectAll.checked && Array.from(checkboxes).some(c => c.checked);
      });
    });
  });
});
</script>
@endpush
@endsection
