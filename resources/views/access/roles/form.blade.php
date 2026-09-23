@extends('layouts.app')

@php
  $accessLabel = \App\Support\AccessLabel::class;
  $pageTitle = $role->exists 
    ? __('common.edit') . ' ' . __('sidebar.roles') . ': ' . $accessLabel::role($role->name) 
    : __('permission.role-create');
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-10 col-xl-9 mx-auto">

    <form action="{{ $role->exists ? route('access.roles.update', $role) : route('access.roles.store') }}" method="POST">
      @csrf
      @if ($role->exists)
        @method('PUT')
      @endif

      <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">

        {{-- ── Header ── --}}
        <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
          <div>
            <h5 class="card-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
              <i class="ti ti-shield-lock me-2 text-primary"></i>{{ $pageTitle }}
            </h5>
            <p class="mb-0 small" style="font-size: 0.85rem; line-height: 1.5; color: var(--ds-text-muted, #64748b);">
              {{ $role->exists ? (app()->getLocale() === 'ar' ? 'قم بتعديل الاسم البرمجي وإدارة الصلاحيات الممنوحة لهذا الدور الوظيفي' : 'Update internal role identifier and manage permissions granted to this role') : (app()->getLocale() === 'ar' ? 'أنشئ دوراً وظيفياً جديداً وحدد صلاحيات الوصول المناسبة له' : 'Create a new role and configure granted access permissions') }}
            </p>
          </div>
          <a href="{{ route('access.roles.index') }}" class="btn btn-sm btn-label-secondary" style="font-weight: 600;">
            <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
          </a>
        </div>

        <div class="card-body p-4">

          {{-- ══════════ البيانات الأساسية ══════════ --}}
          <div class="row mb-5">
            <div class="col-md-8">
              <label class="form-label fw-semibold" for="role-name-input" style="color: var(--ds-text-soft, #334155); font-size: 0.95rem;">
                {{ app()->getLocale() === 'ar' ? 'المعرف الداخلي للدور (اسم برمجي فريد)' : 'Role Identifier (Unique Machine Name)' }} <span class="text-danger">*</span>
              </label>
              <input class="form-control @error('name') is-invalid @enderror"
                     id="role-name-input" 
                     name="name"
                     value="{{ old('name', $role->name) }}"
                     placeholder="e.g. relief-director"
                     required
                     dir="ltr"
                     style="font-family: monospace; font-size: 1rem; border-radius: 8px;" />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="text-muted mt-1 d-block" style="font-size: 0.8rem;">
                {{ app()->getLocale() === 'ar' ? 'أدخل اسمًا داخلياً بالإنجليزية والأحرف الصغيرة، يُستخدم للربط البرمجي.' : 'Enter an internal lowercase English identifier used for system permission checks.' }}
                @if ($role->exists)
                  <br>{{ app()->getLocale() === 'ar' ? 'الاسم الظاهر الحالي للنظام:' : 'Current Display Name:' }} <strong class="text-primary">{{ $accessLabel::role($role->name) }}</strong>
                @endif
              </small>
            </div>
          </div>

          <hr class="my-4" style="border-top: 1px solid var(--ds-border, #e5eaf1);">

          {{-- ══════════ الصلاحيات والتحكم ══════════ --}}
          <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
            <div>
              <h6 class="fw-bold mb-1" style="font-size: 1rem; color: var(--ds-text, #0f172a);">
                <i class="ti ti-key text-primary me-1"></i>{{ app()->getLocale() === 'ar' ? 'صلاحيات الوصول والتحكم' : 'Access & Permissions' }}
              </h6>
              <p class="mb-0 text-muted small" style="font-size: 0.825rem;">
                {{ app()->getLocale() === 'ar' ? 'حدد الصلاحيات المتاحة لهذا الدور الوظيفي، يمكنك تصفية الصلاحيات بالبحث الفوري أدناه.' : 'Select permissions granted to this role. Use the search bar below for quick filtering.' }}
              </p>
            </div>

            {{-- خيار تحديد الكل --}}
            <div class="form-check m-0 p-3 rounded border d-flex align-items-center gap-2 cursor-pointer bg-light" style="min-width: 150px; border-radius: 8px !important;">
              <input class="form-check-input select-all-perms cursor-pointer m-0"
                     type="checkbox"
                     id="selectAllPerms"
                     data-target="role"
                     @checked($role->exists && $role->permissions->count() === $permissions->count() && $permissions->count() > 0)
                     style="width: 19px; height: 19px;">
              <label class="form-check-label fw-bold cursor-pointer mb-0" for="selectAllPerms" style="font-size: 0.9rem; color: var(--ds-text, #0f172a);">
                {{ app()->getLocale() === 'ar' ? 'تحديد الكل' : 'Select All' }}
              </label>
            </div>
          </div>

          {{-- شريط البحث عن صلاحية --}}
          <div class="input-group mb-4" style="border-radius: 8px; overflow: hidden; border: 1px solid var(--ds-border, #e5eaf1); background: #ffffff;">
            <span class="input-group-text bg-white border-0"><i class="ti ti-search text-muted"></i></span>
            <input type="text" id="permissionFilter" class="form-control border-0 ps-0" placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بسرعة عن صلاحية معينة...' : 'Search permissions...' }}" style="font-size: 0.9rem; box-shadow: none !important;">
          </div>

          {{-- شبكة الصلاحيات --}}
          <div class="row g-3" id="permissionsGrid">
            @foreach ($permissions as $permission)
              <div class="col-md-6 permission-card-wrapper" 
                   data-search-terms="{{ strtolower($permission->name . ' ' . $accessLabel::permission($permission->name) . ' ' . $accessLabel::permissionDescription($permission->name)) }}">
                <div class="role-card border rounded p-3 h-100 {{ $role->exists && $role->permissions->contains('id', $permission->id) ? 'border-primary' : '' }}" 
                     style="border-radius: 8px !important; transition: all 0.2s; background: var(--ds-surface, #ffffff); border: 1px solid {{ $role->exists && $role->permissions->contains('id', $permission->id) ? 'var(--ds-blue-600, #2563eb)' : 'var(--ds-border, #e5eaf1)' }} !important;">
                  <label class="w-100 cursor-pointer m-0" for="perm-{{ $permission->id }}">
                    <div class="d-flex align-items-start gap-3">
                      
                      {{-- Checkbox --}}
                      <input class="form-check-input role-checkbox perm-checkbox-role m-0 mt-1"
                             type="checkbox"
                             name="permissions[]"
                             value="{{ $permission->name }}"
                             id="perm-{{ $permission->id }}"
                             @checked($role->exists && $role->permissions->contains('id', $permission->id))
                             style="width: 18px; height: 18px; cursor: pointer; flex-shrink: 0;" />
                      
                      {{-- Content --}}
                      <div class="w-100">
                        <div class="d-flex align-items-center justify-content-between mb-1 gap-2 flex-wrap">
                          <span class="fw-bold text-heading" style="font-size: 0.925rem; color: var(--ds-text, #0f172a);">{{ $accessLabel::permission($permission->name) }}</span>
                          <span class="badge bg-label-secondary" style="font-size: 0.7rem; font-family: monospace;">{{ $permission->name }}</span>
                        </div>
                        <p class="mb-0 text-muted small" style="font-size: 0.8rem; line-height: 1.4; color: var(--ds-text-muted, #64748b);">{{ $accessLabel::permissionDescription($permission->name) }}</p>
                      </div>

                    </div>
                  </label>
                </div>
              </div>
            @endforeach
          </div>

          {{-- رسالة لا توجد نتائج للبحث --}}
          <div id="noResultsMsg" class="text-center py-5 text-muted d-none" style="font-size: 0.95rem;">
            <i class="ti ti-info-circle fs-2 d-block mb-2 text-secondary"></i>
            {{ app()->getLocale() === 'ar' ? 'عذراً، لم نجد صلاحيات تطابق كلمة البحث المدخلة.' : 'Sorry, no permissions matched your search.' }}
          </div>

        </div>

        {{-- ── Footer ── --}}
        <div class="card-footer p-4 d-flex justify-content-between align-items-center gap-2" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
          <a href="{{ route('access.roles.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
            <i class="ti ti-x me-1"></i>{{ __('common.cancel') }}
          </a>
          <button type="submit" class="btn px-4 py-2 border-0" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s; background: var(--ds-blue-600, #2563eb); color: #ffffff;">
            <i class="ti ti-device-floppy me-1"></i>{{ __('common.save_changes') }}
          </button>
        </div>

      </div>
    </form>

  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const selectAll = document.getElementById('selectAllPerms');
  const checkboxes = document.querySelectorAll('.perm-checkbox-role');
  const searchInput = document.getElementById('permissionFilter');
  const cardWrappers = document.querySelectorAll('.permission-card-wrapper');
  const noResultsMsg = document.getElementById('noResultsMsg');

  // تحديد/إلغاء اختيار الكل
  if (selectAll) {
    selectAll.addEventListener('change', function () {
      const isChecked = this.checked;
      checkboxes.forEach(cb => {
        const wrapper = cb.closest('.permission-card-wrapper');
        if (wrapper && !wrapper.classList.contains('d-none')) {
          cb.checked = isChecked;
          
          const card = cb.closest('.role-card');
          if (card) {
            if (isChecked) {
              card.classList.add('border-primary');
              card.style.borderColor = 'var(--ds-blue-600, #2563eb)';
            } else {
              card.classList.remove('border-primary');
              card.style.borderColor = 'var(--ds-border, #e5eaf1)';
            }
          }
        }
      });
    });
  }

  checkboxes.forEach(chk => {
    chk.addEventListener('change', function() {
      const card = this.closest('.role-card');
      if (card) {
        if (this.checked) {
          card.classList.add('border-primary');
          card.style.borderColor = 'var(--ds-blue-600, #2563eb)';
        } else {
          card.classList.remove('border-primary');
          card.style.borderColor = 'var(--ds-border, #e5eaf1)';
        }
      }
      
      if (selectAll) {
        let allChecked = true;
        let someChecked = false;
        
        checkboxes.forEach(cb => {
          const wrapper = cb.closest('.permission-card-wrapper');
          if (wrapper && !wrapper.classList.contains('d-none')) {
            if (cb.checked) {
              someChecked = true;
            } else {
              allChecked = false;
            }
          }
        });
        
        selectAll.checked = allChecked;
        selectAll.indeterminate = !allChecked && someChecked;
      }
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const term = e.target.value.toLowerCase().trim();
      let matchCount = 0;

      cardWrappers.forEach(wrap => {
        const searchText = wrap.getAttribute('data-search-terms') || '';
        if (searchText.includes(term)) {
          wrap.classList.remove('d-none');
          matchCount++;
        } else {
          wrap.classList.add('d-none');
        }
      });

      if (matchCount === 0) {
        noResultsMsg.classList.remove('d-none');
      } else {
        noResultsMsg.classList.add('d-none');
      }
      
      if (selectAll) {
        let allChecked = true;
        let someChecked = false;
        let visibleCount = 0;
        
        checkboxes.forEach(cb => {
          const wrapper = cb.closest('.permission-card-wrapper');
          if (wrapper && !wrapper.classList.contains('d-none')) {
            visibleCount++;
            if (cb.checked) {
              someChecked = true;
            } else {
              allChecked = false;
            }
          }
        });
        
        selectAll.checked = visibleCount > 0 && allChecked;
        selectAll.indeterminate = visibleCount > 0 && !allChecked && someChecked;
      }
    });
  }
});
</script>
@endpush
