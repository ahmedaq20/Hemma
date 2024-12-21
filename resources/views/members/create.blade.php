@extends('layouts.dashboard.old')

@section('template_title')
    إضافة عضو لجنة
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header" style="background-color: #ff646d;">
                        <span class="card-title">  إضافة عضو لجنة</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('members.store') }}" role="form"
                              enctype="multipart/form-data">
                            @csrf

                            @include('members.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

