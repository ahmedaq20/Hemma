@extends('dashboard.edu.school.show')


@section('school_details')
    <div class="row g-6">
        @foreach($school->employees as $emp)
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="dropdown btn-pinned">
                            <button
                                type="button"
                                class="btn btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow p-4"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
{{--                                <li><a class="dropdown-item" href="javascript:void(0);">Share connection</a></li>--}}
{{--                                <li><a class="dropdown-item" href="javascript:void(0);">Block connection</a></li>--}}
{{--                                <li>--}}
{{--                                    <hr class="dropdown-divider" />--}}
{{--                                </li>--}}
                                <li><a class="dropdown-item text-danger" href="javascript:void(0);">حذف</a></li>
                            </ul>
                        </div>
                        <div class="mx-auto my-6">
                            <img src="../../assets/img/avatars/3.png" alt="Avatar Image" class="rounded-circle w-px-100" />
                        </div>
                        <h5 class="mb-0 card-title">{{ $emp->name }}</h5>
                        <span>{{ $emp->job_title }}</span>
                        <div class="d-flex align-items-center justify-content-center my-6 gap-2">
                            <a href="javascript:;" class="me-2">
                                @if($emp->degree === 'diploma')
                                    <span class="badge bg-label-primary">الدبلوم</span>
                                @elseif($emp->degree === 'bachelor')
                                    <span class="badge bg-label-success">البكالوريس</span>
                                @elseif($emp->degree === 'master')
                                    <span class="badge bg-label-info">الماجستير</span>
                                @elseif($emp->degree === 'phd')
                                    <span class="badge bg-label-secondary">الدكتوراه</span>
                                @else
                                    <span class="badge bg-label-danger">الثانوية</span>
                                @endif
                            </a>
                            <a href="javascript:;"><span class="badge bg-label-warning">{{ $emp->specialization }}</span></a>
                        </div>

                        <div class="d-flex align-items-center justify-content-around mb-6">
                            <div>
                                <h5 class="mb-0">رقم الهوية</h5>
                                <span>{{ $emp->id_number }}</span>
                            </div>
                            <div>
                                <h5 class="mb-0">المدرسة القديمة</h5>
                                <span>{{ $emp->old_school }}</span>
                            </div>
                        </div>
{{--                        <div class="d-flex align-items-center justify-content-center">--}}
{{--                            <a href="javascript:;" class="btn btn-primary d-flex align-items-center me-4"--}}
{{--                            ><i class="ti-xs me-1 ti ti-user-check me-2"></i>Connected</a--}}
{{--                            >--}}
{{--                            <a href="javascript:;" class="btn btn-label-secondary btn-icon"--}}
{{--                            ><i class="ti ti-mail ti-md"></i--}}
{{--                                ></a>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
