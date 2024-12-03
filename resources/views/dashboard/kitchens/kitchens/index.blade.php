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
                    <th>الموقع</th>
                    <th>القدرة الإستعابية <br> <span class="text-secondary small">(بالشخص)</span></th>
                    <th>اسم الشيف</th>
                    <th>رقم جوال الشيف</th>
                    <th></th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- Modal to add new record -->
    <div class="offcanvas offcanvas-end" id="add-new-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="exampleModalLabel">تكية جديدة</h5>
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
                        <span id="name2" class="input-group-text"><i class="ti ti-building-warehouse"></i></span>
                        <input
                            type="text"
                            id="name"
                            class="form-control dt-name"
                            name="name"
                            placeholder="تكية غزة"
                            aria-label="تكية غزة"
                            aria-describedby="name2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="location">الموقع</label>
                    <div class="input-group input-group-merge">
                        <span id="location2" class="input-group-text"><i class="ti ti-map-pin"></i></span>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            class="form-control dt-location"
                            placeholder="شمال شارع النص"
                            aria-label="شمال شارع النص"
                            aria-describedby="location2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="capacity">القدرة الإستعابية <span class="text-secondary small"> (بالشخص)</span></label>
                    <div class="input-group input-group-merge">
                        <span id="capacity2" class="input-group-text"><i class="ti ti-number"></i></span>
                        <input
                            type="text"
                            id="capacity"
                            name="capacity"
                            class="form-control dt-capacity"
                            placeholder=""
                            aria-label=""
                            aria-describedby="capacity2" />
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="chef_id">الشيف</label>
                    <select class="select2" id="chef_id" name="chef_id" class="form-control dt-chef_id">
                        <option label=" "></option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="chef_phone">رقم جوال الشيف</label>
                    <div class="input-group input-group-merge">
                        <span id="chef_phone2" class="input-group-text"><i class="ti ti-phone"></i></span>
                        <input
                            type="text"
                            id="chef_phone"
                            name="chef_phone"
                            class="form-control dt-chef_phone"
                            placeholder="0599999999"
                            aria-label="0599999999"
                            aria-describedby="chef_phone2" />
                    </div>
                </div>



                <!-- Form Repeater -->
                <div class="col-sm-12">
                    <label class="form-label" for="">إضافة موارد للتكية</label>
                    <div id="form-repeater">
                        <form class="form-repeater">
                            <div data-repeater-list="group-a">
                                <div data-repeater-item>
                                    <div class="row">
                                        <div class="mb-6 col-6 mb-0">
                                            <label class="form-label" for="form-repeater-1-1">المورد</label>
                                            <select class="select2 res" id="form-repeater-1-1" name="" class="form-select">
                                                <option label=" "></option>
                                                @foreach($resources as $resource)
                                                    <option value="{{ $resource->id }}">{{ $resource->name }} ({{ $resource->quantity }} {{ $resource->unit }} )</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-6 col-4 mb-0">
                                            <label class="form-label" for="form-repeater-1-2">الكمية</label>
                                            <input type="text" id="form-repeater-1-2" class="form-control" placeholder="500" />
                                        </div>
                                        <div class="mb-6 col-2 d-flex align-items-end justify-content-center  mb-0">
                                            <button class="btn btn-label-danger" data-repeater-delete>
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                    </div>
{{--                                    <hr class="mt-0" />--}}
                                </div>
                            </div>
                            <div class="mb-0">
                                <button class="btn btn-primary" data-repeater-create>
                                    <i class="ti ti-plus ti-xs me-2"></i>
                                    <span class="align-middle">Add</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
                <!-- /Form Repeater -->


                <hr class="mt-5" />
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
    <script !src="">
        'use strict';

        let fv, offCanvasEl;
        let areasData = 'api/all-Kitchens';

        $(function () {
            const select2 = $('.select2');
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
                            (offCanvasElement.querySelector('.dt-name').value = ''),
                                (offCanvasElement.querySelector('.dt-location').value = ''),
                                (offCanvasElement.querySelector('.dt-capacity').value = ''),
                                (offCanvasElement.querySelector('.dt-chef_phone').value = '');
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
                        { data: 'location' },
                        { data: 'capacity' },
                        { data: 'chef_id' },
                        { data: 'chef_phone' },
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
                            // name
                            targets: 2,
                            responsivePriority: 3,
                            searchable: true,
                            orderable: true,
                        },
                        {
                            // location
                            responsivePriority: 3,
                            targets: 3,
                            render: function (data, type, full, meta) {
                                return data;
                            }
                        },
                        {
                            // capacity
                            responsivePriority: 3,
                            targets: 4,
                            render: function (data, type, full, meta) {
                                return data;
                            }
                        },
                        {
                            // chef_id
                            responsivePriority: 3,
                            targets: 5,
                            render: function (data, type, full, meta) {
                                return full.chef.name;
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
                            text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة تكية جديدة</span>',
                            className: 'create-new btn btn-primary waves-effect waves-light'
                        }
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'تفاصيل تكية ' + data['name'];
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
                $('div.head-label').html('<h5 class="card-title mb-0">التكيات و المطابخ المجتمعية</h5>');
            }

            // Add New record
            // On form submit, if form is valid
            fv.on('core.form.valid', function () {
                var $new_name = $('.add-new-record .dt-name').val(),
                    $new_chef_id = $('#chef_id').val(),
                    $new_location = $('.add-new-record .dt-location').val(),
                    $new_capacity = $('.add-new-record .dt-capacity').val(),
                    $new_chef_phone = $('.add-new-record .dt-chef_phone').val();

                if ($new_name !== '') {
                    // AJAX request to send form data to server
                    $.ajax({
                        url: '/Kitchens/store',  // Make sure this matches your route
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            name: $new_name,
                            location: $new_location,
                            capacity: $new_capacity,
                            chef_id: $new_chef_id,
                            chef_phone: $new_chef_phone,
                            _token: $('meta[name="csrf-token"]').attr('content')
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
                                        location.reload();
                                    }
                                });

                                // Optionally, clear the form fields
                                $('.add-new-record .dt-name, .add-new-record .dt-location, .add-new-record .dt-capacity, .add-new-record .dt-chef_phone').val('');
                                $('#chef_id').empty();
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
                var row = dt_basic.row($(this).parents('tr')); // Get the row
                var id = row.data().id; // Assuming the id field is available
                var name = row.data().name;

                // SweetAlert2 confirmation dialog
                Swal.fire({
                    title: 'أنت على وشك حذف تكية',
                    text: 'هل أنت متأكد من حذف  ' + name,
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
                            url: `/Kitchens/${id}`, // Adjust this URL to match your route
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                            },
                            success: function (result) {
                                // Show success message
                                Swal.fire({
                                    icon: 'success',
                                    title: 'تم الحذف بنجاح !',
                                    text: 'تم حذف ' + name + ' بنجاح',
                                    customClass: {
                                        confirmButton: 'btn btn-success waves-effect waves-light'
                                    }
                                });
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);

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



        // repeater (jquery)
        $(function () {
            var formRepeater = $('#form-repeater');
            var resources = @json($resources);



            // Form Repeater
            // ! Using jQuery each loop to add dynamic id and class for inputs. You may need to improve it based on form fields.
            // -----------------------------------------------------------------------------------------------------------------
            if (formRepeater.length) {
                var row = 2;
                var col = 1;
                formRepeater.on('submit', function (e) {
                    e.preventDefault();
                });
                formRepeater.repeater({
                    show: function () {
                        var fromControl = $(this).find('.form-control, .form-select');
                        var formLabel = $(this).find('.form-label');

                        fromControl.each(function (i) {
                            var id = 'form-repeater-' + row + '-' + col;
                            $(fromControl[i]).attr('id', id);
                            $(formLabel[i]).attr('for', id);
                            col++;
                        });
                        row++;
                        $(this).slideDown();




                    },
                    hide: function (e) {
                        // confirm('Are you sure you want to delete this element?') &&
                        $(this).slideUp(e);
                    }
                });
            }
        });

    </script>
@endsection
