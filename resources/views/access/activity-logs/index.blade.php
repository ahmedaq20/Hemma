@extends('layouts.app')

@php($pageTitle = __('sidebar.activity_logs'))
@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.activity_logs') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? 'تتبع كافة الحركات والتغييرات التي تمت داخل النظام ومراقبة نشاط المستخدمين.' : 'Track system activity logs, user events, and database changes.' }}</p>
  </div>
</div>

<style>
  .luxury-filter-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
  }
  .luxury-filter-card .form-control, 
  .luxury-filter-card .form-select {
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background-color: #f8fafc;
      padding: 0.6rem 1rem;
      transition: all 0.2s ease-in-out;
  }
  .luxury-filter-card .form-control:focus, 
  .luxury-filter-card .form-select:focus {
      background-color: #ffffff;
      border-color: #447ef2;
      box-shadow: 0 0 0 0.2rem rgba(68, 126, 242, 0.15);
  }
  .luxury-filter-card .form-label {
      font-weight: 600;
      color: #334155;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
  }
  
  /* تنسيق التبويبات الفاخرة في المودال */
  #log-details-modal .nav-tabs .nav-link {
      color: #64748b;
      background: #f8fafc;
      border: 1px solid #e5eaf1 !important;
  }
  #log-details-modal .nav-tabs .nav-link.active {
      color: #ffffff !important;
      background: #2563eb !important;
      border-color: #2563eb !important;
  }
</style>

<div class="luxury-filter-card mb-4">
  <div class="card-header border-bottom-0 pb-0 pt-4 px-4">
    <h5 class="mb-0 d-flex align-items-center gap-2 fw-bold text-dark">
      <div class="avatar avatar-sm d-flex align-items-center justify-content-center rounded-2" style="background-color: rgba(68, 126, 242, 0.1);">
        <i class="ti ti-filter text-primary fs-5"></i>
      </div>
      {{ __('common.filter') }}
    </h5>
  </div>
  <div class="card-body p-4 pt-3">
    <form method="GET" action="{{ route('access.activity-logs.index') }}" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">{{ __('users.title') }}</label>
        <select name="user_id" class="form-select">
          <option value="">{{ __('common.all') }}</option>
          @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) == $user->id)>{{ $user->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">{{ __('dashboard.activity_logs.action') }}</label>
        <input type="text" name="action" class="form-control" value="{{ $filters['action'] ?? '' }}" placeholder="e.g. kitchen.order.delivered">
      </div>
      <div class="col-md-2">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'Date From' }}</label>
        <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'Date To' }}</label>
        <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn w-100 d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); height: calc(2.5rem + 2px);">
          <i class="ti ti-search fs-5"></i>
          <span>{{ __('common.filter') }}</span>
        </button>
      </div>
    </form>
  </div>
</div>

<div class="premium-table-container mt-2">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="25" data-search-placeholder="{{ __('common.search') }}..." data-ajax-url="{{ route('access.activity-logs.data', request()->query()) }}">
      <thead>
        <tr>
          <th data-column="id" class="text-start"><span class="th-content">#</span></th>
          <th data-column="created_at"><span class="th-content">{{ __('common.date') }}</span></th>
          <th data-column="user"><span class="th-content">{{ __('dashboard.activity_logs.user') }}</span></th>
          <th data-column="action"><span class="th-content">{{ __('dashboard.activity_logs.action') }}</span></th>
          <th data-column="model_type"><span class="th-content">{{ __('dashboard.activity_logs.target') }}</span></th>
          <th data-column="model_id"><span class="th-content">ID</span></th>
          <th data-column="ip"><span class="th-content">IP</span></th>
          <th data-column="details" class="no-sort"><span class="th-content">{{ __('common.details') }}</span></th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

