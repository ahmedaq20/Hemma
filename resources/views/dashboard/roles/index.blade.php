@extends('layouts.dashboard')

@section('css')

@endsection

@section('content')
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">قائمة الأدوار</h4>

        <p class="mb-6">
            قائمة الأدوار توفر الوصول إلى القوائم والمميزات بحسب  <br />
            ما يتم تسجيله من قبل المسؤول لكل مستخدم
        </p>
        <!-- Role cards -->
        <div class="row g-6">

            @foreach ($roles as $key => $role)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-normal mb-0 text-body">{{$role->users->count()}} من المستخدمين</h6>
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                    @foreach($role->users->take(3) as $user)
                                        @php
                                            $randomColor = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
                                        @endphp
                                    <li
                                        data-bs-toggle="tooltip"
                                        data-popup="tooltip-custom"
                                        data-bs-placement="top"
                                        title="{{$user->name}}"
                                        class="avatar pull-up">
                                        <img class="rounded-circle"
                                             src="https://placehold.co/150/{{ ltrim($randomColor, '#') }}/FFF?text={{ mb_substr($user->name, 0,1, 'utf-8')}}" alt="Avatar" />
                                    </li>
                                    @endforeach

                                    @if($role->users->count() > 3)
                                            <li class="avatar">
                                            <span
                                                class="avatar-initial rounded-circle pull-up"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                title="أكثر من {{$role->users->count() - 3}}">+{{$role->users->count() - 3}}</span>
                                            </li>
                                    @endif

                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="role-heading">
                                    <h5 class="mb-1">{{ $role->name }}</h5>
        {{--                                <a--}}
        {{--                                    href="javascript:;"--}}
        {{--                                    data-bs-toggle="modal"--}}
        {{--                                    data-bs-target="#addRoleModal"--}}
        {{--                                    class="role-edit-modal">--}}
        {{--                                    <span><i class="ti ti-pencil ti-md text-heading"></i></span>--}}
        {{--                                </a>--}}
                                </div>
    {{--                            <a href="javascript:void(0);"><i class="ti ti-copy ti-md text-heading"></i></a>--}}
                                @can('role-edit')
                                    <a href="javascript:;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addRoleModal"
                                        class="role-edit-modal">
                                        <span><i class="ti ti-pencil ti-md text-heading"></i></span>
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach



            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card h-100">
                    <div class="row h-100">
                        <div class="col-sm-7">
                            <div class="card-body text-sm-start text-right">
                                <button
                                    data-bs-target="#addRoleModal"
                                    data-bs-toggle="modal"
                                    class="btn btn-sm btn-primary mb-4 text-nowrap add-new-role">
                                    أضف دور جديد
                                </button>
                                <p class="mb-0">
                                    أضف دور جديد, <br />
                                    إذا ليس موجود.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4">
                                <img
                                    src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
                                    class="img-fluid mt-sm-4 mt-md-0"
                                    alt="add-new-roles"
                                    width="83" />
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        <!--/ Role cards -->

        <!-- Add Role Modal -->
        <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-add-new-role">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-6">
                            <h4 class="role-title mb-2">إضافة دور جديد</h4>
                            <p>حدد أذونات الدور</p>
                        </div>
                        <!-- Add role form -->
                        <form id="addRoleForm" class="row g-6" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label" for="name">اسم الدور</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    placeholder="أدخل اسم الدور"
                                    tabindex="-1" />
                            </div>
                            <div class="col-12">
                                <h5 class="mb-6">الأذونات</h5>
                                <!-- Permission table -->
                                <div class="table-responsive">
                                    <table class="table table-flush-spacing">
                                        <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-heading" colspan="2">
                                                مسؤول النظام
                                                <i class="ti ti-info-circle"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="تسمح بكامل صلاحيات الوصول للنظام"></i>
                                            </td>
                                            <td colspan="2">
                                                <div class="d-flex justify-content-end">
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox" id="selectAll" />
                                                        <label class="form-check-label" for="selectAll"> تحديد الكل </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>


                                        @foreach ($permission->chunk(4) as $permissionRow)
                                            <tr>
                                                @foreach ($permissionRow->chunk(1) as $permissionSet)
                                                    <td class="text-nowrap fw-medium text-heading">
                                                        <div class="d-flex justify-content-start">
                                                            @foreach ($permissionSet as $permission)
                                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                                    <input class="form-check-input"
                                                                           type="checkbox"
                                                                           id="{{ $permission->name }}"
                                                                           value="{{ $permission->id }}"
                                                                           name="permission[{{$permission->id}}]" />
                                                                    <label class="form-check-label" for="{{ $permission->name }}">
                                                                        {{ trans('permission.' . $permission->name) }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                @endforeach
                                                    @for ($i = $permissionRow->count(); $i < 4; $i++)
                                                        <td></td>
                                                    @endfor
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <!-- Permission table -->
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary me-3">حفظ</button>
                                <button
                                    type="reset"
                                    class="btn btn-label-secondary"
                                    data-bs-dismiss="modal"
                                    aria-label="Close">
                                    إلغاء
                                </button>
                            </div>
                        </form>
                        <!--/ Add role form -->
                    </div>
                </div>
            </div>
        </div>
        <!--/ Add Role Modal -->

        <!-- / Add Role Modal -->
    </div>
    <!-- / Content -->
@endsection

@section('js')
    <script !src="">

        'use strict';

        document.addEventListener('DOMContentLoaded', function (e) {
            (function () {
                // add role form validation
                let fv = FormValidation.formValidation(document.getElementById('addRoleForm'), {
                    fields: {
                        name: {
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
                            rowSelector: '.col-12'
                        }),
                        submitButton: new FormValidation.plugins.SubmitButton(),
                        // Submit the form when all fields are valid
                        // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        autoFocus: new FormValidation.plugins.AutoFocus()
                    }
                });

                // submit new role
                fv.on('core.form.valid', function () {
                    console.log('submit')
                    var $roleName = $('#name').val();
                    const checkedPermissions = document.querySelectorAll('input[name^="permission["]:checked');
                    const selectedValues = Array.from(checkedPermissions).map(checkbox => checkbox.value);

                    if ($roleName !== '') {
                        // AJAX request to send form data to server
                        $.ajax({
                            url: '/roles/store',  // Make sure this matches your route
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                name: $roleName,
                                permission: selectedValues,
                                _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token for Laravel
                            },
                            success: function (response) {
                                if (response.success) {
                                    $('#addRoleModal').modal('hide'); // Replace 'yourModalId' with the actual modal ID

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
                                                Swal.getHtmlContainer().querySelector('strong').textContent = $roleName;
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
                                    $('#name').val('');
                                    // Uncheck all checkboxes
                                    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                                        checkbox.checked = false;
                                    });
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


                // Select All checkbox click
                const selectAll = document.querySelector('#selectAll'),
                    checkboxList = document.querySelectorAll('[type="checkbox"]');
                selectAll.addEventListener('change', t => {
                    checkboxList.forEach(e => {
                        e.checked = t.target.checked;
                    });
                });
            })();
        });
    </script>
@endsection
