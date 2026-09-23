@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@php($pageTitle = __('sidebar.permissions'))

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('users.permissions_management') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'إدارة صلاحيات الوصول وربطها بالأدوار' : 'Manage access permissions and role assignments' }}</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <button data-bs-toggle="modal" data-bs-target="#addPermissionModal" class="btn px-4 py-2 d-flex align-items-center gap-2" style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); letter-spacing: 0.3px;">
      <i class="ti ti-plus fs-5"></i>
      <span>{{ app()->getLocale() === 'ar' ? 'إضافة صلاحية' : 'Add Permission' }}</span>
    </button>
  </div>
</div>

<style>
  .actions-colored form button i.ti-trash {
      color: #ea5455 !important;
  }
</style>

<div class="premium-table-container mt-2">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ __('common.search') }}...">
      <thead>
        <tr>
          <th class="text-start pe-4" style="width: 35%;"><span class="th-content">{{ __('common.name') }}</span></th>
          <th style="width: 35%;"><span class="th-content">{{ app()->getLocale() === 'ar' ? 'معين إلى' : 'Assigned To' }}</span></th>
          <th style="width: 15%;"><span class="th-content">{{ __('common.created_at') }}</span></th>
          <th class="no-sort" style="width: 15%;"><span class="th-content">{{ __('common.actions') }}</span></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($permissions as $permission)
          <tr>
            <td class="text-start pe-4">
              <div class="fw-medium text-heading">{{ $accessLabel::permission($permission->name) }}</div>
              <small class="text-muted d-block" dir="ltr">{{ $permission->name }}</small>
              <small class="text-muted d-block mt-1">{{ $accessLabel::permissionDescription($permission->name) }}</small>
            </td>
            <td>
              @forelse ($permission->roles as $role)
                <span class="badge bg-label-info rounded-2 px-3 me-1 mb-1" title="{{ $role->name }}">{{ $accessLabel::role($role->name) }}</span>
              @empty
                <span class="text-muted">{{ app()->getLocale() === 'ar' ? 'غير معيّنة' : 'Unassigned' }}</span>
              @endforelse
            </td>
            <td>{{ $permission->created_at?->format('Y-m-d') ?? '-' }}</td>
            <td>
              <div class="massar-actions actions-colored d-flex justify-content-center align-items-center gap-2">
                <x-delete-form :action="route('access.permissions.destroy', $permission)" />
                <button class="btn btn-sm btn-icon waves-effect waves-light rounded-pill" data-bs-toggle="modal" data-bs-target="#editPermissionModal-{{ $permission->id }}" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit fs-5 text-success"></i>
                </button>
              </div>
            </td>
          </tr>

          {{-- مودال تعديل الصلاحية --}}
          <div class="modal fade" id="editPermissionModal-{{ $permission->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
                
                {{-- Modal Header --}}
                <div class="modal-header p-4 d-flex align-items-start justify-content-between" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
                  <div>
                    <h5 class="modal-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
                      <i class="ti ti-edit text-primary me-2"></i>{{ app()->getLocale() === 'ar' ? 'تعديل الصلاحية' : 'Edit Permission' }}
                    </h5>
                    <p class="mb-0 small text-muted" style="font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'تعديل الاسم التقني للصلاحية مع الحفاظ على اتساق النظام' : 'Edit permission system identifier' }}</p>
                  </div>
                  <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close" style="position: static !important; transform: none !important; flex-shrink: 0; margin-top: 4px !important;"></button>
                </div>

                <form action="{{ route('access.permissions.update', $permission) }}" method="POST">
                  @csrf
                  @method('PUT')
                  
                  <div class="modal-body p-4">
                    
                    {{-- تحذير فني --}}
                    <div class="d-flex align-items-start p-3 mb-4" style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px;">
                      <span class="text-warning me-3" style="font-size: 1.25rem;"><i class="ti ti-alert-triangle ti-sm"></i></span>
                      <div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.875rem; color: #92400e;">{{ app()->getLocale() === 'ar' ? 'تنبيه فني هام' : 'Important Notice' }}</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.8rem; line-height: 1.5; color: #78350f !important;">
                          {{ app()->getLocale() === 'ar' ? 'تغيير المعرف البرمجي للصلاحية قد يؤدي إلى تعطيل بعض الأكواد أو شروط التحقق التلقائي المرتبطة بهذا المعرف في خادم النظام.' : 'Changing the permission identifier key may break authorization checks and policy rules.' }}
                        </p>
                      </div>
                    </div>

                    {{-- الاسم البرمجي للصلاحية --}}
                    <div class="mb-2">
                      <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
                        {{ app()->getLocale() === 'ar' ? 'المعرف الداخلي للصلاحية' : 'Permission Key' }} <span class="text-danger">*</span>
                      </label>
                      <input type="text" 
                             name="name" 
                             class="form-control" 
                             value="{{ $permission->name }}" 
                             required 
                             dir="ltr"
                             style="font-family: monospace; font-size: 0.95rem; border-radius: 8px;" />
                      <small class="text-muted d-block mt-2" style="font-size: 0.8rem;">
                        {{ app()->getLocale() === 'ar' ? 'الاسم الظاهر للمستخدمين في الواجهات:' : 'Display label:' }} <strong class="text-primary">{{ $accessLabel::permission($permission->name) }}</strong>
                      </small>
                    </div>

                  </div>

                  {{-- Modal Footer --}}
                  <div class="modal-footer p-4 d-flex justify-content-between align-items-center gap-2" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
                    <button type="button" class="btn btn-label-secondary px-4 py-2 border-0" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
                      <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn px-4 py-2 border-0" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff;">
                      <i class="ti ti-device-floppy me-1"></i>{{ __('common.save') }}
                    </button>
                  </div>

                </form>
              </div>
            </div>
          </div>
        @empty
          <tr>
            <td colspan="4" class="text-center py-5">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-lock-off ti-2xl"></i>
                <span>{{ __('common.no_data') }}</span>
                <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addPermissionModal">{{ app()->getLocale() === 'ar' ? 'إضافة صلاحية' : 'Add Permission' }}</button>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- مودال إضافة صلاحية جديدة --}}
