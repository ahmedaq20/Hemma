@extends('layouts.dashboard')

@section('css')

@endsection

@section('content')
    <!-- Content -->
        <div class="row g-6 mb-6">
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="content-left">
                                <span class="text-heading">مستخدم</span>
                                <div class="d-flex align-items-center my-1">
                                    <h4 class="mb-0 me-2">{{ $users->count() }}</h4>
                                    <p class="text-success mb-0"></p>
                                </div>
                                <small class="mb-0">إجمالي المستخدمين</small>
                            </div>
                            <div class="avatar">
                          <span class="avatar-initial rounded bg-label-primary">
                            <i class="ti ti-users ti-26px"></i>
                          </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="content-left">
                                <span class="text-heading">Paid Users</span>
                                <div class="d-flex align-items-center my-1">
                                    <h4 class="mb-0 me-2">4,567</h4>
                                    <p class="text-success mb-0">(+18%)</p>
                                </div>
                                <small class="mb-0">Last week analytics </small>
                            </div>
                            <div class="avatar">
                          <span class="avatar-initial rounded bg-label-danger">
                            <i class="ti ti-user-plus ti-26px"></i>
                          </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="content-left">
                                <span class="text-heading">Active Users</span>
                                <div class="d-flex align-items-center my-1">
                                    <h4 class="mb-0 me-2">19,860</h4>
                                    <p class="text-danger mb-0">(-14%)</p>
                                </div>
                                <small class="mb-0">Last week analytics</small>
                            </div>
                            <div class="avatar">
                          <span class="avatar-initial rounded bg-label-success">
                            <i class="ti ti-user-check ti-26px"></i>
                          </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="content-left">
                                <span class="text-heading">Pending Users</span>
                                <div class="d-flex align-items-center my-1">
                                    <h4 class="mb-0 me-2">237</h4>
                                    <p class="text-success mb-0">(+42%)</p>
                                </div>
                                <small class="mb-0">Last week analytics</small>
                            </div>
                            <div class="avatar">
                          <span class="avatar-initial rounded bg-label-warning">
                            <i class="ti ti-user-search ti-26px"></i>
                          </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Users List Table -->
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Filters</h5>
                <div class="d-flex justify-content-between align-items-center row pt-4 gap-4 gap-md-0">
                    <div class="col-md-4 user_role"></div>
                    <div class="col-md-4 user_plan"></div>
                    <div class="col-md-4 user_status"></div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-users table">
                    <thead class="border-top">
                    <tr>
                        <th></th>
                        <th></th>
                        <th>المستخدم</th>
                        <th>الصلاحيات</th>
                        <th>اسم المستخدم</th>
                        <th>رقم الجوال</th>
                        <th>المنطقة</th>
                        <th>الاجراء</th>
                    </tr>
                    </thead>
                </table>
            </div>

            <!-- Offcanvas to add new user -->
            <div
                class="offcanvas offcanvas-end"
                tabindex="-1"
                id="offcanvasAddUser"
                aria-labelledby="offcanvasAddUserLabel">
                <div class="offcanvas-header border-bottom">
                    <h5 id="offcanvasAddUserLabel" class="offcanvas-title">اضافة مستخدم</h5>
                    <button
                        type="button"
                        class="btn-close text-reset"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 p-6 h-100">
                    <form class="add-new-user pt-0" id="addNewUserForm" onsubmit="return false">
                        <div class="mb-6">
                            <label class="form-label" for="add-user-name">الاسم</label>
                            <input
                                type="text"
                                class="form-control dt-name"
                                id="add-user-name"
                                placeholder="صهيب العقاد"
                                name="name"
                                aria-label="صهيب العقاد" />
                        </div>

                        <div class="mb-6">
                            <label class="form-label" for="add-user-username">اسم المستخدم</label>
                            <input
                                type="text"
                                id="add-user-username"
                                class="form-control dt-username"
                                placeholder="salaqad"
                                aria-label="salaqad"
                                name="username" />
                        </div>

                        <div class="mb-6">
                            <label class="form-label" for="add-user-password">كلمة المرور</label>
                            <input
                                type="text"
                                id="add-user-password"
                                class="form-control dt-password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-label="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                name="password" />
                        </div>

                        <div class="mb-6">
                            <label class="form-label" for="add-user-phone">رقم الجوال</label>
                            <input
                                type="text"
                                id="add-user-phone"
                                class="form-control phone-mask dt-phone"
                                placeholder="(059) 77-642-64"
                                aria-label="(059) 77-642-64"
                                name="phone" />
                        </div>

                        <div class="mb-6">
                            <label class="form-label" for="area">المنطقة</label>
                            <select id="area" name="area_id" class="select2 form-select">
                                <option value=""></option>
                                @foreach($areas as $area)
                                    <option value="{{$area->id}}">{{$area->name}}</option>
                                @endforeach
                            </select>
                        </div>



                        <div class="mb-6">
                            <label class="form-label" for="user-role">الأدوار</label>
                            <div class="select2-success">
                                <select id="user-role" name="roles[]" class="select2 form-select" multiple>
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary me-3 data-submit">حفظ</button>
                        <button type="reset" class="btn btn-label-danger" data-bs-dismiss="offcanvas">إلغاء</button>
                    </form>
                </div>
            </div>
        </div>
    <!-- / Content -->
