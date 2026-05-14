@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = 'الأدوار')

@section('content')
<h4 class="mb-1">قائمة الأدوار</h4>
<p class="mb-6">الأدوار تتحكم في صلاحيات الوصول لكل مستخدم داخل النظام.</p>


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
      top: 0; bottom: 0; right: 0; width: 4px;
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
      <div class="row align-items-center p-4">
        <!-- Content Column (Left side in RTL) -->
        <div class="col-sm-8 order-2">
          <div class="card-body text-center text-sm-end d-flex flex-column align-items-center align-items-sm-end justify-content-center h-100 pe-sm-5">
            <button class="btn px-4 py-2 d-flex align-items-center gap-2 mb-3 text-nowrap add-new-role"
                    style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 12px rgba(68, 126, 242, 0.3); width: fit-content;"
                    data-bs-toggle="modal" data-bs-target="#addRoleModal">
              <i class="ti ti-plus fs-5"></i>
              <span>إضافة دور جديد</span>
            </button>
            <p class="mb-0 text-secondary fw-medium" style="font-size: 1rem; max-width: 300px;">أضف دورًا جديدًا مع الصلاحيات المناسبة.</p>
          </div>
        </div>
        <!-- Image Column (Right side in RTL) -->
        <div class="col-sm-4 order-1 text-center text-sm-start">
          <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
               class="img-fluid" alt="add-role" style="max-height: 180px;">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-6">



  {{-- ── بطاقة لكل دور ── --}}
  @foreach ($roles as $role)
    <?php
      $avatarColors = ['primary','success','info','warning','danger','secondary'];
    ?>
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="luxury-corp-card h-100 d-flex flex-column" style="--card-accent: #3b82f6;">
        <div class="p-4 flex-grow-1">
          <!-- Header (Role Title & Icon) -->
          <div class="d-flex align-items-start justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
               <!-- <div class="luxury-icon-box" style="--icon-bg: #eff6ff; color: #2563eb;">
                 <i class="ti ti-shield-lock fs-4"></i>
               </div> -->
               <div>
                 <h5 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.2px;">{{ $accessLabel::role($role->name) }}</h5>
                 <span class="text-secondary" style="font-size: 0.85rem;" dir="ltr">{{ $role->name }}</span>
               </div>
            </div>
          </div>

          <!-- Users Info -->
          <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
            <span class="fw-semibold text-dark" style="font-size: 0.9rem;">إجمالي {{ $role->users->count() }} مستخدم</span>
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
            <p class="text-muted" style="font-size: 0.85rem;">لا توجد صلاحيات معينة لهذا الدور.</p>
          @endif
        </div>

        <!-- Footer -->
        <div class="luxury-footer p-3 px-4 d-flex align-items-center justify-content-between mt-auto">
           <!-- Delete Action -->
           <div class="d-flex align-items-center gap-2 actions-colored">
             <x-delete-form :action="route('access.roles.destroy', $role)" />
           </div>
           
           <!-- Edit Button -->
           <button data-bs-toggle="modal" data-bs-target="#editRoleModal-{{ $role->id }}" class="btn luxury-btn-edit px-4 py-2 d-flex align-items-center gap-2">
              <i class="ti ti-edit fs-5"></i>
              <!-- <span>تعديل الدور</span> -->
           </button>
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


  {{-- جدول المستخدمين وأدوارهم --}}
  <!-- <div class="col-12">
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
  </div> -->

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
