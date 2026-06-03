@extends('layouts.app')
@php($accessLabel = \App\Support\AccessLabel::class)

@section('content')

<div class="row">
  <div class="col-12 col-lg-9 col-xl-8 mx-auto">

    <form action="{{ $formAction }}" method="POST" id="user-form">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">

        {{-- ── Header ── --}}
        <div class="card-header p-4" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-user-edit me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small" style="font-size: 0.85rem; line-height: 1.5; font-family: 'Cairo', sans-serif; color: var(--ds-text-muted, #64748b);">أدخل بيانات المستخدم وحدد الدور الوظيفي المناسب</p>
        </div>

        <div class="card-body p-4">

          {{-- ══════════ قسم: البيانات الأساسية ══════════ --}}
          <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-id-badge text-primary"></i> البيانات الأساسية
          </h6>

          <div class="row g-4">

            {{-- الاسم --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="name" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155);">الاسم الكامل <span class="text-danger">*</span></label>
              <input class="form-control @error('name') is-invalid @enderror"
                     id="name" name="name"
                     value="{{ old('name', $user->name) }}"
                     placeholder="مثال: أحمد محمد عبد الله"
                     required />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- اسم المستخدم --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="username" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155);">اسم المستخدم <span class="text-danger">*</span></label>
              <input class="form-control @error('username') is-invalid @enderror"
                     id="username" name="username"
                     dir="ltr"
                     value="{{ old('username', $user->username) }}"
                     placeholder="field_officer_01"
                     required />
              @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="text-muted" style="font-size: 0.8rem;">حروف إنجليزية وأرقام وشرطة سفلية فقط — يُستخدم لتسجيل الدخول.</small>
            </div>

            {{-- البريد الإلكتروني --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="email" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155);">البريد الإلكتروني <span class="text-danger">*</span></label>
              <input class="form-control @error('email') is-invalid @enderror"
                     type="email" id="email" name="email"
                     value="{{ old('email', $user->email) }}"
                     placeholder="user@massar.ps"
                     dir="ltr"
                     required />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- كلمة المرور --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="password" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155);">
                كلمة المرور
                @if ($method === 'PUT')
                  <span class="text-muted fw-normal" style="font-size: 0.8rem;">(اتركها فارغة بدون تغيير)</span>
                @else
                  <span class="text-danger">*</span>
                @endif
              </label>
              <input class="form-control"
                     type="password" id="password" name="password"
                     placeholder="············"
                     dir="ltr"
                     {{ $method === 'POST' ? 'required' : '' }} />
            </div>

            {{-- المنطقة --}}
            <div class="col-12">
              <label class="form-label fw-semibold" for="area_id" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155);">المنطقة</label>
              <select class="form-select @error('area_id') is-invalid @enderror"
                      id="area_id" name="area_id">
                <option value="">— بدون منطقة —</option>
                @foreach ($areas as $area)
                  <option value="{{ $area->id }}" @selected(old('area_id', $user->area_id) == $area->id)>
                    {{ $area->name }}
                  </option>
                @endforeach
              </select>
              @error('area_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>{{-- /row --}}

          {{-- ══════════ فاصل ══════════ --}}
          <hr class="my-4" style="border-color: var(--ds-border, #e5eaf1);">

          {{-- ══════════ قسم: الدور الوظيفي ══════════ --}}
          <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-shield-check text-primary"></i> الدور الوظيفي
          </h6>
          <p class="mb-3 small" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif; color: var(--ds-text-muted, #64748b);">حدد الدور المناسب لطبيعة عمل المستخدم</p>

          @error('roles')
            <div class="alert alert-danger mb-4">{{ $message }}</div>
          @enderror

          <div class="row g-3">
            @foreach ($roles as $role)
              <div class="col-md-6">
                <div class="role-card border rounded p-3 h-100 {{ in_array($role->name, old('roles', $selectedRoles)) ? 'border-primary' : '' }}"
                     style="margin:0; border-radius: 10px !important; transition: all 0.2s; background: var(--ds-surface, #ffffff); border: 1px solid {{ in_array($role->name, old('roles', $selectedRoles)) ? 'var(--ds-blue-600, #2563eb)' : 'var(--ds-border, #e5eaf1)' }} !important;">
                  <label class="w-100 cursor-pointer m-0" for="role-{{ $role->id }}">
                    <div class="d-flex align-items-start gap-3">
                      
                      {{-- Checkbox --}}
                      <input class="form-check-input role-checkbox m-0 mt-1"
                             type="checkbox"
                             name="roles[]"
                             value="{{ $role->name }}"
                             id="role-{{ $role->id }}"
                             @checked(in_array($role->name, old('roles', $selectedRoles))) 
                             style="width: 18px; height: 18px; cursor: pointer; flex-shrink: 0;" />
                      
                      {{-- Content --}}
                      <div class="w-100">
                        <div class="d-flex align-items-center justify-content-between mb-1 gap-2 flex-wrap">
                          <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-heading" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">{{ $accessLabel::role($role->name) }}</span>
                            
                            {{-- زر عرض الصلاحيات --}}
                            <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill role-info-btn p-0" 
                                    style="width: 24px; height: 24px; border: none; background: transparent; transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center;"
                                    data-role-name="{{ $role->name }}"
                                    data-role-label="{{ $accessLabel::role($role->name) }}"
                                    data-permissions='@json($role->permissions->map(fn($p) => ["name" => $p->name, "label" => $accessLabel::permission($p->name), "description" => $accessLabel::permissionDescription($p->name)]))'
                                    title="عرض الصلاحيات">
                              <i class="ti ti-info-circle text-primary fs-5"></i>
                            </button>
                          </div>
                          
                          <span class="badge bg-label-secondary" style="font-size: 0.75rem; font-family: monospace;">{{ $role->name }}</span>
                        </div>
                        
                        <p class="mb-0 text-muted small" style="font-size: 0.8rem; line-height: 1.4; font-family: 'Cairo', sans-serif; color: var(--ds-text-muted, #64748b);">{{ $accessLabel::roleDescription($role->name) }}</p>
                      </div>

                    </div>
                  </label>
                </div>
              </div>
            @endforeach
          </div>

        </div>{{-- /card-body --}}

        {{-- ── Footer مع الأزرار ── --}}
        <div class="card-footer p-4 d-flex justify-content-between align-items-center gap-2" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
          <a href="{{ route('users.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;">
            <i class="ti ti-x me-1"></i> إلغاء
          </a>
          <button type="submit" class="btn px-4 py-2 border-0" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #ffffff;">
            <i class="ti ti-device-floppy me-1"></i> حفظ التغييرات
          </button>
        </div>

      </div>{{-- /card --}}
    </form>

  </div>
</div>

{{-- ── مودال عرض الصلاحيات ── --}}
<div class="modal fade" id="rolePermissionsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- Modal Header --}}
      <div class="modal-header p-4 d-flex align-items-start justify-content-between" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="modal-title fw-bolder mb-1" id="rolePermissionsModalLabel" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">صلاحيات الدور</h5>
          <p class="mb-0 small text-muted" id="rolePermissionsModalDesc" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">قائمة الصلاحيات الممنوحة لهذا الدور الوظيفي</p>
        </div>
        <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close" style="position: static !important; transform: none !important; flex-shrink: 0; margin-top: 4px !important;"></button>
      </div>
      
      {{-- Modal Body --}}
      <div class="modal-body p-4">
        
        {{-- حقل البحث --}}
        <div class="input-group mb-3" style="border-radius: 8px; overflow: hidden; border: 1px solid var(--ds-border, #e5eaf1); background: #ffffff;">
          <span class="input-group-text bg-white border-0"><i class="ti ti-search text-muted"></i></span>
          <input type="text" id="permissionSearch" class="form-control border-0 ps-0" placeholder="ابحث عن صلاحية..." style="font-family: 'Cairo', sans-serif; font-size: 0.9rem; box-shadow: none !important;">
        </div>

        {{-- قائمة الصلاحيات --}}
        <div id="permissionsList" style="max-height: 45vh; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; padding-left: 5px;">
          {{-- سيتم تعبئتها ديناميكياً --}}
        </div>
        
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modalElement = document.getElementById('rolePermissionsModal');
  const searchInput = document.getElementById('permissionSearch');
  const listContainer = document.getElementById('permissionsList');
  const modalTitle = document.getElementById('rolePermissionsModalLabel');
  
  let currentPermissions = [];
  let modalInstance = null;

  if (modalElement) {
    modalInstance = new bootstrap.Modal(modalElement);
  }

  // مستمع تحديد/إلغاء الأدوار لتغيير لون حدود الكارد ديناميكياً
  document.querySelectorAll('.role-checkbox').forEach(chk => {
    chk.addEventListener('change', function() {
      const card = this.closest('.role-card');
      if (this.checked) {
        card.classList.add('border-primary');
        card.style.borderColor = 'var(--ds-blue-600, #2563eb)';
      } else {
        card.classList.remove('border-primary');
        card.style.borderColor = 'var(--ds-border, #e5eaf1)';
      }
    });
  });

  // مستمع الضغط على أيقونة التعجب لكل دور
  document.querySelectorAll('.role-info-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();

      const roleLabel = this.getAttribute('data-role-label');
      currentPermissions = JSON.parse(this.getAttribute('data-permissions') || '[]');

      // تحديث عنوان المودال
      if (modalTitle) {
        modalTitle.innerHTML = `<i class="ti ti-shield-check text-primary me-2"></i>صلاحيات دور: ${roleLabel}`;
      }

      // إفراغ حقل البحث وتعبئة القائمة كاملة
      if (searchInput) searchInput.value = '';
      renderPermissions(currentPermissions);

      // فتح المودال
      if (modalInstance) {
        modalInstance.show();
      }
    });
  });

  // تصفية الصلاحيات أثناء الكتابة في البحث
  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const term = e.target.value.toLowerCase().trim();
      const filtered = currentPermissions.filter(p => {
        return (p.label && p.label.toLowerCase().includes(term)) || 
               (p.name && p.name.toLowerCase().includes(term)) || 
               (p.description && p.description.toLowerCase().includes(term));
      });
      renderPermissions(filtered);
    });
  }

  // رسم الصلاحيات بداخل المودال بشكل بريميوم
  function renderPermissions(perms) {
    if (!listContainer) return;
    
    if (perms.length === 0) {
      listContainer.innerHTML = `
        <div class="text-center py-4 text-muted" style="font-family: 'Cairo', sans-serif; font-size: 0.9rem;">
          <i class="ti ti-info-circle fs-3 d-block mb-2 text-secondary"></i>
          لا توجد صلاحيات مطابقة للبحث أو معينة لهذا الدور.
        </div>
      `;
      return;
    }

    listContainer.innerHTML = perms.map(p => `
      <div class="permission-item p-3" style="background: var(--ds-surface-muted, #f8fafc); border: 1px solid var(--ds-border, #e5eaf1); border-radius: 8px; display: flex; align-items: start; gap: 12px; transition: all 0.2s;">
        <div class="p-2" style="background: #eef2f6; border-radius: 8px; color: var(--ds-blue-600, #2563eb); display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 36px; height: 36px;">
          <i class="ti ti-key fs-5"></i>
        </div>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between mb-1 gap-2 flex-wrap">
            <span class="fw-bold text-dark" style="font-family: 'Cairo', sans-serif; font-size: 0.9rem; color: var(--ds-text, #0f172a);">${p.label || p.name}</span>
            <span class="badge bg-label-secondary" style="font-size: 0.7rem; font-family: monospace; direction: ltr;">${p.name}</span>
          </div>
          <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem; line-height: 1.4; color: var(--ds-text-muted, #64748b);">${p.description || ''}</p>
        </div>
      </div>
    `).join('');
  }
});
</script>
@endpush
