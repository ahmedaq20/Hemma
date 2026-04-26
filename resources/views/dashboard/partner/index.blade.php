@extends('layouts.dashboard')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     PARTNERS TABLE CARD
═══════════════════════════════════════════════════════ --}}
<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <table class="datatables-partners table">
            <thead>
                <tr>
                    <th></th>{{-- responsive control --}}
                    <th></th>{{-- checkbox --}}
                    <th>الشريك / المنظمة</th>
                    <th>نوع الشراكة</th>
                    <th>الموقع الإلكتروني</th>
                    <th>ملاحظات</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     ADD / EDIT OFFCANVAS
═══════════════════════════════════════════════════════ --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="partnerOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="offcanvasTitle">إضافة شريك جديد</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body flex-grow-1">
        <form id="partnerForm" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" id="partnerId" name="_partner_id" value="">

            {{-- Name --}}
            <div class="mb-4">
                <label class="form-label" for="pName">اسم الشريك / المنظمة <span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-building-community"></i></span>
                    <input type="text" id="pName" name="name" class="form-control"
                           placeholder="مؤسسة مساعدة" required>
                </div>
                <div class="invalid-feedback" id="nameError"></div>
            </div>

            {{-- Type --}}
            <div class="mb-4">
                <label class="form-label" for="pType">نوع الشراكة <span class="text-danger">*</span></label>
                <select id="pType" name="type" class="form-select" required>
                    <option value="">-- اختر --</option>
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback" id="typeError"></div>
            </div>

            {{-- Website --}}
            <div class="mb-4">
                <label class="form-label" for="pWebsite">الموقع الإلكتروني</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-world"></i></span>
                    <input type="url" id="pWebsite" name="website" class="form-control"
                           placeholder="https://example.org">
                </div>
                <div class="invalid-feedback" id="websiteError"></div>
            </div>

            {{-- Note --}}
            <div class="mb-4">
                <label class="form-label" for="pNote">ملاحظات</label>
                <textarea id="pNote" name="note" rows="3" class="form-control"
                          placeholder="معلومات إضافية عن الشريك..."></textarea>
            </div>

            {{-- Active Status --}}
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="pActive" name="is_active" value="1" checked>
                    <label class="form-check-label" for="pActive">شريك نشط</label>
                </div>
            </div>

            {{-- Logo --}}
            <div class="mb-5">
                <label class="form-label d-block">شعار المنظمة</label>
                <div class="d-flex align-items-start gap-4">
                    <div class="avatar avatar-xl">
                        <img id="logoPreview"
                             src="{{ asset('assets/img/logo.jpg') }}"
                             alt="شعار"
                             class="rounded w-px-80 h-px-80 object-fit-contain border">
                    </div>
                    <div>
                        <label for="pLogo" class="btn btn-sm btn-label-primary mb-2" tabindex="0">
                            <i class="ti ti-upload me-1"></i> رفع شعار
                            <input type="file" id="pLogo" name="logo" class="d-none"
                                   accept="image/jpeg,image/png,image/webp">
                        </label>
                        <div class="text-muted small">JPG أو PNG أو WebP، الحد الأقصى 2MB</div>
                    </div>
                </div>
                <div class="invalid-feedback d-block" id="logoError"></div>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <span id="submitText"><i class="ti ti-device-floppy me-1"></i> حفظ</span>
                    <span id="submitSpinner" class="d-none spinner-border spinner-border-sm" role="status"></span>
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">إلغاء</button>
            </div>
        </form>
    </div>
</div>

@endsection


@section('js')
<script>
'use strict';

const CSRF  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const STORE_URL   = '{{ route("partners.store") }}';
const UPDATE_URL  = (id) => `/partners/${id}/update`;
const DESTROY_URL = (id) => `/partners/${id}`;

