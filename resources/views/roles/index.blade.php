@extends('layouts.dashboard')

@section('template_title')
    المناطق
@endsection

@section('content')
{{--    <div class="container-fluid">--}}
{{--        <div class="row">--}}
{{--            <div class="col-sm-12">--}}
{{--                <div class="card">--}}
{{--                    <div class="card-header" >--}}
{{--                        <div style="display: flex; justify-content: space-between; align-items: center;">--}}

{{--                            <span id="card_title">--}}
{{--                                المناطق--}}
{{--                            </span>--}}

{{--                            <div class="float-right">--}}
{{--                                <a href="{{ route('areas.create') }}" class="btn btn-primary btn-sm float-right"--}}
{{--                                   data-placement="left">إضافة جديد--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="card-body bg-white">--}}
{{--                        <div class="table-responsive">--}}
{{--                            <table class="table table-striped table-hover">--}}
{{--                                <thead class="thead">--}}
{{--                                <tr>--}}
{{--                                    <th>#</th>--}}

{{--                                    <th>اسم المنطقة</th>--}}

{{--                                    <th></th>--}}
{{--                                </tr>--}}
{{--                                </thead>--}}
{{--                                <tbody>--}}
{{--                                @foreach ($areas as $area)--}}
{{--                                    <tr>--}}
{{--                                        <td>{{ ++$i }}</td>--}}

{{--                                        <td>{{ $area->name }}</td>--}}

{{--                                        <td>--}}
{{--                                            <form action="{{ route('areas.destroy', $area->id) }}" method="POST">--}}
{{--                                                <a class="btn btn-sm btn-success"--}}
{{--                                                   href="{{ route('areas.edit', $area->id) }}"><i--}}
{{--                                                        class="fa fa-fw fa-edit"></i></a>--}}
{{--                                                @csrf--}}
{{--                                                @method('DELETE')--}}
{{--                                                <button type="submit" class="btn btn-danger btn-sm"--}}
{{--                                                        onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;">--}}
{{--                                                    <i class="fa fa-fw fa-trash"></i></button>--}}
{{--                                            </form>--}}
{{--                                        </td>--}}
{{--                                    </tr>--}}
{{--                                @endforeach--}}
{{--                                </tbody>--}}
{{--                            </table>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                {!! $areas->withQueryString()->links() !!}--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Role Management</h2>
        </div>
        <div class="pull-right">
{{--            @can('roles-create')--}}
                <a class="btn btn-success btn-sm mb-2" href="{{ route('roles.create') }}"><i class="fa fa-plus"></i> Create New Role</a>
{{--            @endcan--}}
        </div>
    </div>
</div>

@session('success')
<div class="alert alert-success" role="alert">
    {{ $value }}
</div>
@endsession

<table  class="table table-bordered">
    <tr>
        <th width="100px">No</th>
        <th>Name</th>
        <th width="280px">Action</th>
    </tr>
    @foreach ($roles as $key => $role)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $role->name }}</td>
            <td>
                <a class="btn btn-info btn-sm" href="{{ route('roles.show',$role->id) }}"><i class="fa-solid fa-list"></i> Show</a>
                @can('roles-edit')
                    <a class="btn btn-primary btn-sm" href="{{ route('roles.edit',$role->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                @endcan

                @can('roles-delete')
                    <form method="POST" action="{{ route('roles.destroy', $role->id) }}" style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                    </form>
                @endcan
            </td>
        </tr>
    @endforeach
</table>

{!! $roles->links('pagination::bootstrap-5') !!}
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

