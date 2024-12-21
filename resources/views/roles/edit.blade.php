@extends('layouts.dashboard.old')

@section('template_title')
    تعديل منطقة
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header" style="background-color: #ff646d;">
                        <span class="card-title">إنشاء دور جديد</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('roles.update', $role->id) }}" role="form">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-2 ">
                                <label for="name" class="form-label">اسم الدور</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ $role->name }}"
                                       id="name" placeholder="اسم الدور">
                                {!! $errors->first('name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                            </div>

                            <div class="form-group">
                                <label for="permission" class="form-label">الصلاحيات</label>
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input class="form-check-input" type="checkbox" id="check-all-permissions">
                                        <span class="form-check-sign mr-1"></span>
                                        تحديد الكل
                                    </label>
                                </div>
                                <div style="display: flex;flex-wrap: wrap;flex-direction: row;justify-content: space-around;">
                                    @foreach($permission as $value)
                                        <div class="form-check">
                                            <label class="form-check-label" style="display: flex">
                                                <input class="form-check-input"
                                                       {{ in_array($value->id, $rolePermissions) ? 'checked' : ''}}
                                                       type="checkbox" name="permission[{{$value->id}}]"
                                                       value="{{ $value->id }}">
                                                <span class="form-check-sign mr-1"></span>
                                                {{ trans('permission.' . $value->name) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-12 mt20 mt-2">
                                <button type="submit" class="btn btn-primary">حفظ</button>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
