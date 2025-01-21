@extends('layouts.dashboard')

@section('css')

@endsection

@section('content')

    <!-- DataTable with Buttons -->
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table">
                <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>الأسم</th>
                    <th>ملاحظات</th>
                    <th></th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- Modal to add new record -->
    <div class="offcanvas offcanvas-end" id="add-new-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="exampleModalLabel">منظمة جديدة</h5>
            <button
                type="button"
                class="btn-close text-reset"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="add-new-record pt-0 row g-2" id="form-add-new-record" onsubmit="return false">
                <div class="col-sm-12">
                    <label class="form-label" for="name">الأسم</label>
                    <div class="input-group input-group-merge">
                        <span id="name2" class="input-group-text"><i class="ti ti-school"></i></span>
                        <input
                            type="text"
                            id="name"
                            class="form-control dt-name"
                            name="name"
                            placeholder="مدرسة الأوائل"
                            aria-label="مدرسة الأوائل"
                            aria-describedby="name2" />
                    </div>
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="note">ملاحظات</label>
                    <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti ti-note"></i></span>
                        <textarea name="note" id="note" rows="2" placeholder="ملاحظات"
                                  aria-label="ملاحظات" class="form-control dt-note"></textarea>
                    </div>

                </div>

                <div class="col-sm-12 mb-5">
                    <label class="form-label mb-4">شعار المنظمة</label>
                    <div class="d-flex align-items-start gap-6">
                        <img
                            src="{{ asset('assets/img/logo.jpg') }}"
                            alt="logo school"
                            class="d-block w-px-100 h-px-100 rounded"
                            id="uploadedLogo" />
                        <div class="button-wrapper">
                            <label for="logo" class="btn btn-primary me-3 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">اضافة شعار <i class="ti ti-upload ms-1"></i></span>
                                <i class="ti ti-upload d-block d-sm-none"></i>
                                <input
                                    type="file"
                                    name="logo"
                                    id="logo"
                                    class="school-logo-input dt-logo"
                                    hidden
                                    accept="image/png, image/jpeg" />
                            </label>
                            <div>مسموح بصيغ  JPG, PNG. أقصى حجم 5MB</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary data-submit me-sm-4 me-1">حفظ</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">إالغاء</button>
                </div>
            </form>
        </div>
    </div>
    <!--/ DataTable with Buttons -->
@endsection

