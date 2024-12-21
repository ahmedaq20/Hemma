@extends('layouts.dashboard')
@section('page-title')
    السجل المدني
@endsection

@section('content')

    <form method="get" action="{{ route('ctz.result') }}">
        @csrf
        <div class="form-group d-flex align-items-center">
            <input type="text" name="id_num" style="width: auto" required class="form-control mr-2" id="id_num"
                   placeholder="رقم الهوية">
            <button type="submit" class="btn btn-primary">بحث</button>
        </div>

    </form>



    @if(isset($personR))
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <p class="card-text col">الأسم رباعي
                        : {{ $personR->fname }} {{ $personR->sname }} {{ $personR->gname }} {{ $personR->lname }}</p>
                    <p class="card-text col">رقم الهوية: {{ $personR->id }}</p>
                </div>
                <div class="row">
                    <p class="card-text col">تاريخ الميلاد: {{ $personR->dob }}</p>
                    @php
                        //                        $reg = \Illuminate\Support\Facades\DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->get('name_reg')[0]->name_reg;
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

        @if(isset($relation))
            <h6>العلاقات الإجتماعية</h6>
            @foreach($relation as $r)
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <p class="card-text col"> العلاقة:
                                @switch($r->relation_mumber)
                                    @case(1)
                                        <span class="badge badge-default">أب</span>
                                        @break
                                    @case(2)
                                        <span class="badge badge-default">أم</span>
                                        @break
                                    @case(3)
                                        <span class="badge badge-default">ابن/ة</span>
                                        @break
                                    @case(4)
                                        <span class="badge badge-default">زوج/ة</span>
                                        @break
                                    @case(5)
                                        <span class="badge badge-default">طلاق</span>
                                        @break
                                    @case(6)
                                        <span class="badge badge-default">خال</span>
                                        @break
                                    @case(7)
                                        <span class="badge badge-default">عم</span>
                                        @break
                                    @case(10)
                                        <span class="badge badge-default">أخ/أخت</span>
                                        @break
                                    @case(11)
                                        <span class="badge badge-default">أب للقيط</span>
                                        @break
                                    @case(12)
                                        <span class="badge badge-default">أم للقيط</span>
                                        @break
                                    @case(13)
                                        <span class="badge badge-default">إبن لقيط</span>
                                        @break
                                    @case(20)
                                        <span class="badge badge-default">زواج</span>
                                        @break
                                    @case(30)
                                        <span class="badge badge-default">طلاق</span>
                                        @break
                                    @default
                                        <span class="badge badge-default">غير معروف</span>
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
        @endif

    @elseif($personR == null)
        @if(Route::currentRouteName() == 'ctz.result')
            <p>لا يوجد أي معلومات حول رقم الهوية المدخل</p>
        @endif

    @endif

@endsection