<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- Modal Header --}}
      <div class="modal-header p-4 d-flex align-items-start justify-content-between" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="modal-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-shield-plus text-primary me-2"></i>{{ app()->getLocale() === 'ar' ? 'إضافة صلاحية جديدة' : 'Add New Permission' }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'إنشاء صلاحية وصول جديدة بالنظام لربطها بالأدوار لاحقاً' : 'Create new permission to assign to roles' }}</p>
        </div>
        <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close" style="position: static !important; transform: none !important; flex-shrink: 0; margin-top: 4px !important;"></button>
      </div>

      <form action="{{ route('access.permissions.store') }}" method="POST">
        @csrf
        
        <div class="modal-body p-4">
          
          {{-- المعرف البرمجي للصلاحية --}}
          <div class="mb-2">
            <label class="form-label fw-semibold" style="color: var(--ds-text-soft, #334155); font-size: 0.9rem;">
              {{ app()->getLocale() === 'ar' ? 'المعرف الداخلي للصلاحية' : 'Permission Key' }} <span class="text-danger">*</span>
            </label>
            <input type="text" 
                   name="name" 
                   class="form-control" 
                   placeholder="e.g. users.create" 
                   required 
                   autofocus 
                   dir="ltr"
                   style="font-family: monospace; font-size: 0.95rem; border-radius: 8px;" />
            <small class="text-muted d-block mt-2" style="font-size: 0.8rem; line-height: 1.45;">
              {{ app()->getLocale() === 'ar' ? 'أدخل اسماً تقنياً مختصراً بالحروف الصغيرة (مثال: project.close). وسيتم ترجمته وعرضه داخل واجهات النظام تلقائياً.' : 'Enter a lowercase dot-separated key (e.g. project.close). It will be formatted and displayed automatically.' }}
            </small>
          </div>

        </div>

        {{-- Modal Footer --}}
        <div class="modal-footer p-4 d-flex justify-content-between align-items-center gap-2" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
          <button type="button" class="btn btn-label-secondary px-4 py-2 border-0" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
            <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
          </button>
          <button type="submit" class="btn px-4 py-2 border-0" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff;">
            <i class="ti ti-plus me-1"></i>{{ __('common.save') }}
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
