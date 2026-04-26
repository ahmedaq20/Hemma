@extends('layouts.dashboard')
@section('page-title')
    المشاريع
    <button class="btn btn-success mr-4 float-right"
            data-toggle="modal" data-target="#creteProjectModal">
        إنشاء مشروع
        <i class="la la-plus-circle"></i>
    </button>
@endsection

@section('content')

    <div class="container mt-5 mb-5">
        <table id="data-table" class="table table-striped mt-4">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم المشروع</th>
                <th scope="col">وصف المشروع</th>
                <th scope="col">الدورة</th>
                <th scope="col">عدد المستفيدين</th>
                <th scope="col">الإجراء</th>
            </tr>
            </thead>
            <tbody>
            @foreach($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>{{ $project->name }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->cycle->name  }}</td>
                    <td>
                        <a href="" class="btn btn-outline-dark" data-toggle="modal"
                           data-target="#beneficiariesModal{{$project->id}}">
                            {{ $project->beneficiaries_number }}
                        </a>
                    </td>
                    <!-- Modal show beneficiaries_number for each area -->
                    <div class="modal fade" id="beneficiariesModal{{$project->id}}" tabindex="-1" role="dialog"
                         aria-labelledby="beneficiariesModalLabel{{$project->id}}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="beneficiariesModalLabel{{$project->id}}">عدد المستفيدين
                                        لكل منطقة من مشروع {{ $project->name }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    @if($project->beneficiaries_number_for_area)
                                        <ul>
                                            @foreach($project->beneficiaries_number_for_area as $areaId => $beneficiariesNumber)
                                                <li> {{ \App\Models\Area::where('id', $areaId)->first()->name }} - عدد
                                                    المستفيدين: <span
                                                            class="badge badge-count">{{ $beneficiariesNumber }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>لا يوجد تفاصيل</p>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <td>
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-primary mr-4">
                            <i class="la la-eye"></i>
                        </a>

                        <button class="btn btn-warning"
                                data-toggle="modal"
                                data-target="#editProjectModal{{ $project->id }}">
                            <i class="la la-edit"></i></button>


                        <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="la la-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Project Modal -->
                <div class="modal fade" id="editProjectModal{{ $project->id }}" tabindex="-1" role="dialog"
                     aria-labelledby="editProjectModalLabel{{ $project->id }}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editProjectModalLabel{{ $project->id }}">Edit Project</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="post" action="{{ route('projects.update', $project) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="name">Project Name<span class="text-danger">*</span></label>
                                        <input type="text" name="name" required class="form-control"
                                               value="{{ $project->name }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" class="form-control"
                                                  rows="5">{{ $project->description }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                        <select class="form-control" name="cycle_id">
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}"
                                                        @if($cycle->id == $project->cycle_id) selected @endif>{{ $cycle->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="beneficiaries_number">Beneficiaries Number<span class="text-danger">*</span></label>
                                        <input type="number" name="beneficiaries_number" required class="form-control"
                                               value="{{ $project->beneficiaries_number }}">
                                    </div>

                                    @foreach($areas as $area)
                                        <div class="form-group">
                                            <label for="beneficiaries-number-{{ $area->id }}">عدد المستفيدين في
                                                منطقة {{ $area->name }}<span class="text-danger">*</span></label>
                                            <small id="help" class="form-text text-muted">
                                                يجب أن يكون مجموع كل المناطق أقل من مجموع المستفيدين الكلي
                                            </small>
                                            <input type="number" name="beneficiaries_number_for_area[{{ $area->id }}]"
                                                   required class="form-control"
                                                   id="beneficiaries-number-{{ $area->id }}"
                                                   placeholder="عدد المستفيدين في منطقة {{ $area->name }}"
                                                   value="{{ $project->beneficiaries_number_for_area[$area->id] ?? '' }}"
                                                   aria-describedby="help">

                                        </div>
                                    @endforeach

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @endforeach
            </tbody>
        </table>
    </div>

    <!-- Create new Project Modal -->
    <div class="modal fade" id="creteProjectModal" tabindex="-1" role="dialog" aria-labelledby="creteProjectModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="creteProjectModalLabel">إنشاء مشروع جديدة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('projects.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="cycle-name"> اسم المشروع<span class="text-danger">*</span></label>
                            <input type="text" name="name" required class="form-control form-control" id="cycle-name"
                                   placeholder="اسم المشروع">
                        </div>

                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea name="description" class="form-control" id="description" rows="5"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="cycle-id">الدورة <span class="text-danger">*</span></label>
                            <select class="form-control" id="cycle-id" name="cycle_id">
                                @foreach($cycles as $cycle)
                                    <option value="{{ $cycle->id }}">{{ $cycle->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="beneficiaries-number">عدد المستفيدين الكلي<span
                                        class="text-danger">*</span></label>
                            <input type="number" name="beneficiaries_number" required class="form-control form-control"
                                   id="beneficiaries-number" placeholder="عدد المستفيدين">
                        </div>

                        @foreach($areas as $area)
                            <div class="form-group">
                                <label for="beneficiaries-number-{{ $area->id }}">عدد المستفيدين في
                                    منطقة {{ $area->name }}<span class="text-danger">*</span></label>
                                <small id="help" class="form-text text-muted">
                                    يجب أن يكون مجموع كل المناطق أقل من مجموع المستفيدين الكلي
                                </small>
                                <input type="number" aria-describedby="help"
                                       name="beneficiaries_number_for_area[{{ $area->id }}]" required
                                       class="form-control form-control" id="beneficiaries-number-{{ $area->id }}"
                                       placeholder="عدد المستفيدين في منطقة {{ $area->name }}">
                            </div>
                        @endforeach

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

