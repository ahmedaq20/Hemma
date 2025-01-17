@extends('dashboard.edu.school.show')


@section('school_details')
    <div class="row g-6">

        <div class="col-xl-4 col-lg-6 col-md-6">

            <div class="card h-100">
                <div class="card-body text-sm-end text-center ps-sm-0">
                    <button
                        data-bs-target="#addRoomModal"
                        data-bs-toggle="modal"
                        class="btn btn-sm btn-primary mb-4 text-nowrap add-new-room">
                        فتح فصل جديد
                    </button>
                </div>
                <div class="d-flex align-items-end h-100 justify-content-start mt-sm-0 mt-4">
                    <img width="200" class="img-fluid mt-sm-4 mt-md-0"
                         src="{{ asset('assets/img/illustrations/pencil-rocket.png') }}" alt="" />
                </div>
            </div>
        </div>

        @foreach($school->rooms as $room)
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header pb-4">
                        <div class="d-flex align-items-start">
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <h5 class="mb-0">
                                        <a href="{{ route('students.room.show', $room->id) }}" class="stretched-link text-heading">{{ $room->name }}</a>
                                    </h5>
                                    <div class="client-info text-body">
                                        <span class="fw-medium"></span>
                                        @if($room->branch === 'scientific')
                                            <span> الفرع العلمي</span>
                                        @elseif($room->branch === 'literary')
                                            <span> الفرع الأدبي</span>
                                        @elseif($room->branch === 'technical')
                                            <span> الفرع التقني</span>
                                        @elseif($room->branch === 'legal')
                                            <span> الفرع الشرعي</span>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <div class="dropdown z-2">
                                    <button
                                        type="button"
                                        class="btn btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow p-0"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ti ti-dots-vertical ti-md text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @if($room->number_of_students < 30)
                                        <li><a class="dropdown-item" href="{{ route('students.multi.create', $room->id) }}">إضافة طلاب</a></li>
                                        @endif
                                            <li><a class="dropdown-item" href="{{ route('students.room.show', $room->id) }}">عرض الطلاب</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">ترحيل الطلاب</a></li>
                                        <li>
                                            <hr class="dropdown-divider" />
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="javascript:void(0);">حذف الفصل</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center flex-wrap">

                            <div class="bg-lighter px-3 py-2 rounded me-auto mb-4" style="width: 40%">
                                <p class="mb-1">
                                    <span class="fw-medium text-heading">
                                        @if($room->type === 'kindergarten')
                                            <span>رياض أطفال</span>
                                        @elseif($room->type === 'primary')
                                            <span> الإبتدائية</span>
                                        @elseif($room->type === 'middle')
                                            <span> الإعدادية</span>
                                        @elseif($room->type === 'secondary')
                                            <span> الثانوية</span>
                                        @endif
                                    </span></p>
                                <span class="text-body">المرحلة</span>
                            </div>

                            @if($room->status === 'open')
                                <div class="bg-label-success px-3 py-2 rounded me-auto mb-4"  style="width: 40%">
                                    <p class="mb-1">
                                        <span class="fw-medium text-heading">مفتوح</span></p>
                                    <span class="text-body">حالة الفصل </span>
                                </div>
                            @else
                                <div class="bg-label-danger px-3 py-2 rounded me-auto mb-4"  style="width: 40%">
                                    <p class="mb-1">
                                        <span class="fw-medium text-heading">ممتلىء</span></p>
                                    <span class="text-body">حالة الفصل </span>
                                </div>
                            @endif


                        </div>
                        <p class="mb-0">{{ $room->note ?: 'لا ملاحظات' }}</p>
                    </div>
                    <div class="card-body border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-body">إجمالي : 30/{{ $room->number_of_students }}</small>
                            <small class="text-body">{{ ($room->number_of_students * 100) / 30 }}% إكتمال</small>
                        </div>
                        <div class="progress mb-4 rounded" style="height: 8px">
                            <div
                                class="progress-bar rounded"
                                role="progressbar"
                                style="width: {{ ($room->number_of_students * 100) / 30 }}%"
                                aria-valuenow="{{ ($room->number_of_students * 100) / 30 }}"
                                aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>


    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="mb-2">فتح فصل دراسي جديد</h4>
                        <p>في مدرسة {{ $school->name }}</p>
                    </div>
                    <form id="addRoomForm" class="row g-6" method="post" action="{{ route('rooms.store') }}">

                        @csrf
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="name">الأسم</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="الحادي عشر"/>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="note">ملاحظات</label>
                            <input
                                type="text"
                                id="note"
                                name="note"
                                class="form-control"
                                placeholder="ملاحظات"/>
                        </div>

                        <div class="col-4">
                            <label class="form-label" for="number_of_students">عدد الطلاب الإجمالي</label>
                            <input
                                type="number"
                                id="number_of_students"
                                name="number_of_students"
                                class="form-control"
                                placeholder="30"
                                value="30" disabled/>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="branch">الفرع</label>
                            <select class="select2 form-control" id="branch" name="branch" >
                                <option label=" "></option>
                                <option value="scientific">العلمي</option>
                                <option value="literary">الأدبي</option>
                                <option value="technical">التقني</option>
                                <option value="legal">الشرعي</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="type">المرحلة</label>
                            <select id="type" name="type" class="select2 form-select">
                                <option label=" "></option>
                                <option value="kindergarten">رياض أطفال</option>
                                <option value="primary">الإبتدائية</option>
                                <option value="middle">الإعدادية</option>
                                <option value="secondary">الثانوية</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="school_id">المدرسة</label>
                            <input class="form-control" value="{{ $school->name }}" disabled>
                            <input
                                type="hidden"
                                id="school_id"
                                name="school_id"
                                class="form-control"
                                value="{{ $school->id }}"/>
                        </div>


                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-3">فتح فصل</button>
                            <button type="reset" class="btn btn-label-secondary"
                                data-bs-dismiss="modal" aria-label="Close">
                                إلغاء</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--/ Edit User Modal -->
@endsection

@section('js')
    <script !src="">
        'use strict';

        $(function () {
            const select2 = $('.select2'),
                selectPicker = $('.selectpicker');

            // Bootstrap select
            if (selectPicker.length) {
                selectPicker.selectpicker();
            }

            // select2
            if (select2.length) {
                select2.each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>');
                    $this.select2({
                        placeholder: 'إختر المرحلة',
                        dropdownParent: $this.parent()
                    });
                });
            }
        });
    </script>
@endsection

