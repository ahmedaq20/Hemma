@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}"/>
@endsection

@section('content')

    <div class="card mb-6">
        <div class="card-header d-flex flex-wrap justify-content-between gap-4">
            <div class="card-title mb-0 me-1">
                <h5 class="mb-0">المدارس</h5>
                <p class="mb-0">مجموع المدارس  {{ $schools->count() }} مدارس</p>
            </div>
            <div class="d-flex justify-content-md-end align-items-center column-gap-6">

                <div class="create-new btn btn-primary waves-effect waves-light">

                    <i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة مدرسة</span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row gy-6 mb-6">







                @foreach($schools as $school)

                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-header pb-4">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-4">
                                            <img
                                                src="{{ $school->logo ?: asset('assets/img/logo.jpg') }}"
                                                alt="logo"
                                                class="rounded-circle" />
                                        </div>
                                        <div class="me-2">
                                            <h5 class="mb-0">
                                                <a href="{{ route('schools.show', $school->id) }}" class="stretched-link text-heading">{{ $school->name }}</a>
                                            </h5>
                                            <div class="client-info text-body">
                                                <span class="fw-medium"></span><span>{{ $school->user->name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-auto">
                                        <div class="dropdown z-2">
                                            <button
                                                type="button"
                                                class="btn btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow p-0"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="javascript:void(0);">تعديل البيانات</a></li>
                                                <li><a class="dropdown-item" href="{{ route('schools.show', $school->id) }}">عرض التفاصيل</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0);">إلغاء تفعيل</a></li>
                                                <li>
                                                    <hr class="dropdown-divider" />
                                                </li>
                                                <li><a class="dropdown-item text-danger delete-record"
                                                       data-id="{{ $school->id }}"
                                                       data-name="{{ $school->name }}"
                                                       href="javascript:void(0);">حذف المدرسة</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center flex-wrap">

                                    <div class="bg-lighter px-3 py-2 rounded me-auto mb-4" style="width: 50%;">
                                        <p class="mb-1"><span class="fw-medium text-heading">{{ $school->rooms->count() }}</p>
                                        <span class="text-body">عدد الفصول</span>
                                    </div>

                                    @if($school->status === 'active')
                                    <div class="bg-label-success px-3 py-2 rounded me-auto mb-4" style="width: 35%;">
                                        <p class="mb-1">
                                            <span class="fw-medium text-heading">
                                                    فعالة
                                            </span>
                                        </p>
                                        <span class="text-body">الحالة</span>
                                    </div>
                                    @elseif($school->status  === 'inactive')
                                        <div class="bg-label-danger px-3 py-2 rounded me-auto mb-4" style="width: 35%;">
                                            <p class="mb-1">
                                            <span class="fw-medium text-heading">
                                                     غير فعالة
                                            </span>
                                            </p>
                                            <span class="text-body">الحالة</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="mb-0">
                                    {{ $school->address ?: '-' }}
                                </p>
                                <hr>
                                <p class="mb-0">
                                    {{ $school->note ?: 'لا ملاحظات' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>


        </div>
    </div>






        <!-- DataTable with Buttons -->
{{--        <div class="card">--}}
{{--            <div class="card-datatable table-responsive pt-0">--}}
{{--                <table class="datatables-basic table">--}}
{{--                    <thead>--}}
{{--                    <tr>--}}
{{--                        <th></th>--}}
{{--                        <th></th>--}}
{{--                        <th>الأسم</th>--}}
{{--                        <th>المرحلة</th>--}}
{{--                        <th>العنوان</th>--}}
{{--                        <th>ملاحظات</th>--}}
{{--                        <th>المدير الفني</th>--}}
{{--                        <th></th>--}}
{{--                    </tr>--}}
{{--                    </thead>--}}
{{--                </table>--}}
{{--            </div>--}}
{{--        </div>--}}


        <!-- Modal to add new record -->
        <div class="offcanvas offcanvas-end" id="add-new-record">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="exampleModalLabel">مدرسة جديدة</h5>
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
                        <label class="form-label" for="address">العنوان</label>
                        <div class="input-group input-group-merge">
                            <span id="address2" class="input-group-text"><i class="ti ti-map-pin"></i></span>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                class="form-control dt-address"
                                placeholder="خانيونس البحر"
                                aria-label="خانيونس البحر"
                                aria-describedby="address2" />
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

                    <div class="col-sm-12">
                        <label class="form-label" for="status">الحالة</label>
                        <div class="row">
                            <div class="col-md mb-md-0 mb-5">
                                <div class="form-check custom-option custom-option-icon">
                                    <label class="form-check-label custom-option-content" for="status1">
                              <span class="custom-option-body">
                                <i class="ti ti-circle-check"></i>
                                <span class="custom-option-title">فعالة</span>
                              </span>
                                        <input
                                            name="status"
                                            class="form-check-input dt-status"
                                            type="radio"
                                            value="active"
                                            id="status1"
                                            checked />
                                    </label>
                                </div>
                            </div>
                            <div class="col-md mb-md-0 mb-5">
                                <div class="form-check custom-option custom-option-icon">
                                    <label class="form-check-label custom-option-content" for="status2">
                              <span class="custom-option-body">
                                <i class="ti ti-circle-x"></i>
                                <span class="custom-option-title"> غير فعالة </span>
                              </span>
                                        <input
                                            name="status"
                                            class="form-check-input dt-status"
                                            type="radio"
                                            value="inactive"
                                            id="status2" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <label class="form-label" for="user_id">المدير الفني</label>
                        <select class="select2" id="user_id" name="user_id" class="form-control dt-user">
                            <option label=" "></option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-sm-12 mb-5">
                        <label class="form-label mb-4">شعار المدرسة</label>
                        <div class="d-flex align-items-start gap-6">
                            <img
                                src="{{ asset('assets/img/logo.jpg') }}"
                                alt="logo school"
                                class="d-block w-px-100 h-px-100 rounded"
                                id="uploadedLogo" />
                            <div class="button-wrapper">
                                <label for="logo" class="btn btn-primary me-3 mb-4" tabindex="0">
                                    <span class="d-none d-sm-block">اضافة شعار المدرسة <i class="ti ti-upload ms-1"></i></span>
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
        let areasData = 'api/all-schools';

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
                            (offCanvasElement.querySelector('.dt-name').value = ''),
                                (offCanvasElement.querySelector('.dt-address').value = ''),
                                (offCanvasElement.querySelector('.dt-note').value = ''),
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
                        address: {
                            validators: {
                                notEmpty: {
                                    message: 'هذا الحقل مطلوب'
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

        // Update schools logo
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

        // Add new School
        $(function () {
            // Add New record
            // On form submit, if form is valid
            fv.on('core.form.valid', function () {
                var $new_name = $('.add-new-record .dt-name').val(),
                    $new_address = $('.add-new-record .dt-address').val(),
                    $new_note = $('.add-new-record .dt-note').val(),
                    $new_status = $('.add-new-record .dt-status:checked').val(),
                    $new_user = $('#user_id').val();
                    // logoInput = $('#logo')[0];


                if ($new_name !== '') {
                    // AJAX request to send form data to server
                    $.ajax({
                        url: '/schools/store',  // Make sure this matches your route
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            name: $new_name,
                            address: $new_address,
                            note: $new_note,
                            status: $new_status,
                            logo: 'logo', // upload logo school to server using ajax
                            user_id: $new_user,
                            _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token for Laravel
                        },
                        success: function (response) {
                            if (response.success) {

                                var timerInterval;
                                Swal.fire({
                                    title: 'تم بنجاح!',
                                    html: 'تمت إضافة  <strong></strong> بنجاح.',
                                    timer: 10000,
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
                                $('.add-new-record .dt-name, .add-new-record .dt-address, .add-new-record .dt-note').val('');
                                $('#user_id').empty();
                                fileInput.value = '';
                                accountUserImage.src = resetImage;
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



        // Delete School
        $('.delete-record').on('click', function () {

            var id = this.getAttribute('data-id');
            var name = this.getAttribute('data-name');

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
                        url: `/schools/${id}`, // Adjust this URL to match your route
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                        },
                        success: function (result) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف بنجاح !',
                                text: 'تم حذف مدرسة ' + name + ' بنجاح',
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

        // datatable (jquery)
        // $(function () {
        //     var dt_basic_table = $('.datatables-basic'), dt_basic;
        //
        //     // DataTable with buttons
        //     // --------------------------------------------------------------------
        //
        //     if (dt_basic_table.length) {
        //         dt_basic = dt_basic_table.DataTable({
        //             ajax: {
        //                 url: areasData,
        //                 dataSrc: '' // Use '' if the response is an array
        //             },
        //             columns: [
        //                 {data: ''},
        //                 {data: 'id'},
        //                 {data: 'name'},
        //                 {data: 'type'},
        //                 {data: 'address'},
        //                 {data: 'note'},
        //                 {data: 'user_id'},
        //                 {data: ''}
        //             ],
        //             columnDefs: [
        //                 {
        //                     // For Responsive
        //                     className: 'control',
        //                     orderable: false,
        //                     searchable: false,
        //                     responsivePriority: 2,
        //                     targets: 0,
        //                     render: function (data, type, full, meta) {
        //                         return '';
        //                     }
        //                 },
        //                 {
        //                     // For Checkboxes
        //                     targets: 1,
        //                     orderable: true,
        //                     searchable: true,
        //                     responsivePriority: 3,
        //                     checkboxes: true,
        //                     render: function () {
        //                         return '<input type="checkbox" class="dt-checkboxes form-check-input">';
        //                     },
        //                     checkboxes: {
        //                         selectAllRender: '<input type="checkbox" class="form-check-input">'
        //                     }
        //                 },
        //                 {
        //                     // Name
        //                     targets: 2,
        //                     responsivePriority: 3,
        //                     searchable: true,
        //                     orderable: true,
        //                 },
        //                 {
        //                     // type
        //                     responsivePriority: 3,
        //                     targets: 3,
        //                     render: function (data, type, full, meta) {
        //                         var $s = data;
        //
        //                         var $type = {
        //                             'primary': {title: 'الإبتدائية', class: 'bg-label-success'},
        //                             'middle': {title: 'الأعدادية', class: ' bg-label-warning'},
        //                             'secondary': {title: 'الثانوية', class: ' bg-label-danger'},
        //                         };
        //                         if (typeof $type[$s] === 'null') {
        //                             return data || '';
        //                         }
        //                         return (
        //                             '<span class="badge ' + $type[$s].class + '">' + $type[$s].title + '</span>'
        //                         );
        //                     }
        //                 },
        //                 {
        //                     // Note
        //                     targets: 5,
        //                     render: function (data, type, full, meta) {
        //                         if (data === null) {
        //                             return 'لا يوجد ملاحظات';
        //                         }
        //                         return data;
        //                     }
        //                 },
        //                 {
        //                     // User id
        //                     targets: 6,
        //                     render: function (data, type, full, meta) {
        //                         return full.user.name;
        //                     }
        //                 },
        //                 {
        //                     // Actions
        //                     targets: -1,
        //                     title: 'الإجراء',
        //                     orderable: false,
        //                     searchable: false,
        //                     render: function (data, type, full, meta) {
        //                         return (
        //                             '<div class="d-inline-block">' +
        //                             '<a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical ti-md"></i></a>' +
        //                             '<ul class="dropdown-menu dropdown-menu-end m-0">' +
        //                             '<li><a href="javascript:;" class="dropdown-item">Details</a></li>' +
        //                             '<li><a href="javascript:;" class="dropdown-item">Archive</a></li>' +
        //                             '<div class="dropdown-divider"></div>' +
        //                             '<li><a href="javascript:;" class="dropdown-item text-danger delete-record">Delete</a></li>' +
        //                             '</ul>' +
        //                             '</div>' +
        //                             '<a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit"><i class="ti ti-pencil ti-md"></i></a>'
        //                         );
        //                     }
        //                 }
        //             ],
        //             order: [[2, 'desc']],
        //             dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-6 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end mt-n6 mt-md-0"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        //             displayLength: 7,
        //             lengthMenu: [7, 10, 25, 50, 75, 100],
        //             language: {
        //                 paginate: {
        //                     next: '<i class="ti ti-chevron-right ti-sm"></i>',
        //                     previous: '<i class="ti ti-chevron-left ti-sm"></i>'
        //                 }
        //             },
        //             buttons: [
        //                 {
        //                     extend: 'collection',
        //                     className: 'btn btn-label-primary dropdown-toggle me-4 waves-effect waves-light border-none',
        //                     text: '<i class="ti ti-file-export ti-xs me-sm-1"></i> <span class="d-none d-sm-inline-block">تصدير</span>',
        //                     buttons: [
        //                         {
        //                             extend: 'print',
        //                             text: '<i class="ti ti-printer me-1" ></i>Print',
        //                             className: 'dropdown-item',
        //                             exportOptions: {
        //                                 columns: [2],
        //                                 // prevent avatar to be display
        //                                 format: {
        //                                     body: function (inner, coldex, rowdex) {
        //                                         if (inner.length <= 0) return inner;
        //                                         var el = $.parseHTML(inner);
        //                                         var result = '';
        //                                         $.each(el, function (index, item) {
        //                                             if (item.classList !== undefined && item.classList.contains('user-name')) {
        //                                                 result = result + item.lastChild.firstChild.textContent;
        //                                             } else if (item.innerText === undefined) {
        //                                                 result = result + item.textContent;
        //                                             } else result = result + item.innerText;
        //                                         });
        //                                         return result;
        //                                     }
        //                                 }
        //                             },
        //                             customize: function (win) {
        //                                 //customize print view for dark
        //                                 $(win.document.body)
        //                                     .css('color', config.colors.headingColor)
        //                                     .css('border-color', config.colors.borderColor)
        //                                     .css('background-color', config.colors.bodyBg);
        //                                 $(win.document.body)
        //                                     .find('table')
        //                                     .addClass('compact')
        //                                     .css('color', 'inherit')
        //                                     .css('border-color', 'inherit')
        //                                     .css('background-color', 'inherit');
        //                             }
        //                         },
        //                         {
        //                             extend: 'csv',
        //                             text: '<i class="ti ti-file-text me-1" ></i>Csv',
        //                             className: 'dropdown-item',
        //                             exportOptions: {
        //                                 columns: [2],
        //                                 // prevent avatar to be display
        //                                 format: {
        //                                     body: function (inner, coldex, rowdex) {
        //                                         if (inner.length <= 0) return inner;
        //                                         var el = $.parseHTML(inner);
        //                                         var result = '';
        //                                         $.each(el, function (index, item) {
        //                                             if (item.classList !== undefined && item.classList.contains('user-name')) {
        //                                                 result = result + item.lastChild.firstChild.textContent;
        //                                             } else if (item.innerText === undefined) {
        //                                                 result = result + item.textContent;
        //                                             } else result = result + item.innerText;
        //                                         });
        //                                         return result;
        //                                     }
        //                                 }
        //                             }
        //                         },
        //                         {
        //                             extend: 'excel',
        //                             text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
        //                             className: 'dropdown-item',
        //                             exportOptions: {
        //                                 columns: [2],
        //                                 // prevent avatar to be display
        //                                 format: {
        //                                     body: function (inner, coldex, rowdex) {
        //                                         if (inner.length <= 0) return inner;
        //                                         var el = $.parseHTML(inner);
        //                                         var result = '';
        //                                         $.each(el, function (index, item) {
        //                                             if (item.classList !== undefined && item.classList.contains('user-name')) {
        //                                                 result = result + item.lastChild.firstChild.textContent;
        //                                             } else if (item.innerText === undefined) {
        //                                                 result = result + item.textContent;
        //                                             } else result = result + item.innerText;
        //                                         });
        //                                         return result;
        //                                     }
        //                                 }
        //                             }
        //                         },
        //                         {
        //                             extend: 'pdf',
        //                             text: '<i class="ti ti-file-description me-1"></i>Pdf',
        //                             className: 'dropdown-item',
        //                             exportOptions: {
        //                                 columns: [2],
        //                                 // prevent avatar to be display
        //                                 format: {
        //                                     body: function (inner, coldex, rowdex) {
        //                                         if (inner.length <= 0) return inner;
        //                                         var el = $.parseHTML(inner);
        //                                         var result = '';
        //                                         $.each(el, function (index, item) {
        //                                             if (item.classList !== undefined && item.classList.contains('user-name')) {
        //                                                 result = result + item.lastChild.firstChild.textContent;
        //                                             } else if (item.innerText === undefined) {
        //                                                 result = result + item.textContent;
        //                                             } else result = result + item.innerText;
        //                                         });
        //                                         return result;
        //                                     }
        //                                 }
        //                             }
        //                         },
        //                         {
        //                             extend: 'copy',
        //                             text: '<i class="ti ti-copy me-1" ></i>Copy',
        //                             className: 'dropdown-item',
        //                             exportOptions: {
        //                                 columns: [2],
        //                                 // prevent avatar to be display
        //                                 format: {
        //                                     body: function (inner, coldex, rowdex) {
        //                                         if (inner.length <= 0) return inner;
        //                                         var el = $.parseHTML(inner);
        //                                         var result = '';
        //                                         $.each(el, function (index, item) {
        //                                             if (item.classList !== undefined && item.classList.contains('user-name')) {
        //                                                 result = result + item.lastChild.firstChild.textContent;
        //                                             } else if (item.innerText === undefined) {
        //                                                 result = result + item.textContent;
        //                                             } else result = result + item.innerText;
        //                                         });
        //                                         return result;
        //                                     }
        //                                 }
        //                             }
        //                         }
        //                     ]
        //                 },
        //                 {
        //                     text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة مدرسة</span>',
        //                     className: 'create-new btn btn-primary waves-effect waves-light'
        //                 }
        //             ],
        //             responsive: {
        //                 details: {
        //                     display: $.fn.dataTable.Responsive.display.modal({
        //                         header: function (row) {
        //                             var data = row.data();
        //                             return 'تفاصيل مدرسة ' + data['name'];
        //                         }
        //                     }),
        //                     type: 'column',
        //                     renderer: function (api, rowIdx, columns) {
        //                         var data = $.map(columns, function (col, i) {
        //                             return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
        //                                 ? '<tr data-dt-row="' +
        //                                 col.rowIndex +
        //                                 '" data-dt-column="' +
        //                                 col.columnIndex +
        //                                 '">' +
        //                                 '<td>' +
        //                                 col.title +
        //                                 ':' +
        //                                 '</td> ' +
        //                                 '<td>' +
        //                                 col.data +
        //                                 '</td>' +
        //                                 '</tr>'
        //                                 : '';
        //                         }).join('');
        //
        //                         return data ? $('<table class="table"/><tbody />').append(data) : false;
        //                     }
        //                 }
        //             },
        //             initComplete: function (settings, json) {
        //                 $('.card-header').after('<hr class="my-0">');
        //             }
        //         });
        //         $('div.head-label').html('<h5 class="card-title mb-0">المدارس</h5>');
        //     }
        //
        //     // Add New record
        //     // ? Remove/Update this code as per your requirements
        //     var count = 101;
        //     // On form submit, if form is valid
        //     fv.on('core.form.valid', function () {
        //         var $new_name = $('.add-new-record .dt-name').val(),
        //             $new_address = $('.add-new-record .dt-address').val(),
        //             $new_note = $('.add-new-record .dt-note').val(),
        //             $new_type = $('#type').val(),
        //             $new_user = $('#user_id').val();
        //
        //
        //         if ($new_name !== '') {
        //             // AJAX request to send form data to server
        //             $.ajax({
        //                 url: '/schools/store',  // Make sure this matches your route
        //                 type: 'POST',
        //                 dataType: 'json',
        //                 data: {
        //                     name: $new_name,
        //                     address: $new_address,
        //                     note: $new_note,
        //                     type: $new_type,
        //                     user_id: $new_user,
        //                     _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token for Laravel
        //                 },
        //                 success: function (response) {
        //                     if (response.success) {
        //
        //                         var timerInterval;
        //                         Swal.fire({
        //                             title: 'تم بنجاح!',
        //                             html: 'تمت إضافة  <strong></strong> بنجاح.',
        //                             timer: 2000,
        //                             customClass: {
        //                                 confirmButton: 'btn btn-primary waves-effect waves-light'
        //                             },
        //                             buttonsStyling: false,
        //                             willOpen: function () {
        //                                 Swal.showLoading();
        //                                 timerInterval = setInterval(function () {
        //                                     Swal.getHtmlContainer().querySelector('strong').textContent = $new_name;
        //                                 }, 100);
        //                             },
        //                             willClose: function () {
        //                                 clearInterval(timerInterval);
        //                             }
        //                         }).then(function (result) {
        //                             if (
        //                                 // Read more about handling dismissals
        //                                 result.dismiss === Swal.DismissReason.timer
        //                             ) {
        //                                 dt_basic.ajax.reload();
        //                             }
        //                         });
        //
        //                         // Optionally, clear the form fields
        //                         $('.add-new-record .dt-name, .add-new-record .dt-address, .add-new-record .dt-note').val('');
        //                         $('#type, #user_id').empty();
        //                     }
        //                 },
        //                 error: function (xhr) {
        //                     // Handle errors here (optional)
        //                     let response = JSON.parse(xhr.responseText);
        //                     Swal.fire({
        //                         title: 'أوبس ! هناك خطأ',
        //                         text: response.message,
        //                         icon: 'error',
        //                         customClass: {
        //                             confirmButton: 'btn btn-primary waves-effect waves-light'
        //                         },
        //                         buttonsStyling: false
        //                     });
        //                 }
        //             });
        //         }
        //
        //     });
        //
        //     // Delete Record
        //     $('.datatables-basic tbody').on('click', '.delete-record', function () {
        //         // dt_basic.row($(this).parents('tr')).remove().draw();
        //         var row = dt_basic.row($(this).parents('tr')); // Get the row
        //         var id = row.data().id; // Assuming the id field is available
        //         var name = row.data().name;
        //
        //         // SweetAlert2 confirmation dialog
        //         Swal.fire({
        //             title: 'أنت على وشك حذف مدرسة',
        //             text: 'هل أنت متأكد من حذف مدرسة ' + name,
        //             icon: 'warning',
        //             showCancelButton: true,
        //             confirmButtonText: 'نعم، قم بحذفه!',
        //             cancelButtonText: 'إلغاء',
        //             customClass: {
        //                 confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
        //                 cancelButton: 'btn btn-label-secondary waves-effect waves-light'
        //             },
        //             buttonsStyling: false
        //         }).then(function (result) {
        //             if (result.isConfirmed) {
        //                 // Proceed with deletion via AJAX
        //                 $.ajax({
        //                     url: `/schools/${id}`, // Adjust this URL to match your route
        //                     type: 'DELETE',
        //                     data: {
        //                         _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
        //                     },
        //                     success: function (result) {
        //                         // Remove the row from the DataTable
        //                         row.remove().draw();
        //                         // Show success message
        //                         Swal.fire({
        //                             icon: 'success',
        //                             title: 'تم الحذف بنجاح !',
        //                             text: 'تم حذف مدرسة ' + name + ' بنجاح',
        //                             customClass: {
        //                                 confirmButton: 'btn btn-success waves-effect waves-light'
        //                             }
        //                         });
        //                     },
        //                     error: function (xhr, status, error) {
        //                         // Handle the error
        //                         Swal.fire({
        //                             icon: 'error',
        //                             title: 'أوبس ! هناك خطأ',
        //                             text: 'There was an error deleting the record: ' + xhr.responseText,
        //                             customClass: {
        //                                 confirmButton: 'btn btn-danger waves-effect waves-light'
        //                             }
        //                         });
        //                     }
        //                 });
        //             }
        //         });
        //     });
        //
        //     // Filter form control to default size
        //     // ? setTimeout used for multilingual table initialization
        //     setTimeout(() => {
        //         $('.dataTables_filter .form-control').removeClass('form-control-sm');
        //         $('.dataTables_length .form-select').removeClass('form-select-sm');
        //     }, 300);
        // });

    </script>

@endsection
