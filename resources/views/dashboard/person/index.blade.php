@extends('layouts.dashboard')

@section('css')

@endsection

@section('content')

    <div class="card mb-6">
        <div class="card-widget-separator-wrapper">
            <div class="card-body card-widget-separator">
                <div class="row gy-4 gy-sm-1">
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-1 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ $people->count() }}</h4>
                                <p class="mb-0">مستفيد</p>
                            </div>
                            <div class="avatar me-sm-6">
                            <span class="avatar-initial rounded bg-label-secondary text-heading">
                              <i class="ti ti-user ti-26px"></i>
                            </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none me-6" />
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-2 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ $notComplete }}</h4>
                                <p class="mb-0">بيانات غير مكتملة</p>
                            </div>
                            <div class="avatar me-lg-6">
                            <span class="avatar-initial rounded bg-label-secondary text-heading">
                              <i class="ti ti-circle-minus ti-26px"></i>
                            </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none" />
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center border-end pb-4 pb-sm-0 card-widget-3">
                            <div>
                                <h4 class="mb-0">{{ $numberOfAcceptPersons }}</h4>
                                <p class="mb-0">مقبول</p>
                            </div>
                            <div class="avatar me-sm-6">
                            <span class="avatar-initial rounded bg-label-secondary text-heading">
                              <i class="ti ti-checks ti-26px"></i>
                            </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">{{ $numberOfPatients }}</h4>
                                <p class="mb-0">مريض</p>
                            </div>
                            <div class="avatar">
                            <span class="avatar-initial rounded bg-label-secondary text-heading">
                              <i class="ti ti-stethoscope ti-26px"></i>
                            </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- DataTable with Buttons -->
    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">فلترة</h5>
            <div class="d-flex justify-content-between align-items-center row pt-4 gap-4 gap-md-0">
                <div class="col-md-6 person_area"></div>
                <div class="col-md-6 person_zone"></div>
            </div>
        </div>

        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table">
                <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>الأسم</th>
                    <th>الحالة الإحتماعية</th>
                    <th>رقم هوية الزوجة</th>
                    <th>عدد أفراد الأسرة</th>
                    <th>العنوان</th>
                    <th>رقم الجوال</th>
                    <th>الحالة</th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
                </thead>
            </table>
        </div>
    </div>


    <!--Change Status  Modal -->
    <div class="modal fade" id="changeStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">إعتماد بيانات مستفيد</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="close"></button>
                    </div>
                    <div class="modal-body">
                        <div style="text-align: center">
                            <i class="ti ti-circle-dashed-check text-danger" style="font-size: xxx-large"></i>
                            <br>
                            <br>
                            أنت على وشك قبول بيانات هذا المستفيد
                            <br>
                            هل أنت متأكد من صحة بياناته ؟
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                            إلغاء
                        </button>
                        <button type="button" class="btn btn-primary">إعتماد</button>
                    </div>
                </div>
            </div>
        </div>

    <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form class="modal-content" action="{{ route('persons.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">استيراد بيانات من ملف اكسل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">المنطقة</label>
                        <select name="area_id" class="form-select" required>
                            <option value="">اختر المنطقة</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الملف</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>

                    {{-- أخطاء التحقق --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- رسالة نجاح --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اغلاق</button>
                    <button type="submit" class="btn btn-primary">استيراد</button>
                </div>
            </form>
        </div>
    </div>


@endsection

@section('js')
    <script !src="">
        'use strict';

        let fv, offCanvasEl;
        let areasData = 'api/all-persons';

        document.addEventListener('DOMContentLoaded', function (e) {
            (function () {
                const formAddNewRecord = document.getElementById('form-add-new-record');

                setTimeout(() => {
                    const newRecord = document.querySelector('.create-new');

                    // To open offCanvas, to add new record
                    if (newRecord) {
                        newRecord.addEventListener('click', function () {
                            window.location.href = '{{ route('people.create') }}' ;
                        });
                    }
                }, 200);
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
                        dataSrc: ''
                    },
                    columns: [
                        { data: '' },
                        { data: 'id' },
                        { data: '' },
                        { data: 'social_status' },
                        { data: 'wife_id_number' },
                        { data: 'family_number' },
                        { data: 'address' },
                        { data: 'phone' },
                        { data: 'status' },
                        { data: 'area_id' },
                        { data: 'zone' },
                        { data: 'id_number' },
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
                                var $name = full['f_name'] + ' ' + full['s_name'] + ' ' + full['g_name'] + ' ' + full['l_name'];
                                var $wife_id_number = full['id_number'];
                                // Creates full output for row
                                var $row_output =
                                    '<div class="d-flex justify-content-start align-items-center user-name">' +
                                    '<div class="d-flex flex-column">' +
                                    '<span class="emp_name text-truncate">' +
                                    $name +
                                    '</span>' +
                                    '<small class="emp_post text-truncate text-muted">' +
                                    $wife_id_number +
                                    '</small>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            }
                        },
                        {
                            // Social Status
                            responsivePriority: 3,
                            targets: 3,
                            render: function (data, type, full, meta) {
                                var $s = full['social_status'];

                                var $status = {
                                    'married' : { title: 'متزوج', class: 'bg-label-success' },
                                    'unmarried' : { title: 'أعزب', class: ' bg-label-warning' },
                                    'divorced' : { title: 'مطلق', class: ' bg-label-danger' },
                                    'widow' : { title: 'أرمل', class: ' bg-label-info' },
                                    '' : { title: '', class: '' },
                                };
                                if (typeof $status[$s] === 'null') {
                                    return data || '';
                                }
                                return (
                                    '<span class="badge ' + $status[$s].class + '">' + $status[$s].title + '</span>'
                                );
                            }
                        },
                        {
                            // Wife id number
                            targets: 4,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                return data;
                            }
                        },
                        {
                            // Family Number
                            targets: 5,
                            searchable: true,
                            orderable: true,
                            render: function (data, type, full, meta){
                                return data.toString();
                            }
                        },
                        {
                            // Status
                            targets: 8,
                            render: function (data, type, full, meta) {
                                var $s = full['status'];

                                var $status = {
                                    'not-approved' : { title: 'قيد التدقيق', class: 'bg-label-warning' },
                                    'approved' : { title: 'مقبول', class: ' bg-label-success' },
                                };
                                if (typeof $status[$s] === 'null') {
                                    return data || '';
                                }
                                return (
                                    '<span class="badge ' + $status[$s].class + '">' + $status[$s].title + '</span>'
                                );
                            }
                        },
                        {
                            // area
                            targets: 9,
                            title: 'المنطقة',
                            visible: false,
                            render: function (data, type, full, meta) {
                                return full.area.name;

                            }
                        },
                        {
                            // zone
                            targets: 10,
                            title: 'المربع',
                            visible: false,
                            render: function (data, type, full, meta) {
                                return full.zone;
                            }
                        },
                        {
                            // id number
                            targets: 11,
                            title: 'رقم الهوية',
                            visible: false,
                            render: function (data, type, full, meta) {
                                return full.id_number;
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
                                    @can('data-check')
                                    '<li><a href="javascript:;" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changeStatusModal">إعتماد البيانات</a></li>' +
                                    @endcan
                                    '<li><a href="javascript:;" class="dropdown-item">عرض البيانات</a></li>' +
                                    '<div class="dropdown-divider"></div>' +
                                    '<li><a href="javascript:;" class="dropdown-item text-danger delete-record">حذف</a></li>' +
                                    '</ul>' +
                                    '</div>' +
                                    '<a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit"><i class="ti ti-pencil ti-md"></i></a>'
                                );
                            }
                        }
                    ],
                    order: [[4, 'desc']],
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
                        @can('import-data')
                        {
                            className: 'btn btn-label-success  me-4 waves-effect waves-light border-none',
                            text: '<i class="ti ti-file-import ti-xs me-sm-1"></i> <span class="d-none d-sm-inline-block">استيراد</span>',
                            action: function () {
                                $('#importModal').modal('show');
                            }
                        },
                        @endcan
                        @can('export-data')
                        {
                            extend: 'collection',
                            className: 'btn btn-label-primary dropdown-toggle me-4 waves-effect waves-light border-none',
                            text: '<i class="ti ti-file-export ti-xs me-sm-1"></i> <span class="d-none d-sm-inline-block">تصدير</span>',
                            buttons: [
                                {
                                    extend: 'excel',
                                    text: '<i class="ti ti-file-spreadsheet me-1"></i>ملف إكسل',
                                    className: 'dropdown-item',
                                    title: 'Persons ' + @json(date('D d-M-Y') . " " . time()) ,
                                    exportOptions: {
                                        columns: [11 ,2 ,3, 4, 5, 6, 7, 9, 10],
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
                            ]
                        },
                        @endcan
                        {
                            text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">إضافة مستفيد</span>',
                            className: 'create-new btn btn-primary waves-effect waves-light'
                        }
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'تفاصيل المستفيد ' + data['name'];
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
                        // Adding area filter once table initialized
                        this.api()
                            .columns(9)
                            .every(function () {
                                var column = this;
                                var select = $(
                                    '<select id="PersonArea" class="form-select text-capitalize"><option value=""> إختر منطقة </option></select>'
                                )
                                    .appendTo('.person_area')
                                    .on('change', function () {
                                        var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                                    });
                                column
                                    .data()
                                    .map(function (d,j){
                                        return column.cell(j, 9).node().textContent;
                                    })
                                    .unique()
                                    .sort()
                                    .each(function (d, j) {
                                        select.append('<option value="' + d + '">' + d + '</option>');
                                    });
                            });
                        // Adding zone filter once table initialized
                        this.api()
                            .columns(10)
                            .every(function () {
                                var column = this;
                                var select = $(
                                    '<select id="PersonZone" class="form-select text-capitalize"><option value=""> إختر المربع </option></select>'
                                )
                                    .appendTo('.person_zone')
                                    .on('change', function () {
                                        var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                                    });

                                column
                                    .data()
                                    .unique()
                                    .sort()
                                    .each(function (d, j) {
                                        select.append('<option value="' + d + '">' + d + '</option>');
                                    });
                            });
                    }
                });
                $('div.head-label').html('<h5 class="card-title mb-0">المستفيدين</h5>');
            }

            // Delete Record
            $('.datatables-basic tbody').on('click', '.delete-record', function () {
                // dt_basic.row($(this).parents('tr')).remove().draw();
                var row = dt_basic.row($(this).parents('tr')); // Get the row
                var id = row.data().id; // Assuming the id field is available
                var name = row.data().f_name + ' ' + row.data().s_name + ' ' + row.data().g_name + ' ' + row.data().l_name;

                // SweetAlert2 confirmation dialog
                Swal.fire({
                    title: 'أنت على وشك حذف مستفيد',
                    text: 'هل أنت متأكد من حذف المستفيد ' + name,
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
                            url: `/people/${id}`, // Adjust this URL to match your route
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
                                    text:  'تم حذف المستفيد ' + name + ' بنجاح',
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

    </script>
@endsection
