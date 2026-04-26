@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = 'الصلاحيات')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0">جدول الصلاحيات</h5>
      <small class="text-muted">إدارة صلاحيات الوصول وربطها بالأدوار</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
      <i class="ti ti-plus me-1"></i>إضافة صلاحية
    </button>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن صلاحية" data-head-label="قائمة الصلاحيات">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>معين إلى</th>
          <th>تاريخ الإنشاء</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($permissions as $permission)
          <tr>
            <td>
              <div class="fw-medium text-heading">{{ $accessLabel::permission($permission->name) }}</div>
              <small class="text-muted d-block">{{ $permission->name }}</small>
              <small class="text-muted d-block mt-1">{{ $accessLabel::permissionDescription($permission->name) }}</small>
            </td>
            <td>
              @forelse ($permission->roles as $role)
                <span class="badge bg-label-info me-1" title="{{ $role->name }}">{{ $accessLabel::role($role->name) }}</span>
              @empty
                <span class="text-muted">غير معيّنة</span>
              @endforelse
            </td>
            <td>{{ $permission->created_at?->format('Y-m-d') ?? '-' }}</td>
            <td>
              <div class="massar-actions">
                <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="modal" data-bs-target="#editPermissionModal-{{ $permission->id }}" title="تعديل">
                  <i class="ti ti-edit"></i>
                </button>
                <x-delete-form :action="route('access.permissions.destroy', $permission)" />
              </div>
            </td>
          </tr>
          <div class="modal fade" id="editPermissionModal-{{ $permission->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-simple">
              <div class="modal-content">
                <div class="modal-body">
                  <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                  <div class="text-center mb-6">
                    <h4 class="mb-2">تعديل الصلاحية</h4>
                    <p>تعديل اسم الصلاحية مع الحفاظ على اتساق النظام.</p>
                  </div>
                  <div class="alert alert-warning d-flex align-items-start" role="alert">
                    <span class="alert-icon me-4 rounded-2"><i class="ti ti-alert-triangle ti-md"></i></span>
                    <span>تعديل اسم الصلاحية قد يؤثر على الربط الحالي مع الأدوار.</span>
                  </div>
                  <form action="{{ route('access.permissions.update', $permission) }}" method="POST" class="row pt-2 row-gap-2 gx-4">
                    @csrf
                    @method('PUT')
                    <div class="col-sm-9">
                      <label class="form-label">المعرف الداخلي للصلاحية</label>
                      <input type="text" name="name" class="form-control" value="{{ $permission->name }}" required />
                      <small class="text-muted d-block mt-2">الاسم المفهوم للمستخدم: <strong>{{ $accessLabel::permission($permission->name) }}</strong></small>
                    </div>
                    <div class="col-sm-3 mb-4">
                      <label class="form-label invisible d-none d-sm-inline-block">حفظ</label>
                      <button type="submit" class="btn btn-primary mt-1 mt-sm-0">تحديث</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        @empty
          <tr>
            <td colspan="4" class="text-center py-5">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-lock-off ti-2xl"></i>
                <span>لا توجد صلاحيات مسجّلة.</span>
                <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addPermissionModal">إضافة صلاحية</button>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-6">
          <h4 class="mb-2">إضافة صلاحية جديدة</h4>
          <p>الصلاحيات التي ستُستخدم لاحقًا عند بناء أدوار النظام.</p>
        </div>
        <form action="{{ route('access.permissions.store') }}" method="POST" class="row">
          @csrf
          <div class="col-12 mb-4">
            <label class="form-label">المعرف الداخلي للصلاحية</label>
            <input type="text" name="name" class="form-control" placeholder="users.create" required autofocus />
            <small class="text-muted d-block mt-2">يمكنك استخدام اسم تقني مختصر، وسيتم عرضه داخل الواجهة بصيغة عربية أبسط متى أمكن.</small>
          </div>
          <div class="col-12 text-center demo-vertical-spacing">
            <button type="submit" class="btn btn-primary me-4">إنشاء الصلاحية</button>
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">إلغاء</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
