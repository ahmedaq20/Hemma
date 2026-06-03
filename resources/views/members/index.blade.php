@extends('layouts.dashboard.old')

@section('template_title')
    أعضاء اللجان
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                أعضاء اللجان
                            </span>

                            <div class="float-right">
                                <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm float-right"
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
                                    <th>#</th>

                                    <th style="text-align: start"> الأسم</th>
                                    <th style="text-align: start"> السيرة الذاتية</th>
                                    <th style="text-align: start"> اللجنة</th>

                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($members as $member)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($member->photo)
                                                <img src="{{ Storage::url($member->photo) }}" width="40" class="rounded"
                                                     data-toggle="modal" data-target="#photoModal"
                                                     data-photo="{{ Storage::url($member->photo) }}">
                                            @else
                                                لا يوجد صورة
                                            @endif
                                        </td>

                                        <td>{{ $member->name }}</td>
                                        <td>{{ $member->cv }}</td>
                                        <td>{{ $member->user->name }}</td>

                                        <td>
                                            <form action="{{ route('members.destroy', $member) }}" method="POST">
                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('members.edit', $member) }}"><i
                                                            class="fa fa-fw fa-edit"></i></a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        data-confirm="هل أنت متأكد من رغبتك في حذف هذا العضو؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف">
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
                {{--                {!! $members->withQueryString()->links() !!}--}}
            </div>
        </div>
    </div>


    <!-- Photo Modal -->
    <div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <img id="modal-photo" width="500" src="" alt="Photo" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

    $('#photoModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var photoSrc = button.data('photo') // Extract info from data-* attributes
    var modal = $(this)
    modal.find('.modal-body #modal-photo').attr('src', photoSrc)
    })

@endsection

