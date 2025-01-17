@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/cards-advance.css') }}" />
@endsection

@section('content')
    <!-- Content -->
    <div class="row g-6">
            <!-- Slider Analytics -->
            <div class="col-lg-6">
                <div
                    class="swiper-container swiper-container-horizontal swiper swiper-card-advance-bg"
                    id="swiper-with-pagination-cards">
                    <div class="swiper-wrapper">
                        @can('edu-follow')
                        <!-- edu -->
                        <div class="swiper-slide">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="text-white mb-0">قطاع الإغاثة</h5>
                                    <small> 28.5% معدل زيادة المستفيدين الشهري</small>
                                </div>
                                <div class="row">
                                    <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                                        <h6 class="text-white mt-0 mt-md-3 mb-4">التحليلات</h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="d-flex mb-4 align-items-center">
                                                        <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ $numberOfPersons ?: '0' }}</p>
                                                        <p class="mb-0">المستفيدين</p>
                                                    </li>
                                                    <li class="d-flex align-items-center">
                                                        <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ $numberOfPatients ?: '0' }}</p>
                                                        <p class="mb-0">المرضى</p>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-6">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="d-flex mb-4 align-items-center">
                                                        <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ $numberOfAreas ?: '0'  }}</p>
                                                        <p class="mb-0">المناطق</p>
                                                    </li>
                                                    <li class="d-flex align-items-center">
                                                        <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ $numberOfProjects ?: '0'  }}</p>
                                                        <p class="mb-0">المشاريع</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                                        <img
                                            src="../assets/img/illustrations/card-website-analytics-1.png"
                                            alt="Slider Analytics"
                                            height="150"
                                            class="card-website-analytics-img" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endcan

                        @can('people-list')
                        <!-- refile -->
                        <div class="swiper-slide">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="text-white mb-0">قطاع التعليم</h5>
                                    <small>78.5% معدل زيادة المستفيدين الشهري</small>
                                </div>
                                <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                                    <h6 class="text-white mt-0 mt-md-3 mb-4">التحليلات</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <ul class="list-unstyled mb-0">
                                                <li class="d-flex mb-4 align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{$numberOfSchools ?: '0' }}</p>
                                                    <p class="mb-0">المدارس</p>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{$numberOfStudents ?: '0' }}</p>
                                                    <p class="mb-0">الطلاب</p>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-6">
                                            <ul class="list-unstyled mb-0">
                                                <li class="d-flex mb-4 align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{$numberOfEmployees ?: '0' }}</p>
                                                    <p class="mb-0">الموظفين</p>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">2</p>
                                                    <p class="mb-0">رياض الأطفال</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                                    <img
                                        src="../assets/img/illustrations/card-website-analytics-2.png"
                                        alt="Slider Analytics"
                                        height="150"
                                        class="card-website-analytics-img" />
                                </div>
                            </div>
                        </div>
                        @endcan

                        @can('kitchens-follow')
                        <!-- kitchens -->
                        <div class="swiper-slide">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="text-white mb-0">المطابخ المجتمعية</h5>
                                    <small>0% معدل زيادة المستفيدين الشهري</small>
                                </div>
                                <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                                    <h6 class="text-white mt-0 mt-md-3 mb-4">التحليلات</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <ul class="list-unstyled mb-0">
                                                <li class="d-flex mb-4 align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">0</p>
                                                    <p class="mb-0">مطبخ مجتمعي</p>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">0</p>
                                                    <p class="mb-0">طباخ</p>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-6">
                                            <ul class="list-unstyled mb-0">
                                                <li class="d-flex mb-4 align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">0</p>
                                                    <p class="mb-0">موظف</p>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <p class="mb-0 fw-medium me-2 website-analytics-text-bg">0</p>
                                                    <p class="mb-0">وجبة / شهر</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                                    <img
                                        src="../assets/img/illustrations/card-website-analytics-3.png"
                                        alt="Slider Analytics"
                                        height="150"
                                        class="card-website-analytics-img" />
                                </div>
                            </div>
                        </div>
                        @endcan
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            <!--/ Slider Analytics -->

        @can('edu-follow')
            <!-- Average Daily Sales -->
            <div class="col-xl-3 col-sm-6">
                <div class="card h-100">
                    <div class="card-header pb-0">
                        <h5 class="mb-3 card-title">معدل توزيع الفاكهة الاسبوعي</h5>
                        <p class="mb-0 text-body">الطلاب المستفيدين هذا الشهر</p>
                        <h4 class="mb-0">450 طالب</h4>
                    </div>
                    <div class="card-body px-0">
                        <div id="averageDailySales"></div>
                    </div>
                </div>
            </div>
            <!--/ Average Daily Sales -->
        @endcan

            <!-- Sales Overview -->
            <div class="col-xl-3 col-sm-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <p class="mb-0 text-body">Sales Overview</p>
                            <p class="card-text fw-medium text-success">+18.2%</p>
                        </div>
                        <h4 class="card-title mb-1">$42.5k</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <div class="d-flex gap-2 align-items-center mb-2">
                            <span class="badge bg-label-info p-1 rounded"
                            ><i class="ti ti-shopping-cart ti-sm"></i
                                ></span>
                                    <p class="mb-0">Order</p>
                                </div>
                                <h5 class="mb-0 pt-1">62.2%</h5>
                                <small class="text-muted">6,440</small>
                            </div>
                            <div class="col-4">
                                <div class="divider divider-vertical">
                                    <div class="divider-text">
                                        <span class="badge-divider-bg bg-label-secondary">VS</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="d-flex gap-2 justify-content-end align-items-center mb-2">
                                    <p class="mb-0">Visits</p>
                                    <span class="badge bg-label-primary p-1 rounded"><i class="ti ti-link ti-sm"></i></span>
                                </div>
                                <h5 class="mb-0 pt-1">25.5%</h5>
                                <small class="text-muted">12,749</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-6">
                            <div class="progress w-100" style="height: 10px">
                                <div
                                    class="progress-bar bg-info"
                                    style="width: 70%"
                                    role="progressbar"
                                    aria-valuenow="70"
                                    aria-valuemin="0"
                                    aria-valuemax="100"></div>
                                <div
                                    class="progress-bar bg-primary"
                                    role="progressbar"
                                    style="width: 30%"
                                    aria-valuenow="30"
                                    aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Sales Overview -->

            <!-- Earning Reports -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header pb-0 d-flex justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-1">Earning Reports</h5>
                            <p class="card-subtitle">Weekly Earnings Overview</p>
                        </div>
                        <div class="dropdown">
                            <button
                                class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                type="button"
                                id="earningReportsId"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReportsId">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-md-8">
                            <div class="col-12 col-md-5 d-flex flex-column">
                                <div class="d-flex gap-2 align-items-center mb-3 flex-wrap">
                                    <h2 class="mb-0">$468</h2>
                                    <div class="badge rounded bg-label-success">+4.2%</div>
                                </div>
                                <small class="text-body">You informed of this week compared to last week</small>
                            </div>
                            <div class="col-12 col-md-7 ps-xl-8">
                                <div id="weeklyEarningReports"></div>
                            </div>
                        </div>
                        <div class="border rounded p-5 mt-5">
                            <div class="row gap-4 gap-sm-0">
                                <div class="col-12 col-sm-4">
                                    <div class="d-flex gap-2 align-items-center">
                                        <div class="badge rounded bg-label-primary p-1">
                                            <i class="ti ti-currency-dollar ti-sm"></i>
                                        </div>
                                        <h6 class="mb-0 fw-normal">Earnings</h6>
                                    </div>
                                    <h4 class="my-2">$545.69</h4>
                                    <div class="progress w-75" style="height: 4px">
                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            style="width: 65%"
                                            aria-valuenow="65"
                                            aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="d-flex gap-2 align-items-center">
                                        <div class="badge rounded bg-label-info p-1"><i class="ti ti-chart-pie-2 ti-sm"></i></div>
                                        <h6 class="mb-0 fw-normal">Profit</h6>
                                    </div>
                                    <h4 class="my-2">$256.34</h4>
                                    <div class="progress w-75" style="height: 4px">
                                        <div
                                            class="progress-bar bg-info"
                                            role="progressbar"
                                            style="width: 50%"
                                            aria-valuenow="50"
                                            aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="d-flex gap-2 align-items-center">
                                        <div class="badge rounded bg-label-danger p-1">
                                            <i class="ti ti-brand-paypal ti-sm"></i>
                                        </div>
                                        <h6 class="mb-0 fw-normal">Expense</h6>
                                    </div>
                                    <h4 class="my-2">$74.19</h4>
                                    <div class="progress w-75" style="height: 4px">
                                        <div
                                            class="progress-bar bg-danger"
                                            role="progressbar"
                                            style="width: 65%"
                                            aria-valuenow="65"
                                            aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Earning Reports -->

        @can('people-list')
            @if($numberOfPersons)
                <!-- DataNotCompleted Tracker -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between">
                            <div class="card-title mb-0">
                                <h5 class="mb-1">بيانات غير مكتملة</h5>
                                <p class="card-subtitle">المستفيدين الغير مكتملة بياناتهم</p>
                            </div>
                            <div class="dropdown">
                                <button
                                    class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                    type="button"
                                    id="supportTrackerMenu"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ti ti-dots-vertical ti-md text-muted"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="supportTrackerMenu">
                                    <a class="dropdown-item" href="javascript:void(0);">عرض التفاصيل</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body row">
                            <div class="col-12 col-sm-4 col-md-12 col-lg-4">
                                <div class="mt-lg-4 mt-lg-2 mb-lg-6 mb-2">
                                    <h2 class="mb-0">{{ $notComplete }}</h2>
                                    <p class="mb-0">العدد الإجمالي</p>
                                </div>
                                <ul class="p-0 m-0">
                                    <li class="d-flex gap-4 align-items-center mb-lg-3 pb-1">
                                        <div class="badge rounded bg-label-primary p-1_5">
                                            <i class="ti ti-ticket ti-md"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-nowrap">هوية الزوجة مفقودة </h6>
                                            <small class="text-muted">0</small>
                                        </div>
                                    </li>
                                    <li class="d-flex gap-4 align-items-center mb-lg-3 pb-1">
                                        <div class="badge rounded bg-label-info p-1_5">
                                            <i class="ti ti-circle-check ti-md"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-nowrap">رقم هاتف مفقود</h6>
                                            <small class="text-muted">0</small>
                                        </div>
                                    </li>
                                    <li class="d-flex gap-4 align-items-center pb-1">
                                        <div class="badge rounded bg-label-warning p-1_5">
                                            <i class="ti ti-clock ti-md"></i></div>
                                        <div>
                                            <h6 class="mb-0 text-nowrap">الحالة الإجتماعية</h6>
                                            <small class="text-muted">0</small>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 col-sm-8 col-md-12 col-lg-8">
                                <div id="supportTracker"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ DataNotCompleted Tracker -->
            @endif
        @endcan

            <!-- Sales By Country -->
            <div class="col-xxl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-1">Sales by Countries</h5>
                            <p class="card-subtitle">Monthly Sales Overview</p>
                        </div>
                        <div class="dropdown">
                            <button
                                class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                type="button"
                                id="salesByCountry"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="salesByCountry">
                                <a class="dropdown-item" href="javascript:void(0);">Download</a>
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="d-flex align-items-center mb-4">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-us rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$8,567k</h6>
                                        </div>
                                        <small class="text-body">United states</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-success fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-up"></i>
                                            25.8%
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-br rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$2,415k</h6>
                                        </div>
                                        <small class="text-body">Brazil</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-danger fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-down"></i>
                                            6.2%
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-in rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$865k</h6>
                                        </div>
                                        <small class="text-body">India</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-success fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-up"></i>
                                            12.4%
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-au rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$745k</h6>
                                        </div>
                                        <small class="text-body">Australia</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-danger fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-down"></i>
                                            11.9%
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-fr rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$45</h6>
                                        </div>
                                        <small class="text-body">France</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-success fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-up"></i>
                                            16.2%
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="avatar flex-shrink-0 me-4">
                                    <i class="fis fi fi-cn rounded-circle fs-2"></i>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">$12k</h6>
                                        </div>
                                        <small class="text-body">China</small>
                                    </div>
                                    <div class="user-progress">
                                        <p class="text-success fw-medium mb-0 d-flex align-items-center gap-1">
                                            <i class="ti ti-chevron-up"></i>
                                            14.8%
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--/ Sales By Country -->

            <!-- Total Earning -->
            <div class="col-xxl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 card-title">Total Earning</h5>
                            <div class="dropdown">
                                <button
                                    class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                    type="button"
                                    id="totalEarning"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ti ti-dots-vertical ti-md text-muted"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="totalEarning">
                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <h2 class="mb-0 me-2">87%</h2>
                            <i class="ti ti-chevron-up text-success me-1"></i>
                            <h6 class="text-success mb-0">25.8%</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="totalEarningChart"></div>
                        <div class="d-flex align-items-start my-4">
                            <div class="badge rounded bg-label-primary p-2 me-4 rounded">
                                <i class="ti ti-brand-paypal ti-md"></i>
                            </div>
                            <div class="d-flex justify-content-between w-100 gap-2 align-items-center">
                                <div class="me-2">
                                    <h6 class="mb-0">Total Revenue</h6>
                                    <small class="text-body">Client Payment</small>
                                </div>
                                <h6 class="mb-0 text-success">+$126</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="badge rounded bg-label-secondary p-2 me-4 rounded">
                                <i class="ti ti-currency-dollar ti-md"></i>
                            </div>
                            <div class="d-flex justify-content-between w-100 gap-2 align-items-center">
                                <div class="me-2">
                                    <h6 class="mb-0">Total Sales</h6>
                                    <small class="text-body">Refund</small>
                                </div>
                                <h6 class="mb-0 text-success">+$98</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Total Earning -->

            <!-- Monthly Campaign State -->
            <div class="col-xxl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-1">Monthly Campaign State</h5>
                            <p class="card-subtitle">8.52k Social Visiters</p>
                        </div>
                        <div class="dropdown">
                            <button
                                class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                type="button"
                                id="MonthlyCampaign"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="MonthlyCampaign">
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Download</a>
                                <a class="dropdown-item" href="javascript:void(0);">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="mb-6 d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-success rounded p-1_5"><i class="ti ti-mail ti-md"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Emails</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">12,346</p>
                                        <p class="ms-4 text-success mb-0">0.3%</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6 d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-info rounded p-1_5"><i class="ti ti-link ti-md"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Opened</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">8,734</p>
                                        <p class="ms-4 text-success mb-0">2.1%</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6 d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-warning rounded p-1_5"><i class="ti ti-mouse ti-md"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Clicked</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">967</p>
                                        <p class="ms-4 text-danger mb-0">1.4%</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6 d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-primary rounded p-1_5"><i class="ti ti-users ti-md"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Subscribe</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">345</p>
                                        <p class="ms-4 text-success mb-0">8.5%</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6 d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-secondary rounded p-1_5">
                                    <i class="ti ti-alert-triangle ti-md"></i>
                                </div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Complaints</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">10</p>
                                        <p class="ms-4 text-danger mb-0">1.5%</p>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <div class="badge bg-label-danger rounded p-1_5"><i class="ti ti-ban ti-md"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-4">Unsubscribe</h6>
                                    <div class="d-flex">
                                        <p class="mb-0">86</p>
                                        <p class="ms-4 text-success mb-0">0.8%</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--/ Monthly Campaign State -->

            <!-- Source Visit -->
            <div class="col-xxl-4 col-xl-6 col-lg-12">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-1">Source Visits</h5>
                            <p class="card-subtitle">38.4k Visitors</p>
                        </div>
                        <div class="dropdown">
                            <button
                                class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1"
                                type="button"
                                id="sourceVisits"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="ti ti-dots-vertical ti-md text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="sourceVisits">
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Download</a>
                                <a class="dropdown-item" href="javascript:void(0);">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-shadow ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">Direct Source</h6>
                                            <small class="text-body">Direct link click</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">1.2k</p>
                                            <div class="ms-4 badge bg-label-success">+4.2%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-globe ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">Social Network</h6>
                                            <small class="text-body">Social Channels</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">31.5k</p>
                                            <div class="ms-4 badge bg-label-success">+8.2%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-mail ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">Email Newsletter</h6>
                                            <small class="text-body">Mail Campaigns</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">893</p>
                                            <div class="ms-4 badge bg-label-success">+2.4%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-external-link ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">Referrals</h6>
                                            <small class="text-body">Impact Radius Visits</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">342</p>
                                            <div class="ms-4 badge bg-label-danger">-0.4%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-ad ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">ADVT</h6>
                                            <small class="text-body">Google ADVT</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">2.15k</p>
                                            <div class="ms-4 badge bg-label-success">+9.1%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-secondary text-body p-2 me-4 rounded">
                                        <i class="ti ti-star ti-md"></i>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0">Other</h6>
                                            <small class="text-body">Many Sources</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="mb-0">12.5k</p>
                                            <div class="ms-4 badge bg-label-success">+6.2%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--/ Source Visit -->

            <!-- Projects table -->
            <div class="col-xxl-8">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-projects table table-sm">
                            <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th>Project</th>
                                <th>Leader</th>
                                <th>Team</th>
                                <th class="w-px-200">Progress</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <!--/ Projects table -->
        </div>
    <!-- / Content -->