@endsection

@section('js')

    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>

    <script !src="">
        /**
         * Page User List
         */

        'use strict';

        let usersData = 'api/all-users';
        let fv, offCanvasEl;

        // Datatable (jquery)
        $(function () {
            let borderColor, bodyBg, headingColor;

            if (isDarkStyle) {
                borderColor = config.colors_dark.borderColor;
                bodyBg = config.colors_dark.bodyBg;
                headingColor = config.colors_dark.headingColor;
            } else {
                borderColor = config.colors.borderColor;
                bodyBg = config.colors.bodyBg;
                headingColor = config.colors.headingColor;
            }

            // Variable declaration for table
            var dt_user_table = $('.datatables-users'),
                select2 = $('.select2'),
                userView = 'app-user-view-account.html',
                statusObj = {
                    1: { title: 'Pending', class: 'bg-label-warning' },
                    2: { title: 'Active', class: 'bg-label-success' },
                    3: { title: 'Inactive', class: 'bg-label-secondary' }
                };

            const selectPicker = $('.selectpicker');
            if (selectPicker.length) {
                selectPicker.selectpicker();
            }

            if (select2.length) {
                select2.each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: 'اختر',
                        dropdownParent: $this.parent()
                    });
                });
            }

            // Users datatable
            if (dt_user_table.length) {
                var dt_user = dt_user_table.DataTable({
                    ajax: {
                        url: usersData,
                        dataSrc: ''
                    },
                    columns: [
                        // columns according to JSON
                        { data: 'id' },
                        { data: 'id' },
                        { data: 'name' },
                        { data: 'roles' },
                        { data: 'username' },
                        { data: 'phone' },
                        { data: 'area_id' },
                        { data: 'action' },
                    ],
                    columnDefs: [
                        {
                            // For Responsive
                            className: 'control',
                            searchable: false,
                            orderable: false,
                            responsivePriority: 2,
                            targets: 0,
                            render: function (data, type, full, meta) {
                                return '';
                            }
                        },
                        {
                            // For Checkboxes
                            targets: 1,
                            orderable: false,
                            checkboxes: {
                                selectAllRender: '<input type="checkbox" class="form-check-input">'
                            },
                            render: function () {
                                return '<input type="checkbox" class="dt-checkboxes form-check-input" >';
                            },
                            searchable: false
                        },
                        {
                            // User Name and email
                            targets: 2,
                            responsivePriority: 4,
                            render: function (data, type, full, meta) {
                                var $name = full['name'],
                                    $email = full['email'],
                                    $image = full['avatar'];
                                if ($image) {
                                    // For Avatar image
                                    var $output =
                                        '<img src="' + assetsPath + 'img/avatars/' + $image + '" alt="Avatar" class="rounded-circle">';
                                } else {
                                    // For Avatar badge
                                    var stateNum = Math.floor(Math.random() * 6);
                                    var states = ['success', 'danger', 'warning', 'info', 'primary', 'secondary'];
                                    var $state = states[stateNum],
                                        $name = full['name'],
                                        $initials = full['username'].match(/\b\w/g) || [];
                                    $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
                                    $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
                                }
                                // Creates full output for row
                                var $row_output =
                                    '<div class="d-flex justify-content-start align-items-center user-name">' +
                                    '<div class="avatar-wrapper">' +
                                    '<div class="avatar avatar-sm me-4">' +
                                    $output +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="d-flex flex-column">' +
                                    '<a href="' +
                                    userView +
                                    '" class="text-heading text-truncate"><span class="fw-medium">' +
                                    $name +
                                    '</span></a>' +
                                    '<small>' +
                                    $email +
                                    '</small>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            }
                        },
                        {
                            // User Role
                            targets: 3,
                            render: function (data, type, full, meta) {
                                var $roles = full['roles'];

                                let output = '';
                                var roleBadgeObj = {
                                    'مدقق بيانات': '<i class="ti ti-crown ti-md text-primary me-2"></i>',
                                    'مدير مدرسة فني': '<i class="ti ti-school ti-md text-warning me-2"></i>',
                                    Maintainer: '<i class="ti ti-user ti-md text-success me-2"></i>',
                                    'مدخل بيانات': '<i class="ti ti-database-edit ti-md text-info me-2"></i>',
                                    'مدير النظام': '<i class="ti ti-device-desktop ti-md text-danger me-2"></i>'
                                };
                                if($roles){
                                    for (const $role of $roles) {
                                        output +=  ("<span class='text-truncate d-flex align-items-center text-heading'>" +
                                            roleBadgeObj[$role.name] +
                                            $role.name +
                                            '</span>');
                                    }
                                }
                                return output ;
                            }
                        },
                        {
                            // username
                            targets: 4,
                            render: function (data, type, full, meta) {
                                var $plan = full['username'];

                                return '<span class="text-heading">' + $plan + '</span>';
                            }
                        },
                        {
                            // User Area
                            targets: 6,
                            render: function (data, type, full, meta) {
                                var area = full.area;
                                if (area){
                                    return area.name;
                                }
                                return '';
                            }
                        },
                        {
                            // Actions
                            targets: -1,
                            searchable: false,
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return (
                                    '<div class="d-flex align-items-center">' +
                                    '<a href="javascript:;" class="btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record"><i class="ti ti-trash ti-md"></i></a>' +
                                    '<a href="' +
                                    userView +
                                    '" class="btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill"><i class="ti ti-eye ti-md"></i></a>' +
                                    '<a href="javascript:;" class="btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical ti-md"></i></a>' +
                                    '<div class="dropdown-menu dropdown-menu-end m-0">' +
                                    '<a href="javascript:;"" class="dropdown-item">تعديل</a>' +
                                    '<a href="javascript:;"" class="dropdown-item">تغير كلمة المرور</a>' +
                                    '<a href="javascript:;" class="dropdown-item">إيقاف</a>' +
                                    '</div>' +
                                    '</div>'
                                );
                            }
                        }
                    ],
                    order: [[2, 'desc']],
                    dom:
                        '<"row"' +
                        '<"col-md-2"<"ms-n2"l>>' +
                        '<"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-6 mb-md-0 mt-n6 mt-md-0"fB>>' +
                        '>t' +
                        '<"row"' +
                        '<"col-sm-12 col-md-6"i>' +
                        '<"col-sm-12 col-md-6"p>' +
                        '>',
                    language: {
                        sLengthMenu: '_MENU_',
                        search: '',
                        searchPlaceholder: 'البحث',
                        paginate: {
                            next: '<i class="ti ti-chevron-right ti-sm"></i>',
                            previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                        }
                    },
                    // Buttons with Dropdown
                    buttons: [
                        {
                            extend: 'collection',
                            className: 'btn btn-label-secondary dropdown-toggle mx-4 waves-effect waves-light',
                            text: '<i class="ti ti-upload me-2 ti-xs"></i>تصدير',
                            buttons: [
                                {
                                    extend: 'print',
                                    text: '<i class="ti ti-printer me-2" ></i>Print',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [1, 2, 3, 4, 5],
                                        // prevent avatar to be print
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
                                            .css('color', headingColor)
                                            .css('border-color', borderColor)
                                            .css('background-color', bodyBg);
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
                                    text: '<i class="ti ti-file-text me-2" ></i>Csv',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [1, 2, 3, 4, 5],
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
                                    text: '<i class="ti ti-file-spreadsheet me-2"></i>Excel',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [1, 2, 3, 4, 5],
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
                                    text: '<i class="ti ti-file-code-2 me-2"></i>Pdf',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [1, 2, 3, 4, 5],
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
                                    text: '<i class="ti ti-copy me-2" ></i>Copy',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [1, 2, 3, 4, 5],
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
                            text: '<i class="ti ti-plus me-0 me-sm-1 ti-xs"></i><span class="d-none d-sm-inline-block">إضافة مستخدم جديد</span>',
                            className: 'add-new btn btn-primary waves-effect waves-light',
                            attr: {
                                'data-bs-toggle': 'offcanvas',
                                'data-bs-target': '#offcanvasAddUser'
                            }
                        }
                    ],
                    // For responsive popup
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'تفاصيل المستخدم ' + data['name'];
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
                });
            }

            // Delete Record
            $('.datatables-users tbody').on('click', '.delete-record', function () {
                dt_user.row($(this).parents('tr')).remove().draw();
            });

            // Filter form control to default size
            // ? setTimeout used for multilingual table initialization
            setTimeout(() => {
                $('.dataTables_filter .form-control').removeClass('form-control-sm');
                $('.dataTables_length .form-select').removeClass('form-select-sm');
            }, 300);
        });

        // Validation & Phone mask
        (function () {
            const phoneMaskList = document.querySelectorAll('.phone-mask'),
                addNewUserForm = document.getElementById('addNewUserForm');

            // Phone Number
            if (phoneMaskList) {
                phoneMaskList.forEach(function (phoneMask) {
                    new Cleave(phoneMask, {
                        phone: true,
                        phoneRegionCode: 'US'
                    });
                });
            }
            // Add New User Form Validation
            fv = FormValidation.formValidation(addNewUserForm, {
                fields: {
                    name: {
                        validators: {
                            notEmpty: {
                                message: 'Please enter fullname '
                            }
                        }
                    },
                    userEmail: {
                        validators: {
                            notEmpty: {
                                message: 'Please enter your email'
                            },
                            emailAddress: {
                                message: 'The value is not a valid email address'
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    bootstrap5: new FormValidation.plugins.Bootstrap5({
                        // Use this for enabling/changing valid/invalid class
                        eleValidClass: '',
                        rowSelector: function (field, ele) {
                            // field is the field name & ele is the field element
                            return '.mb-6';
                        }
                    }),
                    submitButton: new FormValidation.plugins.SubmitButton(),
                    // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    autoFocus: new FormValidation.plugins.AutoFocus()
                }
            });
        })();

        // Add New record
        $(function () {
            var count = 101;
            // On form submit, if form is valid
            fv.on('core.form.valid', function () {
                var $new_name = $('.add-new-user .dt-name').val(),
                    $new_username = $('.add-new-user .dt-username').val(),
                    $new_password = $('.add-new-user .dt-password').val(),
                    $new_phone = $('.add-new-user .dt-phone').val(),
                    $new_area_id = $('#area').val(),
                    $new_roles = $('#user-role').val();

                if ($new_name !== '') {
                    // AJAX request to send form data to server
                    $.ajax({
                        url: '/users/store',  // Make sure this matches your route
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            name: $new_name,
                            username: $new_username,
                            password: $new_password,
                            phone: $new_phone,
                            area_id: $new_area_id,
                            roles: $new_roles,
                            _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token for Laravel
                        },
                        success: function (response) {
                            if (response.success) {
                                var timerInterval;
                                Swal.fire({
                                    title: 'تم بنجاح!',
                                    html: 'تمت إضافة  <strong></strong> بنجاح.',
                                    timer: 2000,
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    },
                                    buttonsStyling: false,
                                    willOpen: function () {
                                        Swal.showLoading();
                                        timerInterval = setInterval(function () {
                                            Swal.getHtmlContainer().querySelector('strong').textContent = $new_name;
                                        }, 100);
                                    },
                                    willClose: function () {
                                        clearInterval(timerInterval);
                                    }
                                // }).then(function (result) {
                                //     if (
                                //         // Read more about handling dismissals
                                //         result.dismiss === Swal.DismissReason.timer
                                //     ) {
                                //         dt_basic.ajax.reload();
                                //         location.reload();
                                //     }
                                });
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                                // Optionally, clear the form fields
                                $('.add-new-user .dt-name, .add-new-user .dt-last_address, .add-new-user .dt-new_address, .add-new-user .dt-name_en, .add-new-user .dt-id_number, .add-new-user .dt-dob, .add-new-user .dt-phone, .add-new-user .dt-old_school').val('');
                                $('#branch').val(null).trigger('change');
                                $('#school_id').val(null).trigger('change');
                                $('#room_id').val(null).trigger('change');

                            }
                        },
                        error: function (xhr) {
                            // Handle errors here (optional)
                            let response = JSON.parse(xhr.responseText);
                            Swal.fire({
                                title: 'أوبس ! هناك خطأ',
                                text: response.message,
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            });
                        }
                    });
                }

            });
        });

    </script>
@endsection
