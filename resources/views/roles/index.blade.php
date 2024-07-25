@extends('layouts.dashboard')

@section('template_title')
    المناطق
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header" >
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                إدارة الأدوار
                            </span>

                            <div class="float-right">
                                @can('role-edit')
                                    <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm float-right"
                                       data-placement="left">إضافة دور جديد
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="data-table">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>

                                    <th>اسم الدور</th>

                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($roles as $key => $role)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{{ $role->name }}</td>

                                        <td>

                                            <a class="btn btn-sm btn-primary view-role-btn" href="{{ route('roles.show', $role) }}"
                                               data-toggle="modal" data-target="#roleModal{{$role->id}}"
                                               data-role="{{ $role }}"
                                            >
                                                <i class="fa fa-fw fa-eye"></i>
                                            </a>

                                            <!-- Modal -->
                                            <div class="modal fade" id="roleModal{{$role->id}}" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel{{$role->id}}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="roleModalLabel{{$role->id}}">صلاحيات الدور
                                                                {{$role->name}} </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body" id="rolePermissions{{$role->id}}">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @can('role-edit')
                                            <a class="btn btn-sm btn-success"
                                               href="{{ route('roles.edit',$role->id) }}"><i class="fa fa-fw fa-edit"></i></a>
                                            @endcan
                                            @can('role-delete')
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;">
                                                        <i class="fa fa-fw fa-trash"></i></button>
                                                </form>
                                            @endcan

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('script')
        $(document).ready(function() {
            var translations = @json(__('permission'));
            function translatePermission(permissionName) {
                return translations[permissionName] || permissionName;
            }

            $('.view-role-btn').click(function(event) {
                event.preventDefault();

                var url = $(this).attr('href');
                var role = $(this).data('role');
                var modalId = $(this).data('target');

                    $.ajax({
                        url: 'http://127.0.0.1:8000/roles/' + role.id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            var modalBody = $('#rolePermissions' + role.id);
                            modalBody.empty();

                            $.each(response.rolePermissions, function(index, permission) {
                                modalBody.append('<span class="badge badge-count" style="font-size: medium; margin: 5px">' + translatePermission(permission.name) + '</span>');
                            });

                            $('#roleModal').modal('show');
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                        }
                    });
            });

            // Clear modal content on close
            $('#roleModal').on('hidden.bs.modal', function () {
                $(this).find('#rolePermissions').html('');
            });
        });
@endsection

