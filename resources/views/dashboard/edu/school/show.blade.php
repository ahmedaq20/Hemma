@extends('layouts.dashboard')


@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-profile.css') }}" />
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-6">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('assets/img/pages/profile-banner.png') }}" alt="Banner image" class="rounded-top" />
                </div>
                <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-5">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img
                            src="{{ asset('assets/img/logo.jpg') }}"
                            alt="user image"
                            class="d-block h-auto ms-0 ms-sm-6 rounded user-profile-img" />
                    </div>
                    <div class="flex-grow-1 mt-3 mt-lg-5">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4 class="mb-2 mt-lg-6">{{ $school->name }}</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4 my-2">

                                    <li class="list-inline-item d-flex gap-2 align-items-center">
                                        <i class="ti ti-map-pin ti-lg"></i><span class="fw-medium">{{ $school->address ?: '-' }}</span>
                                    </li>
                                </ul>
                            </div>
                            <a href="javascript:void(0)" class="btn btn-label-success mb-1">
                                <i class="ti ti-check ti-xs me-2"></i>فعالة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Header -->

    <!-- Navbar pills -->
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
                <ul class="nav nav-pills flex-column flex-sm-row mb-6 gap-2 gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'schools.show' ? 'active' : '' }}" href="{{ route('schools.show', $school->id) }}"
                        ><i class="ti-sm ti ti-user-check me-1_5"></i>نظرة عامة</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'schools.show.employees' ? 'active' : '' }}" href="{{ route('schools.show.employees', $school->id) }}"
                        ><i class="ti-sm ti ti-users me-1_5"></i>الموظفين</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'schools.show.rooms' ? 'active' : '' }}" href="{{ route('schools.show.rooms', $school->id) }}"
                        ><i class="ti-sm ti ti-layout-grid me-1_5"></i> الفصول الدراسية</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-link me-1_5"></i> النشاطات</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!--/ Navbar pills -->

    @yield('school_details')

@endsection

@section('js')
    <script !src="">
        /**
         *  Pages User Profile (jquery)
         */

        'use strict';

        $(function () {
            //  Projects table
            var dt_projects_table = $('.datatables-projects');

            if (dt_projects_table.length) {
                var dt_project = dt_projects_table.DataTable({
                    ajax: assetsPath + 'json/user-profile.json',
                    columns: [
                        { data: '' },
                        { data: 'id' },
                        { data: 'project_name' },
                        { data: 'project_leader' },
                        { data: '' },
                        { data: 'status' },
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
                            searchable: false,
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
                            responsivePriority: 4,
                            render: function (data, type, full, meta) {
                                var $user_img = full['project_img'],
                                    $name = full['project_name'],
                                    $date = full['date'];
                                if ($user_img) {
                                    // For Avatar image
                                    var $output =
                                        '<img src="' + assetsPath + 'img/icons/brands/' + $user_img + '" alt="Avatar" class="rounded-circle">';
                                } else {
                                    // For Avatar badge
                                    var stateNum = Math.floor(Math.random() * 6);
                                    var states = ['success', 'danger', 'warning', 'info', 'primary', 'secondary'];
                                    var $state = states[stateNum],
                                        $name = full['project_name'],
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
                                    '<span class="text-truncate fw-medium text-heading">' +
                                    $name +
                                    '</span>' +
                                    '<small class="text-truncate">' +
                                    $date +
                                    '</small>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            }
                        },
                        {
                            // Task
                            targets: 3,
                            render: function (data, type, full, meta) {
                                var $task = full['project_leader'];
                                return '<span class="text-heading">' + $task + '</span>';
                            }
                        },
                        {
                            // Teams
                            targets: 4,
                            orderable: false,
                            searchable: false,
                            render: function (data, type, full, meta) {
                                var $team = full['team'],
                                    $team_item = '',
                                    $team_count = 0;
                                for (var i = 0; i < $team.length; i++) {
                                    $team_item +=
                                        '<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" title="Kim Karlos" class="avatar avatar-sm pull-up">' +
                                        '<img class="rounded-circle" src="' +
                                        assetsPath +
                                        'img/avatars/' +
                                        $team[i] +
                                        '"  alt="Avatar">' +
                                        '</li>';
                                    $team_count++;
                                    if ($team_count > 2) break;
                                }
                                if ($team_count > 2) {
                                    var $remainingAvatars = $team.length - 3;
                                    if ($remainingAvatars > 0) {
                                        $team_item +=
                                            '<li class="avatar avatar-sm">' +
                                            '<span class="avatar-initial rounded-circle pull-up text-heading" data-bs-toggle="tooltip" data-bs-placement="top" title="' +
                                            $remainingAvatars +
                                            ' more">+' +
                                            $remainingAvatars +
                                            '</span >' +
                                            '</li>';
                                    }
                                }
                                var $team_output =
                                    '<div class="d-flex align-items-center">' +
                                    '<ul class="list-unstyled d-flex align-items-center avatar-group mb-0 z-2">' +
                                    $team_item +
                                    '</ul>' +
                                    '</div>';
                                return $team_output;
                            }
                        },
                        {
                            // Label
                            targets: -2,
                            render: function (data, type, full, meta) {
                                var $status_number = full['status'];
                                return (
                                    '<div class="d-flex align-items-center">' +
                                    '<div class="progress w-100 me-3" style="height: 6px;">' +
                                    '<div class="progress-bar" style="width: ' +
                                    $status_number +
                                    '" aria-valuenow="' +
                                    $status_number +
                                    '" aria-valuemin="0" aria-valuemax="100"></div>' +
                                    '</div>' +
                                    '<span class="text-heading">' +
                                    $status_number +
                                    '</span></div>'
                                );
                            }
                        },
                    ],
                    buttons: [
                        {
                            text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">فتح فصل جديد</span>',
                            className: 'create-new btn btn-primary waves-effect waves-light'
                        }
                    ],
                    order: [[2, 'desc']],
                    dom: '<"card-header pb-0 pt-sm-0"<"head-label text-center"><"d-flex justify-content-center justify-content-md-end"f>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    displayLength: 4,
                    language: {
                        search: '',
                        searchPlaceholder: 'Search Project',
                        paginate: {
                            next: '<i class="ti ti-chevron-right ti-sm"></i>',
                            previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                        }
                    },
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'Details of "' + data['project_name'] + '" Project';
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
                    }
                });
                $('div.head-label').html('<h5 class="card-title mb-0">الفصول الدراسية</h5>');
            }

            // Filter form control to default size
            // ? setTimeout used for multilingual table initialization
            setTimeout(() => {
                $('.dataTables_filter .form-control').removeClass('form-control-sm');
                $('.dataTables_length .form-select').removeClass('form-select-sm');
            }, 300);
        });

    </script>
@endsection