// ── Helpers ──────────────────────────────────────────────────────────
function showFieldError(fieldId, message) {
    const el = document.getElementById(fieldId);
    if (el) { el.textContent = message; el.style.display = 'block'; }
}
function clearErrors() {
    ['nameError','typeError','websiteError','logoError'].forEach(id => {
        const el = document.getElementById(id);
        if (el) { el.textContent = ''; el.style.display = 'none'; }
    });
    document.querySelectorAll('#partnerForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
}
function setLoading(loading) {
    document.getElementById('submitText').classList.toggle('d-none', loading);
    document.getElementById('submitSpinner').classList.toggle('d-none', !loading);
    document.getElementById('submitBtn').disabled = loading;
}

// ── DataTable ────────────────────────────────────────────────────────
$(function () {
    const table = $('.datatables-partners').DataTable({
        ajax: { url: '{{ route("partners.json") }}', dataSrc: '' },
        columns: [
            { data: null },           // responsive control
            { data: null },           // checkbox
            { data: 'name' },         // name + logo
            { data: 'type_label' },   // type
            { data: 'website' },      // website
            { data: 'note' },         // note
            { data: 'is_active' },    // status
            { data: null },           // actions
        ],
        columnDefs: [
            // Responsive control
            { targets: 0, className: 'control', orderable: false, searchable: false, responsivePriority: 2,
              render: () => '' },
            // Checkbox
            { targets: 1, orderable: false, searchable: false,
              render: () => '<input type="checkbox" class="dt-checkboxes form-check-input">' },
            // Name + Logo
            { targets: 2, responsivePriority: 1,
              render(data, type, row) {
                const initials = row.name.split(' ').map(w => w[0] || '').slice(0,2).join('').toUpperCase();
                const colors   = ['primary','success','info','warning','danger','secondary'];
                const color    = colors[row.id % colors.length];
                const avatar   = row.logo
                    ? `<img src="${row.logo}" alt="logo" class="rounded-circle w-px-32 h-px-32 object-fit-cover">`
                    : `<span class="avatar-initial rounded-circle bg-label-${color}">${initials}</span>`;
                return `<div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">${avatar}</div>
                            <div>
                                <h6 class="mb-0">${row.name}</h6>
                                ${row.website ? `<small class="text-muted">${row.website}</small>` : ''}
                            </div>
                        </div>`;
              }
            },
            // Type badge
            { targets: 3,
              render(data, type, row) {
                const map = { financial:'success', executive:'primary', technical:'info', media:'warning', other:'secondary' };
                const c   = map[row.type] || 'secondary';
                return `<span class="badge bg-label-${c}">${data}</span>`;
              }
            },
            // Website
            { targets: 4,
              render(data) {
                return data ? `<a href="${data}" target="_blank" class="text-primary text-truncate d-inline-block" style="max-width:160px">${data}</a>` : '—';
              }
            },
            // Note
            { targets: 5,
              render(data) {
                return data
                    ? `<span class="text-truncate d-inline-block" style="max-width:200px" title="${data}">${data}</span>`
                    : '—';
              }
            },
            // Status
            { targets: 6, orderable: false,
              render(data) {
                return data
                    ? '<span class="badge bg-label-success"><i class="ti ti-circle-check ti-xs me-1"></i>نشط</span>'
                    : '<span class="badge bg-label-secondary"><i class="ti ti-circle-x ti-xs me-1"></i>غير نشط</span>';
              }
            },
            // Actions
            { targets: 7, orderable: false, searchable: false,
              render(data, type, row) {
                return `
                    <div class="d-flex align-items-center gap-1">
                        <button class="btn btn-sm btn-icon btn-text-primary btn-edit" data-row='${JSON.stringify(row)}' title="تعديل">
                            <i class="ti ti-pencil ti-md"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-text-danger btn-delete" data-id="${row.id}" data-name="${row.name}" title="حذف">
                            <i class="ti ti-trash ti-md"></i>
                        </button>
                    </div>`;
              }
            },
        ],
        order: [[2, 'asc']],
        dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-6 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end mt-n6 mt-md-0"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        displayLength: 10,
        lengthMenu: [7, 10, 25, 50],
        language: {
            paginate: {
                next: '<i class="ti ti-chevron-right ti-sm"></i>',
                previous: '<i class="ti ti-chevron-left ti-sm"></i>'
            },
            search: 'بحث:',
            lengthMenu: 'عرض _MENU_',
            info: 'عرض _START_ إلى _END_ من _TOTAL_ شريك',
            emptyTable: 'لا يوجد شركاء مضافون بعد',
        },
        buttons: [
            {
                extend: 'collection',
                className: 'btn btn-label-secondary dropdown-toggle me-4 waves-effect waves-light',
                text: '<i class="ti ti-file-export ti-xs me-sm-1"></i><span class="d-none d-sm-inline-block">تصدير</span>',
                buttons: [
                    { extend: 'print',  text: '<i class="ti ti-printer me-1"></i>طباعة',  className: 'dropdown-item', exportOptions: { columns: [2,3,4,5,6] } },
                    { extend: 'csv',    text: '<i class="ti ti-file-text me-1"></i>CSV',   className: 'dropdown-item', exportOptions: { columns: [2,3,4,5,6] } },
                    { extend: 'excel',  text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel', className: 'dropdown-item', exportOptions: { columns: [2,3,4,5,6] } },
                    { extend: 'pdf',    text: '<i class="ti ti-file-description me-1"></i>PDF',   className: 'dropdown-item', exportOptions: { columns: [2,3,4,5,6] } },
                    { extend: 'copy',   text: '<i class="ti ti-copy me-1"></i>نسخ',        className: 'dropdown-item', exportOptions: { columns: [2,3,4,5,6] } },
                ]
            },
            {
                text: '<i class="ti ti-plus me-sm-1"></i><span class="d-none d-sm-inline-block">إضافة شريك</span>',
                className: 'btn btn-primary waves-effect waves-light',
                action() { openAddForm(); }
            }
        ],
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: row => 'تفاصيل: ' + row.data()['name']
                }),
                type: 'column',
                renderer: $.fn.dataTable.Responsive.renderer.tableAll({ tableClass: 'table' })
            }
        },
        initComplete() {
            $('.card-header').after('<hr class="my-0">');
            $('div.head-label').html('<h5 class="card-title mb-0">الشركاء والداعمون</h5>');
        }
    });

    // ── Edit button ────────────────────────────────────────────────
    $(document).on('click', '.btn-edit', function () {
        const row = $(this).data('row');
        openEditForm(row);
    });

    // ── Delete button ──────────────────────────────────────────────
    $(document).on('click', '.btn-delete', function () {
        const id   = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: `حذف "${name}"؟`,
            text: 'لن تتمكن من التراجع عن هذا الإجراء!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء',
            customClass: {
                confirmButton: 'btn btn-danger me-3 waves-effect waves-light',
                cancelButton: 'btn btn-label-secondary waves-effect waves-light',
            },
            buttonsStyling: false,
        }).then(result => {
            if (!result.isConfirmed) return;
            fetch(DESTROY_URL(id), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'تم الحذف', text: data.message, timer: 2000, showConfirmButton: false });
                } else {
                    Swal.fire({ icon: 'error', title: 'خطأ', text: data.message || 'فشل الحذف' });
                }
            })
            .catch(() => Swal.fire({ icon: 'error', title: 'خطأ في الاتصال' }));
        });
    });

    // ── Filter --------------------------------------------------
    setTimeout(() => {
        $('.dataTables_filter .form-control').removeClass('form-control-sm');
        $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 300);

    // ── Form submit ────────────────────────────────────────────────
    document.getElementById('partnerForm').addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();
        setLoading(true);

        const id  = document.getElementById('partnerId').value;
        const url = id ? UPDATE_URL(id) : STORE_URL;

        const formData = new FormData(this);

        fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: formData,
        })
        .then(r => r.json())
        .then(data => {
            setLoading(false);
            if (data.success) {
                bootstrap.Offcanvas.getInstance(document.getElementById('partnerOffcanvas')).hide();
                table.ajax.reload(null, false);
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false,
                });
            } else if (data.errors) {
                // Laravel validation errors
                const map = { name:'nameError', type:'typeError', website:'websiteError', logo:'logoError' };
                Object.entries(data.errors).forEach(([field, msgs]) => {
                    if (map[field]) showFieldError(map[field], msgs[0]);
                });
            } else {
                Swal.fire({ icon: 'error', title: 'خطأ', text: data.message || 'حدث خطأ غير متوقع' });
            }
        })
        .catch(() => {
            setLoading(false);
            Swal.fire({ icon: 'error', title: 'خطأ في الاتصال بالخادم' });
        });
    });
});

