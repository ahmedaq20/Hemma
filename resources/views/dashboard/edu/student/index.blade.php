@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/pickr/pickr-themes.css') }}" />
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
                    <th>تاريخ الميلاد</th>
                    <th>رقم الجوال</th>
                    <th>الفرع</th>
                    <th>المدرسة القديمة</th>
                    <th>المدرسة الحالية</th>
                    <th></th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- Modal to add new record -->
    <div class="offcanvas offcanvas-end" id="add-new-record">
        <div class="offcanvas-header border-bottom">
            <button
                type="button"
                class="btn-close text-reset"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
            <h5 class="offcanvas-title" id="exampleModalLabel">طالب جديدة</h5>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="add-new-record pt-0 row g-2" id="form-add-new-record" onsubmit="return false">

                <div class="col-sm-12">
                    <label class="form-label" for="id_number">رقم الهوية</label>
                    <div class="input-group input-group-merge">
                        <span id="id_number2" class="input-group-text"><i class="ti ti-map-pin"></i></span>
                        <input
                            type="text"
                            id="id_number"
                            name="id_number"
                            class="form-control dt-id_number"
                            placeholder="400000000"
                            aria-label="400000000"
                            aria-describedby="id_number2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="name">الأسم</label>
                    <div class="input-group input-group-merge">
                        <span id="name2" class="input-group-text"><i class="ti ti-user"></i></span>
                        <input
                            type="text"
                            id="name"
                            class="form-control dt-name"
                            name="name"
                            placeholder="محمد محمد"
                            aria-label="محمد محمد"
                            aria-describedby="name2" />
                    </div>
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="name_en">الأسم بالانجليزية</label>
                    <div class="input-group input-group-merge">
                        <span id="name_en2" class="input-group-text"><i class="ti ti-user"></i></span>
                        <input
                            type="text"
                            id="name_en"
                            class="form-control dt-name_en"
                            name="name_en"
                            placeholder= "Mohammed Mohammed"
                            aria-label="Mohammed Mohammed"
                            aria-describedby="name_en2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="dob">تاريخ الميلاد</label>
                    <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti ti-cake"></i></span>
                        <input
                            type="text"
                            name="dob"
                            id="dob"
                            class="form-control dt-dob"
                            placeholder="Month DD, YYYY"/>
                    </div>

                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="phone">رقم الجوال</label>
                    <div class="input-group input-group-merge">
                        <span id="phone2" class="input-group-text"><i class="ti ti-phone"></i></span>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-control dt-phone"
                            placeholder="0599999999"
                            aria-label="0599999999"
                            aria-describedby="phone2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="old_school">المدرسة القديمة</label>
                    <div class="input-group input-group-merge">
                        <span id="old_school2" class="input-group-text"><i class="ti ti-school"></i></span>
                        <input
                            type="text"
                            id="old_school"
                            name="old_school"
                            class="form-control dt-old_school"
                            placeholder="مدرسة غزة"
                            aria-label="مدرسة غزة"
                            aria-describedby="old_school2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="branch">الفرع</label>
                    <select class="select2" id="branch" name="branch" class="form-control dt-branch">
                        <option label=" "></option>
                        <option value="scientific">العلمي</option>
                        <option value="literary">الأدبي</option>
                        <option value="technical">التقني</option>
                        <option value="legal">الشرعي</option>
                    </select>
                </div>

