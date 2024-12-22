@extends('dashboard.edu.school.show')


@section('school_details')
    <!-- Overview Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About School -->
            <div class="card mb-6">
                <div class="card-body">
                    <small class="card-text text-uppercase text-muted small">نظرة عامة</small>
                    <ul class="list-unstyled my-3 py-1">
                        <li class="d-flex align-items-center mb-4">
                            <i class="ti ti-school ti-lg"></i><span class="fw-medium mx-2">الأسم:</span>
                            <span>{{ $school->name }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-4">
                            <i class="ti ti-check ti-lg"></i><span class="fw-medium mx-2">الحالة:</span>
                            <span>فعالة</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="ti ti-map-pin ti-lg"></i><span class="fw-medium mx-2">العنوان:</span>
                            <span>{{ $school->address }}</span>
                        </li>
                    </ul>
                    <small class="card-text text-uppercase text-muted small">التواصل</small>
                    <ul class="list-unstyled my-3 py-1">
                        <li class="d-flex align-items-center mb-4">
                            <i class="ti ti-user ti-lg"></i><span class="fw-medium mx-2">المدير الفني:</span>
                            <span>{{ $school->user->name}}</span>
                        </li>
                        <li class="d-flex align-items-center mb-4">
                            <i class="ti ti-phone-call ti-lg"></i><span class="fw-medium mx-2">رقم الهاتف:</span>
                            <span>{{ $school->user->phone }}</span>
                        </li>
                    </ul>
                    <small class="card-text text-uppercase text-muted small">المنتسبين</small>
                    <ul class="list-unstyled mb-0 mt-3 pt-1">
                        <li class="d-flex flex-wrap mb-4">
                            <span class="fw-medium me-2">إجمالي المعلمين</span><span>({{ $school->employees->count() }})</span>
                        </li>
                        <li class="d-flex flex-wrap mb-4">
                            <span class="fw-medium me-2">إجمالي الفصول</span><span>({{ $school->rooms->count() }})</span>
                        </li>
                        <li class="d-flex flex-wrap">
                            <span class="fw-medium me-2"> إجمالي الطلاب</span><span>({{ $school->students->count() }})</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ About School -->
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7">
            <!-- Rooms table -->
            <div class="card mb-4">
                <div class="card-datatable table-responsive">
                    <table class="datatables-projects table border-top">
                        <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th>Project</th>
                            <th>Leader</th>
                            <th>Team</th>
                            <th class="w-px-200">Progress</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <!--/ Rooms table -->
        </div>
    </div>
    <!--/ Overview Content -->
@endsection
