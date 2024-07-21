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

                        <button class="btn btn-warning edit-btn"
                                data-id="{{ $cycle->id }}"
                                data-name="{{ $cycle->name }}"
                                data-description="{{ $cycle->description }}"
                                data-toggle="modal" data-target="#editCycleModal">
                            <i class="la la-edit"></i>
                        </button>

                        <form action="{{ route('cycles.destroy', $cycle) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="la la-trash" ></i></button>
                        </form>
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


    <!-- Edit Cycle Modal -->
    <div class="modal fade" id="editCycleModal" tabindex="-1" role="dialog" aria-labelledby="editCycleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCycleModalLabel">تعديل دورة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="" id="editCycleForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="edit-cycle-name"> اسم الدورة<span class="text-danger">*</span></label>
                            <input type="text" name="name" required class="form-control" id="edit-cycle-name" placeholder="اسم الدورة">
                        </div>
                        <div class="form-group">
                            <label for="edit-description">الوصف</label>
                            <textarea name="description" class="form-control" id="edit-description" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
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

@section('script')
    document.addEventListener('DOMContentLoaded', function () {
    const editBtns = document.querySelectorAll('.edit-btn');
    editBtns.forEach(btn => {
    btn.addEventListener('click', function () {
    const id = this.getAttribute('data-id');
    const name = this.getAttribute('data-name');
    const description = this.getAttribute('data-description');

    const form = document.getElementById('editCycleForm');
    form.setAttribute('action', `/cycles/${id}`);
    document.getElementById('edit-cycle-name').value = name;
    document.getElementById('edit-description').value = description;
    });
    });
    });
@endsection
