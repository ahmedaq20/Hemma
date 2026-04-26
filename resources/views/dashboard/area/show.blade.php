@extends('layouts.dashboard')


@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-profile.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/leaflet/leaflet.css') }}" />
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-6">
                <div class="user-profile-header-banner">
{{--                    <img src="{{ asset('assets/img/pages/profile-banner.png') }}" alt="Banner image"--}}
{{--                         class="rounded-top"/>--}}

                    <!-- Marker Circle & Polygon -->
                    <div class="leaflet-map rounded-top" id="shapeMap"></div>
                    <!-- /Marker Circle & Polygon -->
                </div>
                <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-5">
                    <div class="flex-grow-1 mt-3 mt-lg-5">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4 class="mb-2 mt-lg-6">
                                    <i class="ti ti-map-pin ti-lg"></i>
                                    {{ $area->name }}
                                    </h4>
                            </div>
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
                        <a class="nav-link {{ Route::currentRouteName() === 'schools.show' ? 'active' : '' }}"
                           href=""
                        ><i class="ti-sm ti ti-eye me-1_5"></i>نظرة عامة</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'areas.show.relief' ? 'active' : '' }}"
                           href="{{ route('areas.show.relief', $area->id) }}"
                        ><i class="ti-sm ti ti-heart-handshake me-1_5"></i>قطاع الإغاثة</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'areas.show.edu' ? 'active' : '' }}"
                           href="{{ route('areas.show.edu', $area->id) }}"
                        ><i class="ti-sm ti ti-school me-1_5"></i>قطاع التعليم</a
                        >
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-heart me-1_5"></i>قطاع الصحة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-meat me-1_5"></i>المطابخ المجتمعية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-tractor me-1_5"></i>قطاع الزراعة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-woman me-1_5"></i>الأيتام</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-disabled me-1_5"></i>ذوي الإحتياجات الخاصة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  {{ Route::currentRouteName() === 'areas.show.users' ? 'active' : '' }}"
                           href="{{ route('areas.show.users', $area->id) }}"
                        ><i class="ti-sm ti ti-users me-1_5"></i>المستخدمين</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"
                        ><i class="ti-sm ti ti-users me-1_5"></i>اعضاء اللجنة</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!--/ Navbar pills -->

    @yield('area_details')

@endsection

@section('js')

    <script src="{{ asset('assets/vendor/libs/leaflet/leaflet.js') }}"></script>
    <script !src="">
        'use strict';

        // Markers
        // --------------------------------------------------------------------
        const shapeMapVar = document.getElementById('shapeMap');
        if (shapeMapVar) {
            const markerMap = L.map('shapeMap').setView([31.35208, 34.3164011], 13);
            // const marker = L.marker([51.5, -0.09]).addTo(markerMap);
            // const circle = L.circle([51.508, -0.11], {
            //     color: 'red',
            //     fillColor: '#f03',
            //     fillOpacity: 0.5,
            //     radius: 500
            // }).addTo(markerMap);
            const polygon = L.polygon([
                [51.509, -0.08],
                [51.503, -0.06],
                [51.501, -0.047],
                [51.515, -0.02]
            ]).addTo(markerMap);
            L.tileLayer('https://{s}.tile.osm.org/{z}/{x}/{y}.png', {
                maxZoom: 13,
                minZoom: 13,

            }).addTo(markerMap);
        }


        $(function () {
            //  Projects table
            var dt_projects_table = $('.datatables-projects');

            if (dt_projects_table.length) {
                var dt_project = dt_projects_table.DataTable({
                    ajax: '',
                    columns: [
                        {data: ''},
                        {data: 'id'},
                        {data: 'name'},
                        {data: 'type'},
                        {data: 'branch'},
                        {data: 'number_of_students'},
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
                            targets: 2,
                            responsivePriority: 4,
                            render: function (data, type, full, meta) {
                                return data;
                            }
                        },
                        {
                            // type
                            targets: 3,
                            render: function (data, type, full, meta) {
                                var $task = full['type'];
                                return '<span class="text-heading">' + $task + '</span>';
                            }
                        },
                        {
                            // branch
                            targets: 4,
                            orderable: false,
                            searchable: false,
                            render: function (data, type, full, meta) {
                                return data;
                            }
                        },
                        {
                            // number of student
                            targets: -2,
                            render: function (data, type, full, meta) {
                                var $number = full['number_of_students'];
                                return (
                                    '<div class="d-flex align-items-center">' +
                                    '<div class="progress w-100 me-3" style="height: 6px;">' +
                                    '<div class="progress-bar" style="width: ' +
                                    $number +
                                    '" aria-valuenow="' +
                                    $number +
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