// ── Open ADD form ────────────────────────────────────────────────
function openAddForm() {
    document.getElementById('offcanvasTitle').textContent = 'إضافة شريك جديد';
    document.getElementById('partnerForm').reset();
    document.getElementById('partnerId').value = '';
    document.getElementById('pActive').checked = true;
    document.getElementById('logoPreview').src = '{{ asset("assets/img/logo.jpg") }}';
    clearErrors();
    new bootstrap.Offcanvas(document.getElementById('partnerOffcanvas')).show();
}

// ── Open EDIT form ───────────────────────────────────────────────
function openEditForm(row) {
    document.getElementById('offcanvasTitle').textContent = 'تعديل بيانات الشريك';
    document.getElementById('partnerId').value  = row.id;
    document.getElementById('pName').value      = row.name    || '';
    document.getElementById('pType').value      = row.type    || '';
    document.getElementById('pWebsite').value   = row.website || '';
    document.getElementById('pNote').value      = row.note    || '';
    document.getElementById('pActive').checked  = row.is_active;
    document.getElementById('logoPreview').src  = row.logo || '{{ asset("assets/img/logo.jpg") }}';
    clearErrors();
    new bootstrap.Offcanvas(document.getElementById('partnerOffcanvas')).show();
}

// ── Logo preview ─────────────────────────────────────────────────
document.getElementById('pLogo').addEventListener('change', function () {
    if (this.files[0]) {
        document.getElementById('logoPreview').src = URL.createObjectURL(this.files[0]);
    }
});
</script>
@endsection
