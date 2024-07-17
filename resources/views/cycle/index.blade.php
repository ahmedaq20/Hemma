@extends('layouts.dashboard')
@section('page-title')
        الدورات
    <button class="btn btn-success mr-4 float-right"
       data-toggle="modal" data-target="#creteCycleModal">
            إنشاء دورة
        <i class="la la-plus-circle"></i>
    </button>
@endsection

@section('content')


    <div class="container mt-5 mb-5">
        <table id="data-table" class="table table-striped mt-4">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم الدورة</th>
                <th scope="col">وصف الدورة</th>
                <th scope="col">الإجراء</th>
            </tr>
            </thead>
            <tbody>
            @foreach($cycles as $cycle)
                <tr>
                    <td>{{ $cycle->id }}</td>
                    <td>{{ $cycle->name }}</td>
                    <td>{{ $cycle->description }}</td>
                    <td>
                        <a href="#" class="btn btn-warning mr-4">
                            <i class="la la-edit"></i>
                        </a>
                        <a href="#" class="btn btn-danger">
                            <i class="la la-trash" ></i>
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>


    <div class="modal fade" id="creteCycleModal" tabindex="-1" role="dialog" aria-labelledby="creteCycleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="creteCycleModalLabel">إنشاء دورة جديدة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('cycles.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="cycle-name"> اسم الدورة<span class="text-danger">*</span></label>
                            <input type="text" name="name" required class="form-control form-control" id="cycle-name" placeholder="اسم الدورة">
                        </div>
                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea name="description" class="form-control" id="description" rows="5"></textarea>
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