{{--                <div class="col-sm-12">--}}
{{--                    <label class="form-label" for="gender">الجنس</label>--}}
{{--                    <select class="select2" id="gender" name="gender" class="form-control dt-gender">--}}
{{--                        <option label=" "></option>--}}
{{--                        <option value="male">ذكر</option>--}}
{{--                        <option value="female">انثى</option>--}}
{{--                    </select>--}}
{{--                </div>--}}


                <div class="col-sm-12">
                    <label class="form-label" for="gender">الجنس</label>
                    <div class="row">
                        <div class="col-md mb-md-0 mb-5">
                            <div class="form-check custom-option custom-option-icon">
                                <label class="form-check-label custom-option-content" for="gender1">
                              <span class="custom-option-body">
                                <i class="ti ti-gender-male"></i>
                                <span class="custom-option-title">ذكر</span>
                              </span>
                                    <input
                                        name="gender"
                                        class="form-check-input dt-gender"
                                        type="radio"
                                        value="male"
                                        id="gender1"
                                        checked />
                                </label>
                            </div>
                        </div>
                        <div class="col-md mb-md-0 mb-5">
                            <div class="form-check custom-option custom-option-icon">
                                <label class="form-check-label custom-option-content" for="gender2">
                              <span class="custom-option-body">
                                <i class="ti ti-gender-female"></i>
                                <span class="custom-option-title"> أنثى </span>
                              </span>
                                    <input
                                        name="gender"
                                        class="form-check-input dt-gender"
                                        type="radio"
                                        value="female"
                                        id="gender2" />
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $levels = [
                        99 => 'التمهيدي',
                        98 => 'البستان',
                        1 => 'الأول الإبتدائي',
                        2 => 'الثاني الإبتدائي',
                        3 => 'الثالث الإبتدائي',
                        4 => 'الرابع الإبتدائي',
                        5 => 'الخامس الإبتدائي',
                        6 => 'السادس الإبتدائي',
                        7 => 'السابع الإعدادي',
                        8 => 'الثامن الإعدادي',
                        9 => 'التاسع الإعدادي',
                        10 => 'العاشر الثانوي',
                        11 => 'الحادي عشر',
                        12 => 'الثاني عشر',
                    ];
                @endphp
                <div class="col-sm-12">
                    <label class="form-label" for="level">المرحلة الدراسية</label>
                    <select class="select2" id="level" name="level" class="form-control dt-level">
                        <option label=" "></option>
                        @foreach($levels as $level => $name)
                            <option value="{{$level}}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="school_id">المدرسة</label>
                    <select class="select2" id="school_id" name="school_id" class="form-control dt-school_id">
                        <option label=" "></option>

                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="room_id">الفصل الدراسي</label>
                    <select class="select2" id="room_id" name="school_id" class="form-control dt-room_id">
                        <option label=" "></option>

                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }} - {{ $room->school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="last_address">عنوان السكن السابق</label>
                    <div class="input-group input-group-merge">
                        <span id="last_address2" class="input-group-text"><i class="ti ti-map-pin"></i></span>
                        <input
                            type="text"
                            id="last_address"
                            name="last_address"
                            class="form-control dt-last_address"
                            placeholder="عنوان السكن السابق"
                            aria-label="عنوان السكن السابق"
                            aria-describedby="last_address2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="new_address">عنوان السكن الحالي</label>
                    <div class="input-group input-group-merge">
                        <span id="new_address2" class="input-group-text"><i class="ti ti-map-pin"></i></span>
                        <input
                            type="text"
                            id="new_address"
                            name="new_address"
                            class="form-control dt-new_address"
                            placeholder="عنوان السكن الحالي"
                            aria-label="عنوان السكن الحالي"
                            aria-describedby="new_address2" />
                    </div>
                </div>



                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary data-submit me-sm-4 me-1">حفظ</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
    <!--/ DataTable with Buttons -->
@endsection

@section('js')

    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script !src="">
        'use strict';

        let fv, offCanvasEl;
        let areasData = 'api/all-students';

        // Human Friendly
        const flatpickrFriendly = document.querySelector('#dob');
        let dobPicker;
        if (flatpickrFriendly) {
            dobPicker = flatpickrFriendly.flatpickr({
                // altInput: true,
                // altFormat: 'Y-m-d',
                dateFormat: 'Y-m-d',
                // defaultDate: '2006-01-01',
                minDate: '2000-01-01',
                // maxDate: '2010-12-31',
                // allowInput: true,
            });
        }

        $(function () {
            const select2 = $('.select2'),
                selectPicker = $('.selectpicker');

            // Bootstrap select
            if (selectPicker.length) {
                selectPicker.selectpicker();
            }

            // select2
            if (select2.length) {
                select2.each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>');
                    $this.select2({
                        placeholder: 'إختر قيمة',
                        dropdownParent: $this.parent()
                    });
                });
            }
        });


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
                            (offCanvasElement.querySelector('.dt-name').value = '');
                            (offCanvasElement.querySelector('.dt-name_en').value = '');
                            (offCanvasElement.querySelector('.dt-id_number').value = '');
                            (offCanvasElement.querySelector('.dt-dob').value = '');
                            (offCanvasElement.querySelector('.dt-last_address').value = '');
                            (offCanvasElement.querySelector('.dt-new_address').value = '');
                            // Clear selection from #branch dropdown
                            const branchDropdown = offCanvasElement.querySelector('#branch');
                            if (branchDropdown) {
                                branchDropdown.value = ''; // Clears the selection
                                // If using Select2, trigger change event to update UI
                                $(branchDropdown).val(null).trigger('change');
                            }
                            // Clear selection from #branch dropdown
                            const school_idDropdown = offCanvasElement.querySelector('#school_id');
                            if (school_idDropdown) {
                                school_idDropdown.value = ''; // Clears the selection
                                // If using Select2, trigger change event to update UI
                                $(school_idDropdown).val(null).trigger('change');
                            }
                                // Open offCanvas with form
                                offCanvasEl.show();
                        });
                    }
                }, 200);

                // Form validation for Add new record
                fv = FormValidation.formValidation(formAddNewRecord, {
                    fields: {
                        name: {
                            validators: {
                                notEmpty: {
                                    message: 'هذا الحقل مطلوب'
                                }
                            }
                        },
                        // name_en: {
                        //     validators: {
                        //         notEmpty: {
                        //             message: 'هذا الحقل مطلوب'
                        //         }
                        //     }
                        // },
                        id_number: {
                            validators: {
                                notEmpty: {
                                    message: 'هذا الحقل مطلوب'
                                },
                                stringLength: {
                                    min: 9,
                                    max: 9,
                                    message: 'يجب أن يكون طول رقم الهوية 9 ارقام'
                                },
                                regexp: {
                                    regexp: /^[ 0-9 ]+$/,
                                    message: 'رقم الهوية فقط أرقام'
                                }
                            }
                        },
                        type: {
                            validators: {
                                notEmpty: {
                                    message: 'هذا الحقل مطلوب'
                                },
                            }
                        },
                        user_id: {
                            validators: {
                                notEmpty: {
                                    message: 'هذا الحقل مطلوب'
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
                        { data: 'dob' },
                        { data: 'phone' },
                        { data: 'branch' },
                        { data: 'old_school' },
                        { data: 'school_id' },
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
                            // Name
                            targets: 2,
                            responsivePriority: 3,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                var $row_output =
                                    '<div class="d-flex justify-content-start align-items-center user-name">' +
                                    '<div class="d-flex flex-column">' +
                                    '<span class="emp_name text-truncate">' +
                                    full['name'] +
                                    '</span>' +
                                    '<small class="emp_post text-truncate text-muted">' +
                                    full['id_number'] +
                                    '</small>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            },
                        },
                        {
                            // dob
                            targets: 3,
                            responsivePriority: 3,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                const date = new Date(data);
                                const options = { day: 'numeric', month: 'numeric', year: 'numeric' };
                                const formatter = new Intl.DateTimeFormat('ar-ae', options);
                                return formatter.format(date);
                            },
                        },
                        {
                            // Branch
                            responsivePriority: 3,
                            targets: 5,
                            render: function (data, type, full, meta) {
                                var $s = data;

                                var $type = {
                                    'literary' : { title: 'الأدبي', class: 'bg-label-success' },
                                    'scientific' : { title: 'العلمي', class: ' bg-label-warning' },
                                    'technical' : { title: 'التقني', class: ' bg-label-danger' },
                                    'legal' : { title: 'الشرعي', class: ' bg-label-danger' },
                                };

                                if ($type[$s] == null) {
                                    return data || '';
                                }
                                return (
                                    '<span class="badge ' + $type[$s].class + '">' + $type[$s].title + '</span>'
                                );
                            }
                        },
                        {
                            // School id
                            targets: 7,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                return full.school.name;
                            },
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
                            text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة طالب</span>',
                            className: 'create-new btn btn-primary waves-effect waves-light'
                        }
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'تفاصيل طالب ' + data['name'];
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
                $('div.head-label').html('<h5 class="card-title mb-0">الطلاب</h5>');
            }

            // Add New record
            // ? Remove/Update this code as per your requirements
            var count = 101;
            // On form submit, if form is valid
            fv.on('core.form.valid', function () {
                var $new_name = $('.add-new-record .dt-name').val(),
                    $new_name_en = $('.add-new-record .dt-name_en').val(),
                    $new_id_number = $('.add-new-record .dt-id_number').val(),
                    $new_dob = $('.add-new-record .dt-dob').val(),
                    $new_phone = $('.add-new-record .dt-phone').val(),
                    $new_oldSchool = $('.add-new-record .dt-old_school').val(),
                    $new_last_address = $('.add-new-record .dt-last_address').val(),
                    $new_new_address = $('.add-new-record .dt-new_address').val(),
                    $new_gender = $('.add-new-record .dt-gender:checked').val(),
                    $new_branch = $('#branch').val(),
                    $new_level = $('#level').val(),
                    $new_school = $('#school_id').val(),
                    $new_room = $('#room_id').val();

                if ($new_name !== '') {
                    // AJAX request to send form data to server
                    $.ajax({
                        url: '/students/store',  // Make sure this matches your route
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            name: $new_name,
                            name_en: $new_name_en,
                            id_number: $new_id_number,
                            dob: $new_dob,
                            phone: $new_phone,
                            old_school: $new_oldSchool,
                            branch: $new_branch,
                            level: $new_level,
                            gender: $new_gender,
                            school_id: $new_school,
                            last_address: $new_last_address,
                            new_address: $new_new_address,
                            room_id: $new_room,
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
                                }).then(function (result) {
                                    if (
                                        // Read more about handling dismissals
                                        result.dismiss === Swal.DismissReason.timer
                                    ) {
                                        dt_basic.ajax.reload();
                                    }
                                });
                                // Optionally, clear the form fields
                                $('.add-new-record .dt-name, .add-new-record .dt-last_address, .add-new-record .dt-new_address, .add-new-record .dt-name_en, .add-new-record .dt-id_number, .add-new-record .dt-dob, .add-new-record .dt-phone, .add-new-record .dt-old_school').val('');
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

            // Delete Record
            $('.datatables-basic tbody').on('click', '.delete-record', function () {
                // dt_basic.row($(this).parents('tr')).remove().draw();
                var row = dt_basic.row($(this).parents('tr')); // Get the row
                var id = row.data().id; // Assuming the id field is available
                var name = row.data().name;

                // SweetAlert2 confirmation dialog
                Swal.fire({
                    title: 'أنت على وشك حذف مدرسة',
                    text: 'هل أنت متأكد من حذف مدرسة ' + name,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'نعم، قم بحذفه!',
                    cancelButtonText: 'إلغاء',
                    customClass: {
                        confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
                        cancelButton: 'btn btn-label-secondary waves-effect waves-light'
                    },
                    buttonsStyling: false
                }).then(function (result) {
                    if (result.isConfirmed) {
                        // Proceed with deletion via AJAX
                        $.ajax({
                            url: `/students/${id}`, // Adjust this URL to match your route
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                            },
                            success: function (result) {
                                // Remove the row from the DataTable
                                row.remove().draw();
                                // Show success message
                                Swal.fire({
                                    icon: 'success',
                                    title: 'تم الحذف بنجاح !',
                                    text:  'تم حذف مدرسة ' + name + ' بنجاح',
                                    customClass: {
                                        confirmButton: 'btn btn-success waves-effect waves-light'
                                    }
                                });
                            },
                            error: function (xhr, status, error) {
                                // Handle the error
                                Swal.fire({
                                    icon: 'error',
                                    title: 'أوبس ! هناك خطأ',
                                    text: 'There was an error deleting the record: ' + xhr.responseText,
                                    customClass: {
                                        confirmButton: 'btn btn-danger waves-effect waves-light'
                                    }
                                });
                            }
                        });
                    }
                });
            });

            // Filter form control to default size
            // ? setTimeout used for multilingual table initialization
            setTimeout(() => {
                $('.dataTables_filter .form-control').removeClass('form-control-sm');
                $('.dataTables_length .form-select').removeClass('form-select-sm');
            }, 300);
        });


        // Get name using id number
        document.addEventListener('input', function (e) {
            if (e.target.id === 'id_number') {
                let x = document.getElementById('id_number');
                if(x.value.length == 9) {
                    let id_number = $('#id_number').val();
                    $.ajax({
                        url: "{{ route('ctz.result.json') }}",
                        type: "POST",
                        data: {
                            id_number: id_number,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {

                            if (response.length > 0) {
                                let person = response[0];
                                document.getElementById('name').value = person.fname + ' ' + person.sname + ' ' +  person.gname + ' ' +  person.lname;
                                if (dobPicker) {
                                    dobPicker.setDate(person.dob, true);
                                }
                                flatpickrFriendly.value = person.dob;
                                document.getElementById('last_address').value = person.address;
                            } else {
                                document.getElementById('name').value = '';
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }
        });

    </script>


@endsection
