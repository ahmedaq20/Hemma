@extends('layouts.dashboard')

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
                                <a href="{{ route('people.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  إضافة جديد
                                </a>
                              </div>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>#</th>

									<th >رقم الهوية</th>
									<th >الأسم </th>
									<th >الحالة الإجتماعية </th>
									<th >رقم هوية الزوجة</th>
									<th >عدد أفراد الأسرة</th>
									<th >العنوان</th>
									<th >رقم الجوال</th>


									<th >الحالة</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($people as $person)
                                        <tr>
                                            <td>{{ ++$i }}</td>

										<td >{{ $person->id_number }}</td>
										<td >{{ $person->f_name }} {{ $person->s_name }} {{ $person->g_name }} {{ $person->l_name }}</td>

                                            @if($person->social_status == "married")
                                                <td >متزوج</td>
                                            @elseif($person->social_status == "unmarried")
                                                <td >أعزب</td>
                                            @elseif($person->social_status == "divorced")
                                                <td >مطلق</td>
                                            @elseif($person->social_status == "widow")
                                                <td >أرمل</td>
                                            @else
                                                <td ></td>
                                            @endif

										<td >{{ $person->wife_id_number }}</td>
										<td >{{ $person->family_number }}</td>
										<td >{{ $person->address }}</td>
										<td >{{ $person->phone }}</td>


										<td >
                                            @if($person->status == "approved")
                                                <span class="badge badge-success">مقبول</span>
                                            @else
                                                <span class="badge badge-warning">قيد التدقيق</span>
                                            @endif
                                        </td>

                                            <td>
                                                <form action="{{ route('people.destroy', $person->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('people.show', $person->id) }}"><i class="fa fa-fw fa-eye"></i></a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('people.edit', $person->id) }}"><i class="fa fa-fw fa-edit"></i></a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i></button>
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
@endsection

@if($message = Session::get('success'))
    @section('script')
        $.notify({
        icon: 'la la-bell',
        title: 'تمت العملية بنجاح',
        message: '{{ $message }}',
        },{
        type: 'success',
        placement: {
        from: "bottom",
        align: "left"
        },
        time: 1000,
        });
    @endsection
@endif