@endsection

@section('js')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>
    <script !src="">
        'use strict';

        (function () {
            let cardColor, headingColor, labelColor, shadeColor, grayColor;
            if (isDarkStyle) {
                cardColor = config.colors_dark.cardColor;
                labelColor = config.colors_dark.textMuted;
                headingColor = config.colors_dark.headingColor;
                shadeColor = 'dark';
                grayColor = '#5E6692'; // gray color is for stacked bar chart
            } else {
                cardColor = config.colors.cardColor;
                labelColor = config.colors.textMuted;
                headingColor = config.colors.headingColor;
                shadeColor = '';
                grayColor = '#817D8D';
            }

            // swiper loop and autoplay
            // --------------------------------------------------------------------
            const swiperWithPagination = document.querySelector('#swiper-with-pagination-cards');
            if (swiperWithPagination) {
                new Swiper(swiperWithPagination, {
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false
                    },
                    pagination: {
                        clickable: true,
                        el: '.swiper-pagination'
                    }
                });
            }

            // Average Daily Sales
            // --------------------------------------------------------------------
            const averageDailySalesEl = document.querySelector('#averageDailySales'),
                averageDailySalesConfig = {
                    chart: {
                        height: 105,
                        type: 'area',
                        toolbar: {
                            show: false
                        },
                        sparkline: {
                            enabled: true
                        }
                    },
                    markers: {
                        colors: 'transparent',
                        strokeColors: 'transparent'
                    },
                    grid: {
                        show: false
                    },
                    colors: [config.colors.success],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shade: shadeColor,
                            shadeIntensity: 0.8,
                            opacityFrom: 0.6,
                            opacityTo: 0.1
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        width: 2,
                        curve: 'smooth'
                    },
                    series: [
                        {
                            // here change carve shape [UP OR DOWN]
                            data: [20, 150, 210, 370]
                        }
                    ],
                    xaxis: {
                        show: true,
                        lines: {
                            show: false
                        },
                        labels: {
                            show: false
                        },
                        stroke: {
                            width: 0
                        },
                        axisBorder: {
                            show: false
                        }
                    },
                    yaxis: {
                        stroke: {
                            width: 0
                        },
                        show: false
                    },
                    tooltip: {
                        enabled: false
                    },
                    responsive: [
                        {
                            breakpoint: 1387,
                            options: {
                                chart: {
                                    height: 80
                                }
                            }
                        },
                        {
                            breakpoint: 1200,
                            options: {
                                chart: {
                                    height: 123
                                }
                            }
                        }
                    ]
                };
            if (typeof averageDailySalesEl !== undefined && averageDailySalesEl !== null) {
                const averageDailySales = new ApexCharts(averageDailySalesEl, averageDailySalesConfig);
                averageDailySales.render();
            }

            // Earning Reports Bar Chart
            // --------------------------------------------------------------------
            const weeklyEarningReportsEl = document.querySelector('#weeklyEarningReports'),
                weeklyEarningReportsConfig = {
                    chart: {
                        height: 161,
                        parentHeightOffset: 0,
                        type: 'bar',
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            barHeight: '60%',
                            columnWidth: '38%',
                            startingShape: 'rounded',
                            endingShape: 'rounded',
                            borderRadius: 4,
                            distributed: true
                        }
                    },
                    grid: {
                        show: false,
                        padding: {
                            top: -30,
                            bottom: 0,
                            left: -10,
                            right: -10
                        }
                    },
                    colors: [
                        config.colors_label.primary,
                        config.colors_label.primary,
                        config.colors_label.primary,
                        config.colors_label.primary,
                        config.colors.primary,
                        config.colors_label.primary,
                        config.colors_label.primary
                    ],
                    dataLabels: {
                        enabled: false
                    },
                    series: [
                        {
                            data: [40, 65, 50, 45, 90, 55, 70]
                        }
                    ],
                    legend: {
                        show: false
                    },
                    xaxis: {
                        categories: ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'],
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: labelColor,
                                fontSize: '13px',
                                fontFamily: 'Public Sans'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            show: false
                        }
                    },
                    tooltip: {
                        enabled: false
                    },
                    responsive: [
                        {
                            breakpoint: 1025,
                            options: {
                                chart: {
                                    height: 199
                                }
                            }
                        }
                    ]
                };
            if (typeof weeklyEarningReportsEl !== undefined && weeklyEarningReportsEl !== null) {
                const weeklyEarningReports = new ApexCharts(weeklyEarningReportsEl, weeklyEarningReportsConfig);
                weeklyEarningReports.render();
            }

            @if($numberOfPersons)

            // DataNotCompleted Tracker - Radial Bar Chart
            // --------------------------------------------------------------------
            const supportTrackerEl = document.querySelector('#supportTracker'),
                supportTrackerOptions = {
                    // series: [100],
                    series: [{{ ($notComplete * 100  / $numberOfPersons ) + 30 }}],
                    labels: ['البيانات غير المكتملة'],
                    chart: {
                        height: 365,
                        type: 'radialBar'
                    },
                    plotOptions: {
                        radialBar: {
                            offsetY: 10,
                            startAngle: -140,
                            endAngle: 130,
                            hollow: {
                                size: '65%'
                            },
                            track: {
                                background: cardColor,
                                strokeWidth: '100%'
                            },
                            dataLabels: {
                                name: {
                                    offsetY: -20,
                                    color: labelColor,
                                    fontSize: '13px',
                                    fontWeight: '400',
                                    fontFamily: 'Public Sans'
                                },
                                value: {
                                    offsetY: 10,
                                    color: headingColor,
                                    fontSize: '38px',
                                    fontWeight: '400',
                                    fontFamily: 'Public Sans'
                                }
                            }
                        }
                    },
                    colors: [config.colors.danger],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shade: 'dark',
                            shadeIntensity: 0.5,
                            gradientToColors: [config.colors.danger],
                            inverseColors: true,
                            opacityFrom: 1,
                            opacityTo: 0.6,
                            stops: [30, 70, 100]
                        }
                    },
                    stroke: {
                        dashArray: 10
                    },
                    grid: {
                        padding: {
                            top: -20,
                            bottom: 5
                        }
                    },
                    states: {
                        hover: {
                            filter: {
                                type: 'none'
                            }
                        },
                        active: {
                            filter: {
                                type: 'none'
                            }
                        }
                    },
                    responsive: [
                        {
                            breakpoint: 1025,
                            options: {
                                chart: {
                                    height: 330
                                }
                            }
                        },
                        {
                            breakpoint: 769,
                            options: {
                                chart: {
                                    height: 280
                                }
                            }
                        }
                    ]
                };
            if (typeof supportTrackerEl !== undefined && supportTrackerEl !== null) {
                const supportTracker = new ApexCharts(supportTrackerEl, supportTrackerOptions);
                supportTracker.render();
            }

            @endif


            // Total Earning Chart - Bar Chart
            // --------------------------------------------------------------------
            const totalEarningChartEl = document.querySelector('#totalEarningChart'),
                totalEarningChartOptions = {
                    series: [
                        {
                            name: 'Earning',
                            data: [15, 10, 20, 8, 12, 18, 12, 5]
                        },
                        {
                            name: 'Expense',
                            data: [-7, -10, -7, -12, -6, -9, -5, -8]
                        }
                    ],
                    chart: {
                        height: 175,
                        parentHeightOffset: 0,
                        stacked: true,
                        type: 'bar',
                        toolbar: { show: false }
                    },
                    tooltip: {
                        enabled: false
                    },
                    legend: {
                        show: false
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '20%',
                            borderRadius: 6,
                            startingShape: 'rounded',
                            endingShape: 'rounded'
                        }
                    },
                    fill: {
                        opacity: [1, 1]
                    },
                    colors: [config.colors.primary, config.colors.secondary],
                    dataLabels: {
                        enabled: false
                    },
                    grid: {
                        show: false,
                        padding: {
                            top: -40,
                            bottom: -20,
                            left: -10,
                            right: -2
                        }
                    },
                    xaxis: {
                        labels: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        axisBorder: {
                            show: false
                        }
                    },
                    yaxis: {
                        labels: {
                            show: false
                        }
                    },
                    responsive: [
                        {
                            breakpoint: 1468,
                            options: {
                                plotOptions: {
                                    bar: {
                                        columnWidth: '22%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 1197,
                            options: {
                                chart: {
                                    height: 212
                                },
                                plotOptions: {
                                    bar: {
                                        borderRadius: 8,
                                        columnWidth: '26%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 783,
                            options: {
                                chart: {
                                    height: 210
                                },
                                plotOptions: {
                                    bar: {
                                        borderRadius: 6,
                                        columnWidth: '28%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 589,
                            options: {
                                plotOptions: {
                                    bar: {
                                        columnWidth: '16%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 520,
                            options: {
                                plotOptions: {
                                    bar: {
                                        borderRadius: 6,
                                        columnWidth: '18%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 426,
                            options: {
                                plotOptions: {
                                    bar: {
                                        borderRadius: 5,
                                        columnWidth: '20%'
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 381,
                            options: {
                                plotOptions: {
                                    bar: {
                                        columnWidth: '24%'
                                    }
                                }
                            }
                        }
                    ],
                    states: {
                        hover: {
                            filter: {
                                type: 'none'
                            }
                        },
                        active: {
                            filter: {
                                type: 'none'
                            }
                        }
                    }
                };
            if (typeof totalEarningChartEl !== undefined && totalEarningChartEl !== null) {
                const totalEarningChart = new ApexCharts(totalEarningChartEl, totalEarningChartOptions);
                totalEarningChart.render();
            }

            //  For Datatable
            // --------------------------------------------------------------------
            var dt_projects_table = $('.datatables-projects');

            if (dt_projects_table.length) {
                var dt_project = dt_projects_table.DataTable({
                    ajax: assetsPath + 'json/user-profile.json',
                    columns: [
                        { data: '' },
                        { data: 'id' },
                        { data: 'project_name' },
                        { data: 'project_leader' },
                        { data: '' },
                        { data: 'status' },
                        { data: '' }
                    ],
                    columnDefs: [
                        {
                            // For Responsive
                            className: 'control',
                            searchable: false,
                            orderable: false,
                            responsivePriority: 2,
                            targets: 0,
                            render: function (data, type, full, meta) {
                                return '';
                            }
                        },
                        {
                            // For Checkboxes
                            targets: 1,
                            orderable: false,
                            searchable: false,
                            responsivePriority: 3,
                            checkboxes: true,
                            render: function () {
                                return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                            },
                            checkboxes: {
                                selectAllRender: '<input type="checkbox" class="form-check-input">'
                            }
                        },
                        {
                            // Avatar image/badge, Name and post
                            targets: 2,
                            responsivePriority: 4,
                            render: function (data, type, full, meta) {
                                var $user_img = full['project_img'],
                                    $name = full['project_name'],
                                    $date = full['date'];
                                if ($user_img) {
                                    // For Avatar image
                                    var $output =
                                        '<img src="' + assetsPath + 'img/icons/brands/' + $user_img + '" alt="Avatar" class="rounded-circle">';
                                } else {
                                    // For Avatar badge
                                    var stateNum = Math.floor(Math.random() * 6);
                                    var states = ['success', 'danger', 'warning', 'info', 'primary', 'secondary'];
                                    var $state = states[stateNum],
                                        $name = full['project_name'],
                                        $initials = $name.match(/\b\w/g) || [];
                                    $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
                                    $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
                                }
                                // Creates full output for row
                                var $row_output =
                                    '<div class="d-flex justify-content-left align-items-center">' +
                                    '<div class="avatar-wrapper">' +
                                    '<div class="avatar avatar-sm me-3">' +
                                    $output +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="d-flex flex-column">' +
                                    '<h6 class="text-truncate mb-0">' +
                                    $name +
                                    '</h6>' +
                                    '<small class="text-truncate">' +
                                    $date +
                                    '</small>' +
                                    '</div>' +
                                    '</div>';
                                return $row_output;
                            }
                        },
                        {
                            // Task
                            targets: 3,
                            render: function (data, type, full, meta) {
                                var $task = full['project_leader'];
                                return '<span class="text-heading">' + $task + '</span>';
                            }
                        },
                        {
                            // Teams
                            targets: 4,
                            orderable: false,
                            searchable: false,
                            render: function (data, type, full, meta) {
                                var $team = full['team'],
                                    $team_item = '',
                                    $team_count = 0;
                                for (var i = 0; i < $team.length; i++) {
                                    $team_item +=
                                        '<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" title="Kim Karlos" class="avatar avatar-sm pull-up">' +
                                        '<img class="rounded-circle" src="' +
                                        assetsPath +
                                        'img/avatars/' +
                                        $team[i] +
                                        '"  alt="Avatar">' +
                                        '</li>';
                                    $team_count++;
                                    if ($team_count > 2) break;
                                }
                                if ($team_count > 2) {
                                    var $remainingAvatars = $team.length - 3;
                                    if ($remainingAvatars > 0) {
                                        $team_item +=
                                            '<li class="avatar avatar-sm">' +
                                            '<span class="avatar-initial rounded-circle pull-up text-heading" data-bs-toggle="tooltip" data-bs-placement="top" title="' +
                                            $remainingAvatars +
                                            ' more">+' +
                                            $remainingAvatars +
                                            '</span >' +
                                            '</li>';
                                    }
                                }
                                var $team_output =
                                    '<div class="d-flex align-items-center">' +
                                    '<ul class="list-unstyled d-flex align-items-center avatar-group mb-0 z-2">' +
                                    $team_item +
                                    '</ul>' +
                                    '</div>';
                                return $team_output;
                            }
                        },
                        {
                            // Label
                            targets: -2,
                            render: function (data, type, full, meta) {
                                var $status_number = full['status'];
                                return (
                                    '<div class="d-flex align-items-center">' +
                                    '<div class="progress w-100 me-3" style="height: 6px;">' +
                                    '<div class="progress-bar" style="width: ' +
                                    $status_number +
                                    '" aria-valuenow="' +
                                    $status_number +
                                    '" aria-valuemin="0" aria-valuemax="100"></div>' +
                                    '</div>' +
                                    '<span class="text-heading">' +
                                    $status_number +
                                    '</span></div>'
                                );
                            }
                        },
                        {
                            // Actions
                            targets: -1,
                            searchable: false,
                            title: 'Action',
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return (
                                    '<div class="d-inline-block">' +
                                    '<a href="javascript:;" class="btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical ti-md"></i></a>' +
                                    '<div class="dropdown-menu dropdown-menu-end m-0">' +
                                    '<a href="javascript:;" class="dropdown-item">Details</a>' +
                                    '<a href="javascript:;" class="dropdown-item">Archive</a>' +
                                    '<div class="dropdown-divider"></div>' +
                                    '<a href="javascript:;" class="dropdown-item text-danger delete-record">Delete</a>' +
                                    '</div>' +
                                    '</div>'
                                );
                            }
                        }
                    ],
                    order: [[2, 'desc']],
                    dom: '<"card-header pb-0 pt-sm-0"<"head-label text-center"><"d-flex justify-content-center justify-content-md-end"f>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    displayLength: 5,
                    lengthMenu: [5, 10, 25, 50, 75, 100],
                    language: {
                        search: '',
                        searchPlaceholder: 'Search Project',
                        paginate: {
                            next: '<i class="ti ti-chevron-right ti-sm"></i>',
                            previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                        }
                    },
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function (row) {
                                    var data = row.data();
                                    return 'Details of "' + data['project_name'] + '" Project';
                                }
                            }),
                            type: 'column',
                            renderer: function (api, rowIdx, columns) {
                                var data = $.map(columns, function (col, i) {
                                    return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                                        ? '<tr data-dt-row="' +
                                        col.rowIndex +
                                        '" data-dt-column="' +
                                        col.columnIndex +
                                        '">' +
                                        '<td>' +
                                        col.title +
                                        ':' +
                                        '</td> ' +
                                        '<td>' +
                                        col.data +
                                        '</td>' +
                                        '</tr>'
                                        : '';
                                }).join('');

                                return data ? $('<table class="table"/><tbody />').append(data) : false;
                            }
                        }
                    }
                });
                $('div.head-label').html('<h5 class="card-title mb-0">Project List</h5>');
            }

            // Filter form control to default size
            // ? setTimeout used for multilingual table initialization
            setTimeout(() => {
                $('.dataTables_filter .form-control').removeClass('form-control-sm');
                $('.dataTables_length .form-select').removeClass('form-select-sm');
            }, 300);
        })();
    </script>


    <script !src="">
        Swal.fire({
            title: '<span class="fw-medium">يرجى مراجعة البيانات الخاصة بك</span>',
            icon: 'info',
            html:
                'يرجى مراجعة البيانات الخاصة بكم التي تمت إضافتها ما بعد تاريخ 7/1/2025 بسبب خلل طارئ حدث على السيرفر الخاص بنا مما أدى إلى فقد بعض البيانات' +
                '<br/> تقبلوا فائق الإحترام والتقدير',
            showCloseButton: true,
            showCancelButton: true,
            focusConfirm: false,
            confirmButtonText: '<i class="ti ti-thumb-up"></i> ',
            confirmButtonAriaLabel: 'Thumbs up, great!',
            cancelButtonText: '<i class="ti ti-thumb-down"></i>',
            cancelButtonAriaLabel: 'Thumbs down',
            customClass: {
                confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
                cancelButton: 'btn btn-label-secondary waves-effect waves-light'
            },
            buttonsStyling: false
        });
    </script>



@endsection
