@extends('layouts.dashboard')
@section('page-title')
    المستخدمين
    <button class="btn btn-success mr-4 float-right"
            data-toggle="modal" data-target="#creteProjectModal">
        إنشاء مستخدم جديد
        <i class="la la-plus-circle"></i>
    </button>
@endsection

@section('content')

    <div class="container mt-5 mb-5">
        <table id="data-table" class="table table-striped mt-4">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">الأسم</th>
                <th scope="col">اسم المستخدم</th>
                <th scope="col">الإيميل</th>
                <th scope="col">رقم الجوال</th>
                <th scope="col"> الصلاحية</th>
                <th scope="col"> المنطقة</th>
                <th scope="col">الإجراء</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email  }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        @if(!empty($user->getRoleNames()))
                            @foreach($user->getRoleNames() as $v)
                                <label class="badge bg-success">{{ $v }}</label>
                            @endforeach
                        @endif
                    </td>
                    <td>{{ $user->area->name ?? " " }}</td>
                    <td>
                        <a href="#" class="btn btn-warning mr-4">
                            <i class="la la-edit"></i>
                        </a>
                        <a href="#" class="btn btn-danger">
                            <i class="la la-trash"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>


    <div class="modal fade" id="creteProjectModal" tabindex="-1" role="dialog" aria-labelledby="creteProjectModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="creteProjectModalLabel">إنشاء مستخدم جديدة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('user.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name"> الاسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" required class="form-control form-control" id="name"
                                   placeholder="الأسم">
                        </div>

                        <div class="form-group">
                            <label for="username"> اسم المستخدم <span class="text-danger">*</span></label>
                            <input type="text" name="username" required class="form-control form-control" id="username"
                                   placeholder="اسم المستخدم">
                        </div>


                        <div class="form-group">
                            <label for="password"> كلمة المرور <span class="text-danger">*</span></label>
                            <input type="text" name="password" required class="form-control form-control" id="password"
                                   placeholder="كلمة المرور">
                        </div>

                        <div class="form-group">
                            <label for="phone"> رقم الجوال <span class="text-danger">*</span></label>
                            <input type="text" name="phone" required class="form-control form-control" id="phone"
                                   placeholder="رقم الجوال">
                        </div>

                        <div class="form-group">
                            <label for="area">المنطقة <span class="text-danger">*</span></label>
                            <select class="form-control" id="area" name="area_id">
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Role:</strong>
                                <select name="roles[]" class="form-control" multiple="multiple">
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@if ($errors->any())
    @section('script')
        <script>
            @foreach ($errors->all() as $error)
            $.notify({
                icon: 'la la-bell',
                title: 'Bootstrap notify',
                message: {{ $error }},
            }, {
                type: 'success',
                placement: {
                    from: "bottom",
                    align: "left"
                },
                time: 1000,
            });
            @endforeach
        </script>
    @endsection
@endif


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

