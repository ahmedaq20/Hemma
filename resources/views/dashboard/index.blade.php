@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/cards-advance.css') }}" />
@endsection

@section('content')
<div class="row g-6">

    {{-- ═══════════════════════════════════════════════════════════
         ROW 1 — KPI STAT CARDS
    ═══════════════════════════════════════════════════════════ --}}

    @can('people-list')
    {{-- Total Beneficiaries --}}
    <div class="col-xxl-3 col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="fw-medium d-block mb-1">مجموع المستفيدين</span>
                        <h3 class="card-title mb-2">{{ number_format($numberOfPersons) }}</h3>
                        <small class="text-muted">
                            <span class="text-success fw-medium">{{ $numberOfAcceptPersons }}</span>
                            معتمد من أصل {{ number_format($numberOfPersons) }}
                        </small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="ti ti-users ti-md"></i>
                        </span>
                    </div>
                </div>
                <div class="progress mt-3" style="height:6px">
                    <div class="progress-bar bg-primary" role="progressbar"
                         style="width:{{ $approvedPct }}%"
                         aria-valuenow="{{ $approvedPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted mt-1 d-block">{{ $approvedPct }}% نسبة الاعتماد</small>
            </div>
        </div>
    </div>

    {{-- Patients --}}
    <div class="col-xxl-3 col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="fw-medium d-block mb-1">الحالات المرضية</span>
                        <h3 class="card-title mb-2">{{ number_format($numberOfPatients) }}</h3>
                        <small class="text-muted">
                            @if($numberOfPersons > 0)
                                <span class="text-danger fw-medium">{{ round(($numberOfPatients / $numberOfPersons) * 100) }}%</span>
                                من إجمالي المستفيدين
                            @else
                                لا توجد بيانات
                            @endif
                        </small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-danger">
                            <i class="ti ti-heart-rate-monitor ti-md"></i>
                        </span>
                    </div>
                </div>
                <div class="progress mt-3" style="height:6px">
                    <div class="progress-bar bg-danger" role="progressbar"
                         style="width:{{ $numberOfPersons > 0 ? round(($numberOfPatients / $numberOfPersons) * 100) : 0 }}%">
                    </div>
                </div>
                <small class="text-muted mt-1 d-block">
                    {{ $notComplete }} سجل غير مكتمل
                </small>
            </div>
        </div>
    </div>
    @endcan

    {{-- Areas --}}
    <div class="col-xxl-3 col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="fw-medium d-block mb-1">المناطق الجغرافية</span>
                        <h3 class="card-title mb-2">{{ number_format($numberOfAreas) }}</h3>
                        <small class="text-muted">منطقة إغاثية نشطة</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="ti ti-map-pin ti-md"></i>
                        </span>
                    </div>
                </div>
                <a href="{{ route('areas.index') }}"
                   class="btn btn-sm btn-label-info mt-4 d-block">
                    عرض المناطق
                    <i class="ti ti-arrow-left ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Projects --}}
    <div class="col-xxl-3 col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="fw-medium d-block mb-1">المشاريع</span>
                        <h3 class="card-title mb-2">{{ number_format($numberOfProjects) }}</h3>
                        <small class="text-muted">مشروع منجز ومستمر</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="ti ti-clipboard-list ti-md"></i>
                        </span>
                    </div>
                </div>
                <a href="{{ route('projects.index') }}"
                   class="btn btn-sm btn-label-warning mt-4 d-block">
                    عرض المشاريع
                    <i class="ti ti-arrow-left ms-1"></i>
                </a>
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════════════════════════════════
         ROW 2 — SECTOR SWIPER + APPROVAL OVERVIEW
    ═══════════════════════════════════════════════════════════ --}}

    {{-- Sector Carousel --}}
    <div class="col-lg-8">
        <div class="swiper-container swiper-container-horizontal swiper swiper-card-advance-bg"
             id="swiper-with-pagination-cards">
            <div class="swiper-wrapper">

                @can('people-list')
                {{-- Relief Sector --}}
                <div class="swiper-slide">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <h5 class="text-white mb-0">قطاع الإغاثة</h5>
                            <small class="text-white-50">إجمالي المستفيدين والمناطق</small>
                        </div>
                        <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                            <h6 class="text-white mt-0 mt-md-3 mb-4">الإحصاءات الكلية</h6>
                            <div class="row">
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfPersons) }}</p>
                                            <p class="mb-0">مستفيد</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfPatients) }}</p>
                                            <p class="mb-0">حالة مرضية</p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfAreas) }}</p>
                                            <p class="mb-0">منطقة</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfProjects) }}</p>
                                            <p class="mb-0">مشروع</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                            <img src="{{ asset('assets/img/illustrations/card-website-analytics-1.png') }}"
                                 alt="قطاع الإغاثة" height="150" class="card-website-analytics-img" />
                        </div>
                    </div>
                </div>
                @endcan

                @can('edu-follow')
                {{-- Education Sector --}}
                <div class="swiper-slide">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <h5 class="text-white mb-0">قطاع التعليم</h5>
                            <small class="text-white-50">المدارس والطلاب والموظفين</small>
                        </div>
                        <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                            <h6 class="text-white mt-0 mt-md-3 mb-4">الإحصاءات التعليمية</h6>
                            <div class="row">
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfSchools) }}</p>
                                            <p class="mb-0">مدرسة</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfStudents) }}</p>
                                            <p class="mb-0">طالب</p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">{{ number_format($numberOfEmployees) }}</p>
                                            <p class="mb-0">موظف تعليمي</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">
                                                {{ $numberOfSchools > 0 ? round($numberOfStudents / $numberOfSchools) : 0 }}
                                            </p>
                                            <p class="mb-0">طالب/مدرسة</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                            <img src="{{ asset('assets/img/illustrations/card-website-analytics-2.png') }}"
                                 alt="قطاع التعليم" height="150" class="card-website-analytics-img" />
                        </div>
                    </div>
                </div>
                @endcan

                @can('kitchens-follow')
                {{-- Kitchens Sector --}}
                <div class="swiper-slide">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <h5 class="text-white mb-0">المطابخ المجتمعية</h5>
                            <small class="text-white-50">خدمة الوجبات للمستفيدين</small>
                        </div>
                        <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
                            <h6 class="text-white mt-0 mt-md-3 mb-4">إحصاءات المطابخ</h6>
                            <div class="row">
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">—</p>
                                            <p class="mb-0">مطبخ مجتمعي</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">—</p>
                                            <p class="mb-0">طباخ</p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-4 align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">—</p>
                                            <p class="mb-0">موظف</p>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <p class="mb-0 fw-medium me-2 website-analytics-text-bg">—</p>
                                            <p class="mb-0">وجبة / شهر</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                            <img src="{{ asset('assets/img/illustrations/card-website-analytics-3.png') }}"
                                 alt="المطابخ" height="150" class="card-website-analytics-img" />
                        </div>
                    </div>
                </div>
                @endcan

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- Beneficiaries Approval Overview --}}
    @can('people-list')
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h5 class="card-title mb-1">نسبة الاعتماد</h5>
                <p class="card-subtitle text-muted">المستفيدون المعتمدون مقابل غير المعتمدين</p>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-center">
                        <h4 class="mb-0 text-success">{{ number_format($numberOfAcceptPersons) }}</h4>
                        <small class="text-muted">معتمد</small>
                    </div>
                    <div class="badge bg-label-secondary px-3 py-2">{{ $approvedPct }}%</div>
                    <div class="text-center">
                        <h4 class="mb-0 text-warning">{{ number_format($numberOfPersons - $numberOfAcceptPersons) }}</h4>
                        <small class="text-muted">قيد المراجعة</small>
                    </div>
                </div>

                <div class="progress mb-3" style="height:10px;border-radius:6px">
                    <div class="progress-bar bg-success" role="progressbar"
                         style="width:{{ $approvedPct }}%"
                         data-bs-toggle="tooltip" title="معتمد {{ $approvedPct }}%"></div>
                    <div class="progress-bar bg-warning" role="progressbar"
                         style="width:{{ $waitingPct }}%"
                         data-bs-toggle="tooltip" title="قيد المراجعة {{ $waitingPct }}%"></div>
                </div>

                <ul class="list-unstyled mb-0 mt-4">
                    <li class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-label-success p-1 rounded"><i class="ti ti-circle-check ti-sm"></i></span>
                            <span class="text-body">معتمد</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold">{{ number_format($numberOfAcceptPersons) }}</span>
                            <span class="text-success">{{ $approvedPct }}%</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-label-warning p-1 rounded"><i class="ti ti-clock ti-sm"></i></span>
                            <span class="text-body">قيد المراجعة</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold">{{ number_format($numberOfPersons - $numberOfAcceptPersons) }}</span>
                            <span class="text-warning">{{ $waitingPct }}%</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-label-danger p-1 rounded"><i class="ti ti-alert-triangle ti-sm"></i></span>
                            <span class="text-body">بيانات ناقصة</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold">{{ number_format($notComplete) }}</span>
                            <span class="text-danger">
                                {{ $numberOfPersons > 0 ? round(($notComplete / $numberOfPersons) * 100) : 0 }}%
                            </span>
                        </div>
                    </li>
                </ul>

                <a href="{{ route('people.index') }}" class="btn btn-sm btn-primary w-100 mt-4">
                    <i class="ti ti-users me-1"></i> إدارة المستفيدين
                </a>
            </div>
        </div>
    </div>
    @endcan


    {{-- ═══════════════════════════════════════════════════════════
         ROW 3 — AREAS BAR CHART + INCOMPLETE DATA TRACKER
    ═══════════════════════════════════════════════════════════ --}}

    @if($isAdmin && $areaStats->isNotEmpty())
    {{-- Distribution by Area - Bar Chart --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="card-title mb-1">توزيع المستفيدين حسب المنطقة</h5>
                    <p class="card-subtitle text-muted">أعداد المستفيدين في كل منطقة جغرافية</p>
                </div>
            </div>
            <div class="card-body">
                <div id="areaDistributionChart"></div>
            </div>
        </div>
    </div>
    @endif

    @can('people-list')
    {{-- Incomplete Data Tracker --}}
    @if($numberOfPersons > 0)
    <div class="{{ $isAdmin && $areaStats->isNotEmpty() ? 'col-lg-4' : 'col-lg-6' }}">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="card-title mb-1">البيانات غير المكتملة</h5>
                    <p class="card-subtitle text-muted">سجلات تحتاج إلى مراجعة</p>
                </div>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-12 col-sm-5">
                        <div class="mb-4">
                            <h2 class="mb-0 text-danger">{{ number_format($notComplete) }}</h2>
                            <small class="text-muted">سجل غير مكتمل</small>
                        </div>
                        <ul class="list-unstyled p-0 m-0">
                            <li class="d-flex gap-3 align-items-center mb-3">
                                <div class="badge rounded bg-label-danger p-1_5">
                                    <i class="ti ti-id ti-md"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-medium text-nowrap">هوية الزوجة مفقودة</p>
                                    <small class="text-muted">{{ number_format($incompleteBreakdown['missing_wife_id']) }} سجل</small>
                                </div>
                            </li>
                            <li class="d-flex gap-3 align-items-center mb-3">
                                <div class="badge rounded bg-label-warning p-1_5">
                                    <i class="ti ti-phone ti-md"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-medium text-nowrap">رقم هاتف مفقود</p>
                                    <small class="text-muted">{{ number_format($incompleteBreakdown['missing_phone']) }} سجل</small>
                                </div>
                            </li>
                            <li class="d-flex gap-3 align-items-center">
                                <div class="badge rounded bg-label-info p-1_5">
                                    <i class="ti ti-heart-handshake ti-md"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-medium text-nowrap">الحالة الاجتماعية</p>
                                    <small class="text-muted">{{ number_format($incompleteBreakdown['missing_social_status']) }} سجل</small>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-sm-7">
                        <div id="incompleteDataChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endcan


    {{-- ═══════════════════════════════════════════════════════════
         ROW 4 — RECENT BENEFICIARIES TABLE
    ═══════════════════════════════════════════════════════════ --}}

    @can('people-list')
    @if($recentPersons->isNotEmpty())
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-1">آخر المستفيدين المضافين</h5>
                    <p class="card-subtitle text-muted">أحدث {{ $recentPersons->count() }} سجلات أُضيفت للنظام</p>
                </div>
                <a href="{{ route('people.index') }}" class="btn btn-sm btn-label-primary">
                    عرض الكل <i class="ti ti-arrow-left ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الاسم الرباعي</th>
                            <th>المنطقة</th>
                            <th>نوع الضرر</th>
                            <th>الحالة</th>
                            <th>تاريخ الإضافة</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPersons as $person)
                        <tr>
                            <td><small class="text-muted">{{ $loop->iteration }}</small></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-initial rounded-circle bg-label-secondary fw-semibold">
                                            {{ mb_substr($person->f_name, 0, 1) }}
                                        </span>
                                    </div>
                                    <span class="fw-medium">
                                        {{ $person->f_name }} {{ $person->s_name }} {{ $person->g_name }} {{ $person->l_name }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-label-info">{{ $person->area->name ?? '—' }}</span>
                            </td>
                            <td>
                                @if($person->damage_type === 'total')
                                    <span class="badge bg-label-danger">كلي</span>
                                @elseif($person->damage_type === 'partial')
                                    <span class="badge bg-label-warning">جزئي</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($person->status === 'approved')
                                    <span class="badge bg-label-success">
                                        <i class="ti ti-circle-check ti-xs me-1"></i>معتمد
                                    </span>
                                @else
                                    <span class="badge bg-label-warning">
                                        <i class="ti ti-clock ti-xs me-1"></i>قيد المراجعة
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $person->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('people.show', $person->id) }}"
                                   class="btn btn-icon btn-sm btn-text-secondary">
                                    <i class="ti ti-eye ti-md"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
    @endcan