{{-- مودال تفاصيل العملية --}}
<div class="modal fade" id="log-details-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- Modal Header --}}
      <div class="modal-header p-4 d-flex align-items-start justify-content-between" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="modal-title fw-bolder mb-1" style="font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-history text-primary me-2"></i>{{ app()->getLocale() === 'ar' ? 'تفاصيل حركة النظام' : 'Activity Log Details' }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'مقارنة التغييرات التفصيلية التي طرأت على الحقول وبيانات المتصفح' : 'Field value diff comparison and user agent client info' }}</p>
        </div>
        <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close" style="position: static !important; transform: none !important; flex-shrink: 0; margin-top: 4px !important;"></button>
      </div>

      <div class="modal-body p-4">
        
        {{-- Tabs Navigation --}}
        <ul class="nav nav-tabs mb-4 gap-2 border-bottom-0" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active border-0 px-4 py-2 fw-semibold" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-tab-pane" type="button" role="tab" aria-selected="true" style="border-radius: 8px; transition: all 0.2s; font-size: 0.9rem;">
              <i class="ti ti-layout-grid me-2 fs-5"></i>{{ app()->getLocale() === 'ar' ? 'جدول مقارنة البيانات (منظم)' : 'Structured Changes Table' }}
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link border-0 px-4 py-2 fw-semibold" id="json-tab" data-bs-toggle="tab" data-bs-target="#json-tab-pane" type="button" role="tab" aria-selected="false" style="border-radius: 8px; transition: all 0.2s; font-size: 0.9rem;">
              <i class="ti ti-code me-2 fs-5"></i>{{ app()->getLocale() === 'ar' ? 'ملف JSON الخام (للمطورين)' : 'Raw JSON Data' }}
            </button>
          </li>
        </ul>

        {{-- Tabs Content --}}
        <div class="tab-content border-0 p-0">
          
          {{-- 1. Table View Pane --}}
          <div class="tab-pane fade show active" id="table-tab-pane" role="tabpanel" tabindex="0">
            <div class="table-responsive border rounded-3 overflow-hidden bg-white mb-2" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4" style="width: 30%; font-size: 0.85rem; font-weight: 700; color: var(--ds-text, #0f172a);">{{ app()->getLocale() === 'ar' ? 'اسم الحقل' : 'Field' }}</th>
                    <th style="width: 35%; font-size: 0.85rem; font-weight: 700; color: #dc2626;">
                      <i class="ti ti-circle-minus me-1"></i>{{ app()->getLocale() === 'ar' ? 'القيمة السابقة' : 'Old Value' }}
                    </th>
                    <th class="pe-4" style="width: 35%; font-size: 0.85rem; font-weight: 700; color: #16a34a;">
                      <i class="ti ti-circle-check me-1"></i>{{ app()->getLocale() === 'ar' ? 'القيمة الجديدة' : 'New Value' }}
                    </th>
                  </tr>
                </thead>
                <tbody id="log-comparison-body">
                </tbody>
              </table>
            </div>
          </div>

          {{-- 2. JSON Raw Pane --}}
          <div class="tab-pane fade" id="json-tab-pane" role="tabpanel" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6">
                <h6 class="fw-bold mb-2 d-flex align-items-center gap-2" style="font-size: 0.9rem; color: #dc2626;">
                  <i class="ti ti-circle-minus fs-5"></i>{{ app()->getLocale() === 'ar' ? 'القيم السابقة (قبل التعديل)' : 'Old Values (Before)' }}
                </h6>
                <pre id="log-old-values" class="mb-0 p-3 bg-light text-dark font-monospace rounded-3 border" style="font-size: 0.85rem; line-height: 1.5; max-height: 350px; overflow-y: auto; color: #1e293b !important; direction: ltr; text-align: left; border-color: var(--ds-border, #e5eaf1) !important;"></pre>
              </div>
              <div class="col-md-6">
                <h6 class="fw-bold mb-2 d-flex align-items-center gap-2" style="font-size: 0.9rem; color: #16a34a;">
                  <i class="ti ti-circle-check fs-5"></i>{{ app()->getLocale() === 'ar' ? 'القيم الجديدة (بعد التعديل)' : 'New Values (After)' }}
                </h6>
                <pre id="log-new-values" class="mb-0 p-3 bg-light text-dark font-monospace rounded-3 border" style="font-size: 0.85rem; line-height: 1.5; max-height: 350px; overflow-y: auto; color: #1e293b !important; direction: ltr; text-align: left; border-color: var(--ds-border, #e5eaf1) !important;"></pre>
              </div>
            </div>
          </div>

        </div>

        {{-- متصفح وجهاز المستخدم --}}
        <div class="mt-4">
          <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3" style="border-color: var(--ds-border, #e5eaf1) !important;">
            <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; flex-shrink: 0; border-color: var(--ds-border, #e5eaf1) !important;">
              <i class="ti ti-brand-chrome fs-3 text-secondary"></i>
            </div>
            <div class="w-100 overflow-hidden">
              <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'بيانات متصفح وجهاز المستخدم (User Agent)' : 'Client Browser & Device (User Agent)' }}</small>
              <code id="log-user-agent" class="d-block font-monospace text-truncate text-secondary" style="font-size: 0.825rem; direction: ltr; text-align: left;"></code>
            </div>
          </div>
        </div>

      </div>

      {{-- Modal Footer --}}
      <div class="modal-footer p-4 d-flex justify-content-end align-items-center" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
        <button type="button" class="btn btn-label-secondary px-4 py-2 border-0" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">
          <i class="ti ti-x me-1"></i>{{ __('common.close') }}
        </button>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const modalElement = document.getElementById('log-details-modal');
      const oldValuesElement = document.getElementById('log-old-values');
      const newValuesElement = document.getElementById('log-new-values');
      const userAgentElement = document.getElementById('log-user-agent');
      const modal = new bootstrap.Modal(modalElement);
      const isArabic = {{ app()->getLocale() === 'ar' ? 'true' : 'false' }};

      const fieldLabels = isArabic ? {
        id: 'المعرف الرقمي',
        name: 'الاسم التقني',
        first_name: 'الاسم الأول',
        second_name: 'اسم الأب',
        third_name: 'اسم الجد',
        last_name: 'العائلة / اللقب',
        full_name: 'الاسم الكامل',
        display_name: 'الاسم المعروض',
        id_number: 'رقم الهوية',
        job_title: 'المسمى الوظيفي',
        school_id: 'المدرسة / المؤسسة',
        previous_school: 'المؤسسة السابقة',
        created_at: 'تاريخ الإنشاء',
        updated_at: 'تاريخ التحديث',
        email: 'البريد الإلكتروني',
        phone: 'رقم الهاتف',
        status: 'الحالة',
        role: 'الدور',
        permissions: 'الصلاحيات',
        password: 'كلمة المرور'
      } : {
        id: 'ID',
        name: 'Name / Key',
        first_name: 'First Name',
        second_name: 'Father Name',
        third_name: 'Grandfather Name',
        last_name: 'Last Name',
        full_name: 'Full Name',
        display_name: 'Display Name',
        id_number: 'National ID',
        job_title: 'Job Title',
        school_id: 'School / Institution',
        previous_school: 'Previous Institution',
        created_at: 'Created At',
        updated_at: 'Updated At',
        email: 'Email',
        phone: 'Phone',
        status: 'Status',
        role: 'Role',
        permissions: 'Permissions',
        password: 'Password'
      };

      function stringify(value) {
        return JSON.stringify(value ?? {}, null, 2);
      }

      function formatValue(val) {
        if (val === null || val === undefined) {
          return `<span class="text-muted" style="font-weight: 500;">—</span>`;
        }
        if (typeof val === 'boolean') {
          return val 
            ? `<span class="badge bg-label-success px-2 py-1 rounded" style="font-size: 0.75rem;">${isArabic ? 'نعم (True)' : 'True'}</span>`
            : `<span class="badge bg-label-danger px-2 py-1 rounded" style="font-size: 0.75rem;">${isArabic ? 'لا (False)' : 'False'}</span>`;
        }
        if (typeof val === 'object') {
          return `<code class="small text-secondary font-monospace" style="font-size: 0.75rem; word-break: break-all; direction: ltr; text-align: left;">${JSON.stringify(val)}</code>`;
        }
        return `<span style="word-break: break-all; direction: auto;">${val}</span>`;
      }

      function renderComparisonTable(oldVals, newVals) {
        const tbody = document.getElementById('log-comparison-body');
        if (!tbody) return;

        const keys = Array.from(new Set([
          ...Object.keys(oldVals || {}),
          ...Object.keys(newVals || {})
        ]));

        if (keys.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="3" class="text-center py-5 text-muted">
                <i class="ti ti-info-circle fs-2 d-block mb-2 text-secondary"></i>
                ${isArabic ? 'لا توجد قيم أو حقول معدلة في هذه العملية.' : 'No modified fields or values in this event.'}
              </td>
            </tr>
          `;
          return;
        }

        let html = '';
        keys.forEach(key => {
          const oldVal = oldVals[key];
          const newVal = newVals[key];
          const isChanged = JSON.stringify(oldVal) !== JSON.stringify(newVal);

          html += `
            <tr style="${isChanged ? 'background-color: rgba(37, 99, 235, 0.025);' : ''}">
              <td class="ps-4 py-3">
                <span class="fw-bold" style="color: var(--ds-text, #0f172a); font-size: 0.875rem;">
                  ${fieldLabels[key] || key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}
                </span>
                <code class="text-muted d-block font-monospace mt-0.5" style="font-size: 0.7rem; font-weight: normal;">${key}</code>
              </td>
              <td class="py-3">
                <div class="p-2 rounded text-danger" style="${isChanged ? 'background: #fef2f2; border: 1px solid #fee2e2;' : ''} font-size: 0.85rem; font-weight: 500;">
                  ${formatValue(oldVal)}
                </div>
              </td>
              <td class="pe-4 py-3">
                <div class="p-2 rounded text-success" style="${isChanged ? 'background: #f0fdf4; border: 1px solid #dcfce7;' : ''} font-size: 0.85rem; font-weight: 500;">
                  ${formatValue(newVal)}
                </div>
              </td>
            </tr>
          `;
        });

        tbody.innerHTML = html;
      }

      document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-log-details-btn]');
        if (!button) {
          return;
        }

        const tableTab = document.getElementById('table-tab');
        if (tableTab) {
          const tabTrigger = new bootstrap.Tab(tableTab);
          tabTrigger.show();
        }

        const payload = {
          old_values: JSON.parse(button.getAttribute('data-old-values') || '{}'),
          new_values: JSON.parse(button.getAttribute('data-new-values') || '{}'),
          user_agent: button.getAttribute('data-user-agent') || '-',
        };

        renderComparisonTable(payload.old_values, payload.new_values);
        oldValuesElement.textContent = stringify(payload.old_values);
        newValuesElement.textContent = stringify(payload.new_values);
        userAgentElement.textContent = payload.user_agent || '-';

        modal.show();
      });
    });
  </script>
@endpush