@section('js')

    <script !src="">
        'use strict';

        let fv, offCanvasEl;
        let areasData = 'api/all-partners';

        document.addEventListener('DOMContentLoaded', function (e) {
            (function () {
                const formAddNewRecord = document.getElementById('form-add-new-record');

                setTimeout(() => {
                    const newRecord = document.querySelector('.create-new'),
                        offCanvasElement = document.querySelector('#add-new-record');

                    // To open offCanvas, to add new record
                    if (newRecord) {
                        newRecord.addEventListener('click', function () {
                            offCanvasEl = new bootstrap.Offcanvas(offCanvasElement);
                            // Empty fields on offCanvas open
                            (offCanvasElement.querySelector('.dt-name').value = ''),
                                (offCanvasElement.querySelector('.dt-note').value = '');
                            // Open offCanvas with form
                            offCanvasEl.show();
                        });
                    }
                }, 200);

                // Form validation for Add new record
                fv = FormValidation.formValidation(formAddNewRecord, {
                    fields: {
                        basicFullname: {
                            validators: {
                                notEmpty: {
                                    message: 'The name is required'
                                }
                            }
                        },
                        basicPost: {
                            validators: {
                                notEmpty: {
                                    message: 'Post field is required'
                                }
                            }
                        },
                        basicEmail: {
                            validators: {
                                notEmpty: {
                                    message: 'The Email is required'
                                },
                                emailAddress: {
                                    message: 'The value is not a valid email address'
                                }
                            }
                        },
                        basicDate: {
                            validators: {
                                notEmpty: {
                                    message: 'Joining Date is required'
                                },
                                date: {
                                    format: 'MM/DD/YYYY',
                                    message: 'The value is not a valid date'
                                }
                            }
                        },
                        basicSalary: {
                            validators: {
                                notEmpty: {
                                    message: 'Basic Salary is required'
                                }
                            }
                        }
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap5: new FormValidation.plugins.Bootstrap5({
                            // Use this for enabling/changing valid/invalid class
                            // eleInvalidClass: '',
                            eleValidClass: '',
                            rowSelector: '.col-sm-12'
                        }),
                        submitButton: new FormValidation.plugins.SubmitButton(),
                        // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        autoFocus: new FormValidation.plugins.AutoFocus()
                    },
                    init: instance => {
                        instance.on('plugins.message.placed', function (e) {
                            if (e.element.parentElement.classList.contains('input-group')) {
                                e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                            }
                        });
                    }
                });

                // FlatPickr Initialization & Validation
                const flatpickrDate = document.querySelector('[name="basicDate"]');

                if (flatpickrDate) {
                    flatpickrDate.flatpickr({
                        enableTime: false,
                        // See https://flatpickr.js.org/formatting/
                        dateFormat: 'm/d/Y',
                        // After selecting a date, we need to revalidate the field
                        onChange: function () {
                            fv.revalidateField('basicDate');
                        }
                    });
                }
            })();
        });

        // datatable (jquery)
        $(function () {
            var dt_basic_table = $('.datatables-basic'), dt_basic;

            // DataTable with buttons
            // --------------------------------------------------------------------

            if (dt_basic_table.length) {
                dt_basic = dt_basic_table.DataTable({
                    ajax: {
                        url: areasData,
                        dataSrc: '' // Use '' if the response is an array
                    },
                    columns: [
                        { data: '' },
                        { data: 'id' },
                        { data: 'name' },
                        { data: 'note' },
                        { data: '' }
                    ],
                    columnDefs: [
                        {
                            // For Responsive
                            className: 'control',
                            orderable: false,
                            searchable: false,
                            responsivePriority: 2,
                            targets: 0,
                            render: function (data, type, full, meta) {
                                return '';
                            }
                        },
                        {
                            // For Checkboxes
                            targets: 1,
                            orderable: true,
                            searchable: true,
                            responsivePriority: 3,
                            checkboxes: true,
                            render: function () {
                                return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                            },
                            checkboxes: {
                                selectAllRender: '<input type="checkbox" class="form-check-input">'
                            }
                        },
                        {
                            // Avatar image/badge, Name and post
                            targets: 2,
                            responsivePriority: 3,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                var $logo = full['logo'],
                                    $name = full['name'];
                                if ($logo) {
                                    // For Avatar image
                                    var $output =
                                        '<img src="' + $logo + '" alt="logo" class="rounded-circle">';
                                } else {
                                    // For Avatar badge
                                    var stateNum = Math.floor(Math.random() * 6);
                                    var states = ['success', 'danger', 'warning', 'info', 'primary', 'secondary'];
                                    var $state = states[stateNum],
                                        $name = full['name'],
                                        $initials = $name.match(/\b\w/g) || [];
                                    $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
                                    $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
                                }
                                // Creates full output for row
                                var $row_output =
                                    '<div class="d-flex justify-content-left align-items-center">' +
                                    '<div class="avatar-wrapper">' +
                                    '<div class="avatar avatar-sm me-3">' +
                                    $output +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="d-flex flex-column">' +
                                    '<h6 class="text-truncate mb-0">' +
                                    $name +
                                    '</h6>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            }
                        },
                        {
                            // Map
                            responsivePriority: 3,
                            targets: 3,
                            render: function (data, type, full, meta) {
                                if(data === null){
                                    return '-'
                                }
                                return data;
                            }
                        },
                        {
                            // Actions
                            targets: -1,
                            title: 'الإجراء',
                            orderable: false,
                            searchable: false,
                            render: function (data, type, full, meta) {
                                return (
                                    '<div class="d-inline-block">' +
                                    '<a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical ti-md"></i></a>' +
                                    '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                                    '<li><a href="javascript:;" class="dropdown-item">Details</a></li>' +
                                    '<li><a href="javascript:;" class="dropdown-item">Archive</a></li>' +
                                    '<div class="dropdown-divider"></div>' +
                                    '<li><a href="javascript:;" class="dropdown-item text-danger delete-record">Delete</a></li>' +
                                    '</ul>' +
                                    '</div>' +
                                    '<a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit"><i class="ti ti-pencil ti-md"></i></a>'
                                );
                            }
                        }
                    ],
                    order: [[2, 'desc']],
                    dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-6 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end mt-n6 mt-md-0"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    displayLength: 7,
                    lengthMenu: [7, 10, 25, 50, 75, 100],
                    language: {
                        paginate: {
                            next: '<i class="ti ti-chevron-right ti-sm"></i>',
                            previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                        }
                    },
                    buttons: [
                        {
                            extend: 'collection',
                            className: 'btn btn-label-primary dropdown-toggle me-4 waves-effect waves-light border-none',
                            text: '<i class="ti ti-file-export ti-xs me-sm-1"></i> <span class="d-none d-sm-inline-block">تصدير</span>',
                            buttons: [
                                {
                                    extend: 'print',
                                    text: '<i class="ti ti-printer me-1" ></i>Print',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [2],
                                        // prevent avatar to be display
                                        format: {
                                            body: function (inner, coldex, rowdex) {
                                                if (inner.length <= 0) return inner;
                                                var el = $.parseHTML(inner);
                                                var result = '';
                                                $.each(el, function (index, item) {
                                                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                                                        result = result + item.lastChild.firstChild.textContent;
                                                    } else if (item.innerText === undefined) {
                                                        result = result + item.textContent;
                                                    } else result = result + item.innerText;
                                                });
                                                return result;
                                            }
                                        }
                                    },
                                    customize: function (win) {
                                        //customize print view for dark
                                        $(win.document.body)
                                            .css('color', config.colors.headingColor)
                                            .css('border-color', config.colors.borderColor)
                                            .css('background-color', config.colors.bodyBg);
                                        $(win.document.body)
                                            .find('table')
                                            .addClass('compact')
                                            .css('color', 'inherit')
                                            .css('border-color', 'inherit')
                                            .css('background-color', 'inherit');
                                    }
                                },
                                {
                                    extend: 'csv',
                                    text: '<i class="ti ti-file-text me-1" ></i>Csv',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [2],
                                        // prevent avatar to be display
                                        format: {
                                            body: function (inner, coldex, rowdex) {
                                                if (inner.length <= 0) return inner;
                                                var el = $.parseHTML(inner);
                                                var result = '';
                                                $.each(el, function (index, item) {
                                                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                                                        result = result + item.lastChild.firstChild.textContent;
                                                    } else if (item.innerText === undefined) {
                                                        result = result + item.textContent;
                                                    } else result = result + item.innerText;
                                                });
                                                return result;
                                            }
                                        }
                                    }
                                },
                                {
                                    extend: 'excel',
                                    text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [2],
                                        // prevent avatar to be display
                                        format: {
                                            body: function (inner, coldex, rowdex) {
                                                if (inner.length <= 0) return inner;
                                                var el = $.parseHTML(inner);
                                                var result = '';
                                                $.each(el, function (index, item) {
                                                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                                                        result = result + item.lastChild.firstChild.textContent;
                                                    } else if (item.innerText === undefined) {
                                                        result = result + item.textContent;
                                                    } else result = result + item.innerText;
                                                });
                                                return result;
                                            }
                                        }
                                    }
                                },
                                {
                                    extend: 'pdf',
                                    text: '<i class="ti ti-file-description me-1"></i>Pdf',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [2],
                                        // prevent avatar to be display
                                        format: {
                                            body: function (inner, coldex, rowdex) {
                                                if (inner.length <= 0) return inner;
                                                var el = $.parseHTML(inner);
                                                var result = '';
                                                $.each(el, function (index, item) {
                                                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                                                        result = result + item.lastChild.firstChild.textContent;
                                                    } else if (item.innerText === undefined) {
                                                        result = result + item.textContent;
                                                    } else result = result + item.innerText;
                                                });
                                                return result;
                                            }
                                        }
                                    }
                                },
                                {
                                    extend: 'copy',
                                    text: '<i class="ti ti-copy me-1" ></i>Copy',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [2],
                                        // prevent avatar to be display
                                        format: {
                                            body: function (inner, coldex, rowdex) {
                                                if (inner.length <= 0) return inner;
                                                var el = $.parseHTML(inner);
                                                var result = '';
                                                $.each(el, function (index, item) {
                                                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                                                        result = result + item.lastChild.firstChild.textContent;
                                                    } else if (item.innerText === undefined) {
                                                        result = result + item.textContent;
                                                    } else result = result + item.innerText;
                                                });
                                                return result;
                                            }
                                        }
                                    }
                                }
                            ]
                        },
                        {
                            text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة منطقة</span>',
                            className: 'create-new btn btn-primary waves-effect waves-light'
                        }
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'تفاصيل منطقة ' + data['name'];
                                }
                            }),
                            type: 'column',
                            renderer: function (api, rowIdx, columns) {
                                var data = $.map(columns, function (col, i) {
                                    return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                                        ? '<tr data-dt-row="' +
                                        col.rowIndex +
                                        '" data-dt-column="' +
                                        col.columnIndex +
                                        '">' +
                                        '<td>' +
                                        col.title +
                                        ':' +
                                        '</td> ' +
                                        '<td>' +
                                        col.data +
                                        '</td>' +
                                        '</tr>'
                                        : '';
                                }).join('');

                                return data ? $('<table class="table"/><tbody />').append(data) : false;
                            }
                        }
                    },
                    initComplete: function (settings, json) {
                        $('.card-header').after('<hr class="my-0">');
                    }
                });
                $('div.head-label').html('<h5 class="card-title mb-0">المناطق</h5>');
            }


            // Update logo
            let accountUserImage = document.getElementById('uploadedLogo');
            const fileInput = document.querySelector('.school-logo-input');

            if (accountUserImage) {
                const resetImage = accountUserImage.src;
                fileInput.onchange = () => {
                    if (fileInput.files[0]) {
                        accountUserImage.src = window.URL.createObjectURL(fileInput.files[0]);
                    }
                };
            }

            // Add New record
            // ? Remove/Update this code as per your requirements
            var count = 101;
            // On form submit, if form is valid
            fv.on('core.form.valid', function () {
                var $new_name = $('.add-new-record .dt-name').val(),
                    $new_note = $('.add-new-record .dt-note').val();

                if ($new_name != '') {
                    dt_basic.row
                        .add({
                            name: $new_name,
                            note: $new_note,
                            logo: '',
                        })
                        .draw();
                    count++;

                    // Hide offcanvas using javascript method
                    offCanvasEl.hide();
                }
            });

            // Delete Record
            $('.datatables-basic tbody').on('click', '.delete-record', function () {
                dt_basic.row($(this).parents('tr')).remove().draw();
            });

            // Filter form control to default size
            // ? setTimeout used for multilingual table initialization
            setTimeout(() => {
                $('.dataTables_filter .form-control').removeClass('form-control-sm');
                $('.dataTables_length .form-select').removeClass('form-select-sm');
            }, 300);
        });

    </script>


@endsection
