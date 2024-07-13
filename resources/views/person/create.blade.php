@extends('layouts.dashboard')

@section('template_title')
    اضافة شخص
@endsection

{{--@section('style')--}}
{{--    .container {--}}
{{--    background-color: #ffffff;--}}
{{--    margin: 40px auto;--}}
{{--    }--}}

{{--    .step {--}}
{{--    display: none;--}}
{{--    }--}}

{{--    .active {--}}
{{--    display: block;--}}
{{--    }--}}

{{--    input {--}}
{{--    padding: 15px 20px;--}}
{{--    width: 100%;--}}
{{--    font-size: 1em;--}}
{{--    border: 1px solid #e3e3e3;--}}
{{--    border-radius: 5px;--}}
{{--    }--}}

{{--    input:focus {--}}
{{--    border: 1px solid #ff646d;--}}
{{--    outline: 0;--}}
{{--    }--}}

{{--    .invalid {--}}
{{--    border: 1px solid #ffaba5;--}}
{{--    }--}}

{{--    #nextBtn,--}}
{{--    #prevBtn {--}}
{{--    background-color: #ff646d;--}}
{{--    color: #ffffff;--}}
{{--    border: none;--}}
{{--    padding: 13px 30px;--}}
{{--    font-size: 1em;--}}
{{--    cursor: pointer;--}}
{{--    border-radius: 5px;--}}
{{--    flex: 1;--}}
{{--    margin-top: 5px;--}}
{{--    transition: background-color 0.3s ease;--}}
{{--    }--}}

{{--    #prevBtn {--}}
{{--    background-color: #ffffff;--}}
{{--    color: #ff646d;--}}
{{--    border: 1px solid #ff646d;--}}
{{--    margin-left: 20px;--}}
{{--    }--}}

{{--    #prevBtn:hover,--}}
{{--    #nextBtn:hover {--}}
{{--    background-color: #ff646d;--}}
{{--    color: #ffffff;--}}
{{--    }--}}

{{--    .progress {--}}
{{--    margin-bottom: 20px;--}}
{{--    }--}}
{{--@endsection--}}

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header" style="background-color: #ff646d;">
                        <span class="card-title"> اضافة شخص </span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('people.store') }}" role="form"
                              enctype="multipart/form-data" id="regForm">
                            @csrf

                            @include('person.form')

                            {{--                            <div class="container">--}}
                            {{--                                <div class="progress">--}}
                            {{--                                    <div class="progress-bar progress-bar-striped bg-success"--}}
                            {{--                                         roles="progressbar"--}}
                            {{--                                         style="width: 0%"--}}
                            {{--                                         aria-valuenow="0" aria-valuemin="0"--}}
                            {{--                                         aria-valuemax="100"></div>--}}
                            {{--                                </div>--}}

                            {{--                                <div class="step active">--}}

                            {{--                                    <div class="form-group mb-2 mb20">--}}
                            {{--                                        <label for="id_number" class="form-label">رقم الهوية</label>--}}
                            {{--                                        <input type="text" name="id_number"--}}
                            {{--                                               class="form-control @error('id_number') is-invalid @enderror"--}}
                            {{--                                               value="{{ old('id_number', $person?->id_number) }}"--}}
                            {{--                                               oninput="this.className = ''"--}}
                            {{--                                               id="id_number" placeholder="رقم الهوية">--}}
                            {{--                                        <div class="invalid-feedback" id="error_message" roles="alert"></div>--}}
                            {{--                                    </div>--}}

                            {{--                                </div>--}}

                            {{--                                <div class="step">--}}
                            {{--                                    <div id="resultContainer" style="color: red"></div>--}}
                            {{--                                    <div class="form-group mb-2 mb20">--}}
                            {{--                                        <label for="wife_id_number" class="form-label">رقم هوية الزوجة</label>--}}
                            {{--                                        <input type="text" name="wife_id_number" class="form-control @error('wife_id_number') is-invalid @enderror" value="{{ old('wife_id_number', $person?->wife_id_number) }}" id="wife_id_number" placeholder="رقم هوية الزوجة">--}}
                            {{--                                        {!! $errors->first('wife_id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                                <div class="step">--}}
                            {{--                                    <div id="resultContainer1" style="color: red"></div>--}}
                            {{--                                    <div class="form-group mb-2 mb20">--}}
                            {{--                                        <label for="family_number" class="form-label">عدد أفراد الأسرة</label>--}}
                            {{--                                        <input type="text" name="family_number" class="form-control @error('family_number') is-invalid @enderror" value="{{ old('family_number', $person?->family_number) }}" id="family_number" placeholder="عدد أفراد الأسرة">--}}
                            {{--                                        {!! $errors->first('family_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
                            {{--                                    </div>--}}
                            {{--                                    <div class="form-group mb-2 mb20">--}}
                            {{--                                        <label for="phone" class="form-label">رقم الجوال</label>--}}
                            {{--                                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $person?->phone) }}" id="phone" placeholder="رقم الجوال">--}}
                            {{--                                        {!! $errors->first('phone', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
                            {{--                                    </div>--}}
                            {{--                                    <div class="form-group mb-2 mb20">--}}
                            {{--                                        <label for="area_id" class="form-label">المنطقة</label>--}}
                            {{--                                        <select name="area_id" class="form-control @error('area_id') is-invalid @enderror" id="area_id">--}}
                            {{--                                            <option value="null">المنطقة</option>--}}
                            {{--                                            @foreach($areas as $area)--}}
                            {{--                                                <option value="{{ old('area_id', $area?->id) }}">{{ $area->name }}</option>--}}
                            {{--                                            @endforeach--}}
                            {{--                                        </select>--}}
                            {{--                                        {!! $errors->first('area_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                                <div class="form-footer d-flex" style="margin: 0 10px 0 10px;">--}}
                            {{--                                    <button type="button" id="prevBtn" onclick="nextPrev(-1)">السابق--}}
                            {{--                                    </button>--}}
                            {{--                                    <button type="button" id="nextBtn" onclick="nextPrev(1)">التالي--}}

                            {{--                                    </button>--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}

                        </form>

                        {{--                        <form method="POST" action="{{ route('store.people.step1') }}" roles="form" enctype="multipart/form-data">--}}
                        {{--                            @csrf--}}
                        {{--                            <div class="form-group mb-2 mb20">--}}
                        {{--                                <label for="id_number" class="form-label">رقم الهوية</label>--}}
                        {{--                                <input type="text" name="id_number" class="form-control @error('id_number') is-invalid @enderror"--}}
                        {{--                                       value="{{ old('id_number', $person ? $person->id_number : '') }}" id="id_number"--}}
                        {{--                                       placeholder="رقم الهوية">--}}
                        {{--                                {!! $errors->first('id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
                        {{--                            </div>--}}
                        {{--                            <button type="submit" class="btn btn-primary">Next</button>--}}
                        {{--                        </form>--}}


                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spinner-grow" role="status" id="loadingSpinner">
        <span class="sr-only">Loading...</span>
    </div>


@endsection

@if($errors->any())
    @section('script')
        <script>
            @foreach ($errors->all() as $error)
                $.notify({
                    icon: 'la la-exclamation',
                    title: 'خطأ',
                    message: '{{$error}}',
                }, {
                    type: 'warning',
                    placement: {
                        from: "bottom",
                        align: "left"
                    },
                    time: 1000,
                });
            @endforeach
        </script>
    @endsection
@endif

@if (session('error'))
    @section('script')
        <script>

            $.notify({
                icon: 'la la-exclamation',
                title: 'خطأ',
                message: '{{session('error')}}',
            }, {
                type: 'danger',
                placement: {
                    from: "bottom",
                    align: "left"
                },
                time: 1000,
            });
        </script>
    @endsection
@endif

@if (session('success'))
    @section('script')
        <script>

            $.notify({
                icon: 'la la-bell',
                title: 'تمت الإضافة بنجاح',
                message: '{{session('success')}}',
            }, {
                type: 'success',
                placement: {
                    from: "bottom",
                    align: "left"
                },
                time: 1000,
            });
        </script>
    @endsection
@endif

@section('script')
    <script>
        $(document).ready(function() {
            $('#submitButton').click(function() {
                let id_number = $('#id_number').val();
                $.ajax({
                    url: "{{ route('ctz.result.json') }}",
                    type: "POST",
                    data: {
                        id_number: id_number,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(JSON.stringify(response));

                        if (response.length > 0) {
                            let person = response[0];
                            let displayText = `
                                <p>الأسم: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>
                            `;
                            $('#resultContainer').html(displayText);
                        } else {
                            $('#resultContainer').html("لا يوجد بيانات");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
            $('#submitButton1').click(function() {
                let id_number = $('#wife_id_number').val();
                $.ajax({
                    url: "{{ route('ctz.result.json') }}",
                    type: "POST",
                    data: {
                        id_number: id_number,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(JSON.stringify(response));

                        if (response.length > 0) {
                            let person = response[0];
                            let displayText = `
                                <p>الأسم: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>
                            `;
                            $('#resultContainer1').html(displayText);
                        } else {
                            $('#resultContainer1').html("لا يوجد بيانات");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            var socialStatusSelect = document.getElementById('social_status');
            var marriedInputDiv = document.getElementById('marriedInput');

            socialStatusSelect.addEventListener('change', function() {
                var selectedValue = socialStatusSelect.value;

                if (selectedValue === 'married') {
                    marriedInputDiv.style.display = 'block';
                } else {
                    marriedInputDiv.style.display = 'none';
                    document.getElementById('wife_id_number').value = "";
                }
            });
        });

    </script>
@endsection

{{--@section('script')--}}
{{--    <script>--}}

{{--        let currentTab = 0;--}}
{{--        showTab(currentTab);--}}

{{--        function showTab(n) {--}}
{{--            let x = document.getElementsByClassName("step");--}}
{{--            x[n].style.display = "block";--}}
{{--            let progress = (n / (x.length - 1)) * 100;--}}
{{--            document.querySelector(".progress-bar")--}}
{{--                .style.width = progress + "%";--}}
{{--            document.querySelector(".progress-bar")--}}
{{--                .setAttribute("aria-valuenow", progress);--}}
{{--            document.getElementById("prevBtn")--}}
{{--                .style.display = n == 0 ? "none" : "inline";--}}
{{--            document.getElementById("nextBtn")--}}
{{--                .innerHTML = n == x.length - 1 ? "Submit" : "التالي";--}}
{{--        }--}}

{{--        let xs = 1--}}
{{--        let name = ""--}}
{{--        function nextPrev(n) {--}}
{{--            if (n == 1 && !validateForm()) return false;--}}

{{--            if (xs == 1) {--}}
{{--                let id_number = document.getElementById('id_number').value;--}}
{{--                $.ajax({--}}
{{--                    url: "{{ route('ctz.result.json') }}",--}}
{{--                    type: "POST",--}}
{{--                    data: {--}}
{{--                        id_number: id_number,--}}
{{--                        _token: '{{ csrf_token() }}'--}}
{{--                    },--}}
{{--                    success: function (response) {--}}
{{--                        console.log(JSON.stringify(response));--}}

{{--                        if (response.length > 0) {--}}
{{--                            let person = response[0];--}}
{{--                            let displayText = `--}}
{{--                            <p>الأسم: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>--}}
{{--                            `;--}}
{{--                            $('#resultContainer').html(displayText);--}}
{{--                            xs += xs;--}}
{{--                            name = displayText--}}
{{--                        } else {--}}
{{--                            $('#resultContainer').html("No data found.");--}}
{{--                        }--}}
{{--                    },--}}
{{--                    error: function (xhr, status, error) {--}}
{{--                        console.error(xhr.responseText);--}}
{{--                    }--}}
{{--                });--}}
{{--            }--}}
{{--            console.log(xs)--}}
{{--            if (xs == 2) {--}}
{{--                let id_number = document.getElementById('wife_id_number').value;--}}
{{--                $.ajax({--}}
{{--                    url: "{{ route('ctz.result.json') }}",--}}
{{--                    type: "POST",--}}
{{--                    data: {--}}
{{--                        id_number: id_number,--}}
{{--                        _token: '{{ csrf_token() }}'--}}
{{--                    },--}}
{{--                    success: function (response) {--}}
{{--                        console.log(JSON.stringify(response));--}}

{{--                        if (response.length > 0) {--}}
{{--                            let person = response[0];--}}
{{--                            let displayText = `--}}
{{--                            <p>${name}</p>--}}
{{--                            <p>اسم الزوجة: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>--}}
{{--                            `;--}}
{{--                            $('#resultContainer1').html(displayText);--}}
{{--                        } else {--}}
{{--                            $('#resultContainer1').html("No data found.");--}}
{{--                        }--}}
{{--                    },--}}
{{--                    error: function (xhr, status, error) {--}}
{{--                        console.error(xhr.responseText);--}}
{{--                    }--}}
{{--                });--}}
{{--            }--}}

{{--        --}}{{--    let x = document.getElementsByClassName("step");--}}
{{--        --}}{{--    x[currentTab].style.display = "none";--}}
{{--        --}}{{--    currentTab += n;--}}
{{--        --}}{{--    if (currentTab >= x.length) {--}}
{{--        --}}{{--        document.getElementById("regForm").submit();--}}
{{--        --}}{{--        console.log('last step')--}}
{{--        --}}{{--        return false;--}}
{{--        --}}{{--    }--}}
{{--        --}}{{--    showTab(currentTab);--}}
{{--        --}}{{--}--}}


{{--        function nextPrev(n) {--}}
{{--            // Show loading spinner--}}
{{--            document.getElementById("loadingSpinner").style.display = "block";--}}

{{--            if (n == 1 && !validateForm()) {--}}
{{--                $.notify({--}}
{{--                    icon: 'la la-exclamation',--}}
{{--                    title: 'خطأ',--}}
{{--                    message: 'إدخال خاطئ يرجى التأكد من البيانات المدخلة',--}}
{{--                },{--}}
{{--                    type: 'warning',--}}
{{--                    placement: {--}}
{{--                        from: "bottom",--}}
{{--                        align: "left"--}}
{{--                    },--}}
{{--                    time: 1000,--}}
{{--                });--}}

{{--                document.getElementById("loadingSpinner").style.display = "none";--}}
{{--                return false;--}}
{{--            }--}}

{{--            let x = document.getElementsByClassName("step");--}}
{{--            x[currentTab].style.display = "none";--}}
{{--            currentTab += n;--}}

{{--            if (xs == 1) {--}}
{{--                let id_number = document.getElementById('id_number').value;--}}
{{--                $.ajax({--}}
{{--                    url: "{{ route('ctz.result.json') }}",--}}
{{--                    type: "POST",--}}
{{--                    data: {--}}
{{--                        id_number: id_number,--}}
{{--                        _token: '{{ csrf_token() }}'--}}
{{--                    },--}}
{{--                    success: function (response) {--}}
{{--                        console.log(JSON.stringify(response));--}}

{{--                        if (response.length > 0) {--}}
{{--                            let person = response[0];--}}
{{--                            let displayText = `--}}
{{--                        <p>الأسم: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>--}}
{{--                    `;--}}
{{--                            $('#resultContainer').html(displayText);--}}
{{--                            xs += xs;--}}
{{--                            name = displayText;--}}
{{--                        } else {--}}
{{--                            $('#resultContainer').html("No data found.");--}}
{{--                            $.notify({--}}
{{--                                icon: 'la la-exclamation',--}}
{{--                                title: 'خطأ',--}}
{{--                                message: 'لم يتم العثور على بيانات.',--}}
{{--                            },{--}}
{{--                                type: 'warning',--}}
{{--                                placement: {--}}
{{--                                    from: "bottom",--}}
{{--                                    align: "left"--}}
{{--                                },--}}
{{--                                time: 1000,--}}
{{--                            });--}}
{{--                            showTab(0)--}}
{{--                            return false--}}
{{--                        }--}}

{{--                        // Hide loading spinner after request completes--}}
{{--                        document.getElementById("loadingSpinner").style.display = "none";--}}

{{--                        // Show next step--}}
{{--                        if (currentTab < x.length) {--}}
{{--                            showTab(currentTab);--}}
{{--                        } else {--}}
{{--                            // If last step, submit form--}}
{{--                            document.getElementById("regForm").submit();--}}
{{--                        }--}}
{{--                    },--}}
{{--                    error: function (xhr, status, error) {--}}
{{--                        console.error(xhr.responseText);--}}

{{--                        // Hide loading spinner on error--}}
{{--                        document.getElementById("loadingSpinner").style.display = "none";--}}
{{--                    }--}}
{{--                });--}}
{{--            } else if (xs == 2) {--}}
{{--                let id_number = document.getElementById('wife_id_number').value;--}}
{{--                $.ajax({--}}
{{--                    url: "{{ route('ctz.result.json') }}",--}}
{{--                    type: "POST",--}}
{{--                    data: {--}}
{{--                        id_number: id_number,--}}
{{--                        _token: '{{ csrf_token() }}'--}}
{{--                    },--}}
{{--                    success: function (response) {--}}
{{--                        console.log(JSON.stringify(response));--}}

{{--                        if (response.length > 0) {--}}
{{--                            let person = response[0];--}}
{{--                            let displayText = `--}}
{{--                        <p>${name}</p>--}}
{{--                        <p>اسم الزوجة: ${person.fname} ${person.sname} ${person.gname} ${person.lname}</p>--}}
{{--                    `;--}}
{{--                            $('#resultContainer1').html(displayText);--}}
{{--                        } else {--}}
{{--                            $('#resultContainer1').html("No data found.");--}}
{{--                            $.notify({--}}
{{--                                icon: 'la la-exclamation',--}}
{{--                                title: 'خطأ',--}}
{{--                                message: 'لم يتم العثور على بيانات.',--}}
{{--                            },{--}}
{{--                                type: 'warning',--}}
{{--                                placement: {--}}
{{--                                    from: "bottom",--}}
{{--                                    align: "left"--}}
{{--                                },--}}
{{--                                time: 1000,--}}
{{--                            });--}}
{{--                            showTab(1)--}}
{{--                            return false--}}
{{--                        }--}}

{{--                        // Hide loading spinner after request completes--}}
{{--                        document.getElementById("loadingSpinner").style.display = "none";--}}

{{--                        // Show next step--}}
{{--                        if (currentTab < x.length) {--}}
{{--                            showTab(currentTab);--}}
{{--                        } else {--}}
{{--                            // If last step, submit form--}}
{{--                            document.getElementById("regForm").submit();--}}
{{--                        }--}}
{{--                    },--}}
{{--                    error: function (xhr, status, error) {--}}
{{--                        console.error(xhr.responseText);--}}

{{--                        // Hide loading spinner on error--}}
{{--                        document.getElementById("loadingSpinner").style.display = "none";--}}
{{--                    }--}}
{{--                });--}}
{{--            }--}}
{{--        }--}}


{{--        function validateForm() {--}}
{{--            let valid = true;--}}
{{--            let x = document.getElementsByClassName("step");--}}
{{--            let y = x[currentTab].getElementsByTagName("input");--}}
{{--            for (var i = 0; i < y.length; i++) {--}}
{{--                if (isNaN(y[i].value) || y[i].value === "") {--}}
{{--                    y[i].className += " invalid";--}}
{{--                    valid = false;--}}
{{--                }--}}
{{--            }--}}
{{--            return valid;--}}
{{--        }--}}


{{--    </script>--}}
{{--@endsection--}}
