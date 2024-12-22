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
        @foreach($school->rooms as $room) @endforeach
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header pb-4">
                    <div class="d-flex align-items-start">
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <h5 class="mb-0">
                                    <a href="javascript:;" class="stretched-link text-heading">الحادي عشر</a>
                                </h5>
                                <div class="client-info text-body">
                                    <span class="fw-medium"></span><span>الفرع الأدبي</span>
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
                                    <li><a class="dropdown-item" href="javascript:void(0);">إضافة طالب</a></li>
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
                        <div class="bg-lighter px-3 py-2 rounded me-auto mb-4">
                            <p class="mb-1"><span class="fw-medium text-heading">5 ذكور/ 1 إناث</span></p>
                            <span class="text-body">الجنس</span>
                        </div>
                        <div class="text-start mb-4">
{{--                            <p class="mb-1">--}}
{{--                                <span class="text-heading fw-medium">تاريخ فتح الفصل : </span> <span>14/2/2021</span>--}}
{{--                            </p>--}}
                            <p class="mb-1">
                                <span class="text-heading fw-medium">حالة الفصل : </span> <span class="badge bg-label-success ms-auto">مفتوح</span>
                            </p>
                        </div>
                    </div>
                    <p class="mb-0">ملاحظات ملاحظات ملاحظات ملاحظات ملاحظات ملاحظات ملاحظات </p>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-body">إجمالي : 30/20</small>
                        <small class="text-body">95% إكتمال</small>
                    </div>
                    <div class="progress mb-4 rounded" style="height: 8px">
                        <div
                            class="progress-bar rounded"
                            role="progressbar"
                            style="width: 95%"
                            aria-valuenow="95"
                            aria-valuemin="0"
                            aria-valuemax="100"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

