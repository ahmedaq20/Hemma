@extends('layouts.front')

@section('title', 'الرئسية')
@section('content')

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="about-area pt-100 pb-70">
        <div class="container">
            <div class="row align-items-center">


                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <div class="d-flex justify-content-center">
                    <form style="margin-top: 50px;" method="post" action="{{ route('login') }}">
                        @csrf

                        <!-- Username input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <label class="form-label" for="username">اسم المستخدم</label>
                            <input type="text" id="username" class="form-control" name="username"/>
                        </div>

                        <!-- Password input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <label class="form-label" for="password">كلمة المرور</label>
                            <input type="password" id="password" class="form-control" name="password"/>
                        </div>

                        <!-- 2 column grid layout for inline styling -->
                        <div class="row mb-4">
                            <div class="col d-flex justify-content-center">
                                <!-- Checkbox -->
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember" checked />
                                    <label class="form-check-label" for="remember-me">تذكرني</label>
                                </div>
                            </div>

                            <div class="col">

                            </div>
                        </div>
                        <!-- Submit button -->
                        <button  type="submit" class="btn btn-primary mb-4" style="background-color: #ff151a; border: none;">تسجيل الدخول</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
