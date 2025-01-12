@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-misc.css')}}" />
    @endsection
@section('content')
    <div class="row g-6">
        <div class="col-md-6">
            <form method="get" action="{{ route('ctz.result') }}">
                <div class="row d-flex align-items-center">
                    <div class="col-8">
                        <label for="id_num" class="form-label">رقم الهوية</label>
                        <input
                            type="text"
                            class="form-control"
                            id="id_num"
                            name="id_num"
                            placeholder="000000000"
                            aria-describedby="id_numHelp" />
                        <div id="id_numHelp" class="form-text">
                            رقم الهوية المكون من 9 أرقام
                        </div>
                    </div>
                    @csrf
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary ms-1">
                            <i class="ti ti-search ti-md"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        @if(isset($personR))
            <div class="col-md-12">
                <div class="divider divider-dashed">
                    <div class="divider-text">البيانات الشخصية</div>
                </div>
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="row">
                            <p class="card-text col">الأسم رباعي
                                : {{ $personR->fname }} {{ $personR->sname }} {{ $personR->gname }} {{ $personR->lname }}</p>
                            <p class="card-text col">رقم الهوية: {{ $personR->id }}</p>
                        </div>
                        <div class="row">
                            <p class="card-text col">تاريخ الميلاد: {{ $personR->dob }}</p>
                            @php
                                $result = \Illuminate\Support\Facades\DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->get('name_reg');
                                $reg = $result->isNotEmpty() ? $result[0]->name_reg : '--';
                            @endphp
                            <p class="card-text col">مكان الولادة: {{ $reg }}</p>
                        </div>
                        <div class="row">
                            <p class="card-text col">مكان
                                السكن: {{ \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $personR->gov_id)->get('name_gov')[0]->name_gov }}
                                - {{ $personR->live }}</p>
                            <p class="card-text col"> الجنس:
                                @if($personR->gender == 1)
                                    <span class="badge" style="background-color: #00A2FE !important;color: white">
                                        ذكر<i class="la la-mars" style="font-weight: bold"></i>
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #EA48A5 !important; color: white">
                                        انثى<i class="la la-venus" style="font-weight: bold"></i>
                                    </span>
                                @endif
                            </p>
                        </div>

                    </div>
                </div>
            </div>

                @if(isset($relation))
                    <div class="col-md-12">
                        <div class="divider divider-dashed">
                            <div class="divider-text">العلاقات الإجتماعية</div>
                        </div>
                        @foreach($relation as $r)
                            <div class="card shadow-none bg-primary-subtle mb-5">
                                    <div class="card-body">
                                        <div class="row">
                                            <p class="card-text col"> العلاقة:
                                                @switch($r->relation_mumber)
                                                    @case(1)
                                                        <span class="badge badge-default text-secondary">أب</span>
                                                        @break
                                                    @case(2)
                                                        <span class="badge badge-default text-secondary">أم</span>
                                                        @break
                                                    @case(3)
                                                        <span class="badge badge-default text-secondary">ابن/ة</span>
                                                        @break
                                                    @case(4)
                                                        <span class="badge badge-default text-secondary">زوج/ة</span>
                                                        @break
                                                    @case(5)
                                                        <span class="badge badge-default text-secondary">طلاق</span>
                                                        @break
                                                    @case(6)
                                                        <span class="badge badge-default text-secondary">خال</span>
                                                        @break
                                                    @case(7)
                                                        <span class="badge badge-default text-secondary">عم</span>
                                                        @break
                                                    @case(10)
                                                        <span class="badge badge-default text-secondary">أخ/أخت</span>
                                                        @break
                                                    @case(11)
                                                        <span class="badge badge-default text-secondary">أب للقيط</span>
                                                        @break
                                                    @case(12)
                                                        <span class="badge badge-default text-secondary">أم للقيط</span>
                                                        @break
                                                    @case(13)
                                                        <span class="badge badge-default text-secondary">إبن لقيط</span>
                                                        @break
                                                    @case(20)
                                                        <span class="badge badge-default text-secondary">زواج</span>
                                                        @break
                                                    @case(30)
                                                        <span class="badge badge-default text-secondary">طلاق</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-default text-secondary">غير معروف</span>
                                                @endswitch
                                            </p>
                                            <p class="card-text col">الأسم رباعي
                                                : {{ $r->fname }} {{ $r->sname }} {{ $r->gname }} {{ $r->lname }}</p>
                                            <p class="card-text col">رقم الهوية: {{ $r->id }}</p>

                                        </div>
                                        <div class="row">
                                            <p class="card-text col">تاريخ الميلاد: {{ $r->dob }}</p>
                                            <p class="card-text col"> الجنس:
                                                @if($r->gender == 1)
                                                    <span class="badge" style="background-color: #00A2FE !important;color: white">
                                                        ذكر <i class="la la-mars" style="font-weight: bold"></i>
                                                    </span>
                                                @else
                                                    <span class="badge" style="background-color: #EA48A5 !important; color: white">
                                                        انثى<i class="la la-venus" style="font-weight: bold"></i>
                                                    </span>
                                                @endif
                                            </p>
                                            <p class="card-text col">مكان
                                                السكن: {{ \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $r->gov_id)->get('name_gov')[0]->name_gov }}
                                                - {{ $r->live }}</p>

                                        </div>
                                    </div>
                                </div>
                        @endforeach
                    </div>
                @endif
        @elseif($personR == null)
            @if(Route::currentRouteName() == 'ctz.result')
                    <div class="text-center">
                        <h4 class="mb-2 mx-2">لا يوجد أي معلومات حول رقم الهوية المدخل ⚠️</h4>
                        <div class="mt-4">
                            <img
                                src="{{ asset('assets/img/illustrations/page-misc-error.png') }}"
                                alt="page-misc-error"
                                width="130"
                                class="img-fluid" />
                        </div>
                    </div>
            @endif
        @endif
    </div>
@endsection

