@extends('layouts.dashboard.old')

@section('template_title')
    People
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                الأشخاص
                            </span>

                            <div class="float-right">
                                <a href="{{ route('people.create') }}" class="btn btn-primary btn-sm float-right"
                                   data-placement="left">
                                    إضافة جديد
                                </a>

                                <a href="" class="btn btn-success btn-sm float-right mr-3"
                                   data-toggle="modal" data-target="#importPersonsModal"
                                   data-placement="left">
                                    إستيراد
                                </a>

                                <!-- Modal -->
                                <div class="modal fade" id="importPersonsModal" tabindex="-1" role="dialog"
                                     aria-labelledby="importPersonsModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="importPersonsModalLabel">إستيراد من ملف
                                                    اكسل</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            @if(Auth::user()->hasRole('مدير النظام'))
                                                <form action="{{ route('user.import') }}" method="POST"
                                                      enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group mb-2 mb20">
                                                        <label for="area_id" class="form-label">المنطقة</label>
                                                        <select name="area_id" class="form-control" id="area_id"
                                                                required>
                                                            @foreach($areas ?? \App\Models\Area::all() as $area)
                                                                <option
                                                                        value="{{ $area->id }}">{{ $area->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        {!! $errors->first('area_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                                                    </div>

                                                    <div class="modal-body">
                                                        <input type="file" name="file" accept=".xlsx,.csv">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">استيراد</button>
                                                        <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">إلغاء
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{--                                <form action="{{ route('user.import') }}" method="POST" enctype="multipart/form-data">--}}
                                {{--                                    @csrf--}}
                                {{--                                    <input type="file" name="file" accept=".xlsx,.csv">--}}
                                {{--                                    <button type="submit">Import</button>--}}
                                {{--                                </form>--}}

                            </div>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>

                                    <th>رقم الهوية</th>
                                    <th>الأسم</th>
                                    <th>الحالة الإجتماعية</th>
                                    <th>رقم هوية الزوجة</th>
                                    <th>عدد أفراد الأسرة</th>
                                    <th>العنوان</th>
                                    <th>رقم الجوال</th>


                                    <th>الحالة</th>

                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($people as $person)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{{ $person->id_number }}</td>
                                        <td>{{ $person->f_name }} {{ $person->s_name }} {{ $person->g_name }} {{ $person->l_name }}</td>

                                        @if($person->social_status == "married")
                                            <td>متزوج</td>
                                        @elseif($person->social_status == "unmarried")
                                            <td>أعزب</td>
                                        @elseif($person->social_status == "divorced")
                                            <td>مطلق</td>
                                        @elseif($person->social_status == "widow")
                                            <td>أرمل</td>
                                        @else
                                            <td></td>
                                        @endif

                                        <td>{{ $person->wife_id_number }}</td>
                                        <td>{{ $person->family_number }}</td>
                                        <td>{{ $person->address }}</td>
                                        <td>{{ $person->phone }}</td>


                                        <td>
                                            @if($person->status == "approved")
                                                <span class="badge badge-success"
                                                      id="status-badge-{{ $person->id }}">مقبول</span>
                                            @else
                                                @can('data-check')
                                                    <span class="badge badge-warning"
                                                          data-toggle="modal"
                                                          data-target="#editingModal"
                                                          data-user-id="{{ $person->id }}"
                                                          id="status-badge-{{ $person->id }}"
                                                    >قيد التدقيق</span>
                                                @else
                                                    <span class="badge badge-warning">قيد التدقيق</span>
                                                @endcan
                                            @endif
                                        </td>

                                        <td>
                                            <form action="{{ route('people.destroy', $person->id) }}" method="POST">
                                                <a class="btn btn-sm btn-primary "
                                                   href="{{ route('people.show', $person->id) }}"><i
                                                            class="fa fa-fw fa-eye"></i></a>
                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('people.edit', $person->id) }}"><i
                                                            class="fa fa-fw fa-edit"></i></a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" data-confirm="هل أنت متأكد من رغبتك في حذف هذا المستفيد؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف"><i class="fa fa-fw fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--                {!! $people->withQueryString()->links() !!}--}}
            </div>
        </div>
    </div>



    @can('data-check')
        <!-- Modal check user-->
        <div class="modal fade" id="editingModal" tabindex="-1" role="dialog" aria-labelledby="editingModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editingModalLabel">تدقيق بيانات مستفيد</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        أنت على وشك قبول بيانات هذا المستفيد <br> هل أنت متأكد من صحة بياناته ؟
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary" id="acceptBtn"> قبول</button>
                    </div>
                </div>
            </div>
        </div>
    @endcan

@endsection

{{--@if($message = Session::get('success'))--}}
{{--    @section('script')--}}
{{--        $.notify({--}}
{{--        icon: 'la la-bell',--}}
{{--        title: 'تمت العملية بنجاح',--}}
{{--        message: '{{ $message }}',--}}
{{--        },{--}}
{{--        type: 'success',--}}
{{--        placement: {--}}
{{--        from: "bottom",--}}
{{--        align: "left"--}}
{{--        },--}}
{{--        time: 1000,--}}
{{--        });--}}
{{--    @endsection--}}
{{--@endif--}}

@section('script')
    {{--    <script>--}}


    $(document).ready(function () {
    // Event listener for when modal is shown
    $('#editingModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var userId = button.data('user-id'); // Extract user ID from data attribute

    // Update modal content dynamically based on user ID
    var modal = $(this);
    modal.find('.modal-body').html('أنت على وشك قبول بيانات هذا المستفيد <br> هل أنت متأكد من صحة بياناته ؟');

    // Event listener for accept button inside modal
    $('#acceptBtn').click(function () {

    $.ajax({
    url: '/users/' + userId + '/status',
    type: 'PUT',
    data: {
    _token: '{{ csrf_token() }}',
    },
    success: function (response) {
    // Update the status badge
    var badge = $('#status-badge-' + userId);
    badge.removeAttr('data-target');
    badge.removeAttr('data-toggle');
    badge.removeAttr('data-user-id');
    badge.removeClass('badge-warning').addClass('badge-success');
    badge.text('مقبول');
    $('#editingModal').modal('hide');
    },
    error: function (xhr, status, error) {
    alert('Error updating status');
    }
    });
    });
    });
    });

    {{--    </script>--}}

@endsection
