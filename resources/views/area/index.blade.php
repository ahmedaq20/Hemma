@extends('layouts.dashboard.old')

@section('template_title')
    المناطق
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                المناطق
                            </span>

                            <div class="float-right">
                                <a href="{{ route('areas.create') }}" class="btn btn-primary btn-sm float-right"
                                   data-placement="left">إضافة جديد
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

                                    <th>اسم المنطقة</th>

                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($areas as $area)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{{ $area->name }}</td>

                                        <td>
                                            <form action="{{ route('areas.destroy', $area->id) }}" method="POST">
                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('areas.edit', $area->id) }}"><i
                                                            class="fa fa-fw fa-edit"></i></a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        data-confirm="هل أنت متأكد من رغبتك في حذف هذه المنطقة؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف">
                                                    <i class="fa fa-fw fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--                {!! $areas->withQueryString()->links() !!}--}}
            </div>
        </div>
    </div>
@endsection

