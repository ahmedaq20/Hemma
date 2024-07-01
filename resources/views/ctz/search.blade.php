@extends('layouts.dashboard')
@section('page-title')
    السجل المدني
@endsection

@section('content')

    <form method="get" action="{{ route('ctz.result') }}">
        @csrf
        <div class="form-group d-flex align-items-center">
            <input type="text" name="id_num" style="width: auto" required class="form-control mr-2" id="id_num" placeholder="رقم الهوية">
            <button type="submit" class="btn btn-primary">بحث</button>
        </div>

    </form>



    @if(isset($personR))

{{--        @dd(\Illuminate\Support\Facades\DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->get('name_reg')[0])--}}
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <p class="card-text col">رقم الهوية: {{ $personR->id }}</p>
                    <p class="card-text col">الأسم رباعي : {{ $personR->fname }} {{ $personR->sname }} {{ $personR->gname }} {{ $personR->lname }}</p>
                </div>
                <div class="row">
                    <p class="card-text col">تاريخ الميلاد: {{ $personR->dob }}</p>
                    @php
                        $reg = \Illuminate\Support\Facades\DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->get('name_reg')[0]->name_reg;
                    @endphp
                    <p class="card-text col">مكان الولادة: {{ $reg }}</p>
                </div>
                <div class="row">
                    <p class="card-text col">مكان السكن: {{ \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $personR->gov_id)->get('name_gov')[0]->name_gov }} - {{ $personR->live }}</p>
                    <p class="card-text col"> الجنس: @if($personR->gender == 1) ذكر@else انثى @endif</p>
                </div>

            </div>
        </div>
    @elseif($personR == null)
        @if(Route::currentRouteName() == 'ctz.result')
            <p>لا يوجد أي معلومات حول رقم الهوية المدخل</p>
        @endif

    @endif


@endsection