</div>
{{-- / Content --}}
@endsection


@section('js')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>
<script>
'use strict';
(function () {
    // ─── Theme colours ───────────────────────────────────────────
    let cardColor, headingColor, labelColor, borderColor, shadeColor;
    if (isDarkStyle) {
        cardColor    = config.colors_dark.cardColor;
        labelColor   = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        borderColor  = config.colors_dark.borderColor;
        shadeColor   = 'dark';
    } else {
        cardColor    = config.colors.cardColor;
        labelColor   = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        borderColor  = config.colors.borderColor;
        shadeColor   = '';
    }

    // ─── Sector Swiper ───────────────────────────────────────────
    const swiperEl = document.querySelector('#swiper-with-pagination-cards');
    if (swiperEl) {
        new Swiper(swiperEl, {
            loop: true,
            autoplay: { delay: 6000, disableOnInteraction: false },
            pagination: { clickable: true, el: '.swiper-pagination' }
        });
    }

    // ─── Area Distribution Bar Chart ─────────────────────────────
    @if($isAdmin && $areaStats->isNotEmpty())
    const areaLabels = {!! json_encode($areaStats->pluck('name')) !!};
    const areaCounts = {!! json_encode($areaStats->pluck('count')) !!};

    const areaChartEl = document.querySelector('#areaDistributionChart');
    if (areaChartEl) {
        new ApexCharts(areaChartEl, {
            chart: {
                type: 'bar',
                height: 300,
                toolbar: { show: false },
                fontFamily: 'inherit',
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 4,
                    barHeight: '60%',
                    distributed: true,
                }
            },
            colors: [config.colors.primary],
            dataLabels: {
                enabled: true,
                formatter: val => val.toLocaleString('ar-EG'),
                style: { fontSize: '11px', fontWeight: 400 },
            },
            series: [{ name: 'عدد المستفيدين', data: areaCounts }],
            xaxis: {
                categories: areaLabels,
                labels: {
                    style: { colors: labelColor, fontSize: '12px' },
                    formatter: val => val.toLocaleString('ar-EG'),
                }
            },
            yaxis: {
                labels: { style: { colors: headingColor, fontSize: '12px' } }
            },
            grid: {
                borderColor: borderColor,
                padding: { top: -20, bottom: -10 }
            },
            legend: { show: false },
            tooltip: {
                y: { formatter: val => val.toLocaleString('ar-EG') + ' مستفيد' }
            }
        }).render();
    }
    @endif

    // ─── Incomplete Data Radial Chart ────────────────────────────
    @if($numberOfPersons > 0)
    const incompletePct = Math.min(
        Math.round(({{ $notComplete }} / {{ max($numberOfPersons, 1) }}) * 100),
        100
    );
    const incompleteEl = document.querySelector('#incompleteDataChart');
    if (incompleteEl) {
        new ApexCharts(incompleteEl, {
            chart: { height: 250, type: 'radialBar' },
            series: [incompletePct],
            labels: ['سجلات ناقصة'],
            plotOptions: {
                radialBar: {
                    offsetY: 0,
                    startAngle: -140,
                    endAngle: 130,
                    hollow: { size: '60%' },
                    track: { background: cardColor, strokeWidth: '100%' },
                    dataLabels: {
                        name: {
                            offsetY: -20,
                            color: labelColor,
                            fontSize: '13px',
                            fontWeight: '400',
                        },
                        value: {
                            offsetY: 8,
                            color: headingColor,
                            fontSize: '32px',
                            fontWeight: '600',
                            formatter: val => val + '%',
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
            stroke: { dashArray: 10 },
            grid: { padding: { top: -20, bottom: 5 } },
        }).render();
    }
    @endif

})();
</script>
@endsection
