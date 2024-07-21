@extends('layouts.dashboard')

@section('template_title')
    اضافة شخص
@endsection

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
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spinner-grow" role="status" id="loadingSpinner">
        <span class="sr-only">Loading...</span>
    </div>


@endsection

{{--@if($errors->any())--}}
{{--    @section('script')--}}
{{--            @foreach ($errors->all() as $error)--}}
{{--                $.notify({--}}
{{--                    icon: 'la la-exclamation',--}}
{{--                    title: 'خطأ',--}}
{{--                    message: '{{$error}}',--}}
{{--                }, {--}}
{{--                    type: 'warning',--}}
{{--                    placement: {--}}
{{--                        from: "bottom",--}}
{{--                        align: "left"--}}
{{--                    },--}}
{{--                    time: 1000,--}}
{{--                });--}}
{{--            @endforeach--}}
{{--    @endsection--}}
{{--@endif--}}

{{--@if (session('error'))--}}
{{--    @section('script')--}}
{{--            $.notify({--}}
{{--                icon: 'la la-exclamation',--}}
{{--                title: 'خطأ',--}}
{{--                message: '{{session('error')}}',--}}
{{--            }, {--}}
{{--                type: 'danger',--}}
{{--                placement: {--}}
{{--                    from: "bottom",--}}
{{--                    align: "left"--}}
{{--                },--}}
{{--                time: 1000,--}}
{{--            });--}}
{{--    @endsection--}}
{{--@endif--}}

{{--@if (session('success'))--}}
{{--    @section('script')--}}
{{--            $.notify({--}}
{{--                icon: 'la la-bell',--}}
{{--                title: 'تمت الإضافة بنجاح',--}}
{{--                message: '{{session('success')}}',--}}
{{--            }, {--}}
{{--                type: 'success',--}}
{{--                placement: {--}}
{{--                    from: "bottom",--}}
{{--                    align: "left"--}}
{{--                },--}}
{{--                time: 1000,--}}
{{--            });--}}
{{--    @endsection--}}
{{--@endif--}}

@section('script')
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
@endsection
