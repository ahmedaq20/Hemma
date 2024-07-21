@extends('layouts.dashboard')
@section('page-title')
    المستخدمين
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                تنسيب مستفيدين لمشروع في منطقة {{ Auth::user()->area ? Auth::user()->area->name : " الجميع" }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body bg-white">


{{--                        <div class="form-group">--}}
{{--                            <label for="cycle-id">الدورة <span class="text-danger">*</span></label>--}}
{{--                            <select class="form-control" id="cycle-id" name="cycle_id">--}}
{{--                                <option>اختر الدورة</option>--}}
{{--                                @foreach($cycles as $cycle)--}}
{{--                                    <option value="{{ $cycle->id }}">{{ $cycle->name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                        </div>--}}

{{--                        <div class="form-group">--}}
{{--                            <label for="project-id">المشروع <span class="text-danger">*</span></label>--}}
{{--                            <select class="form-control" id="project-id" name="project_id" disabled>--}}
{{--                                    <option>اختر المشروع</option>--}}
{{--                            </select>--}}
{{--                        </div>--}}

{{--                        <div class="form-group">--}}
{{--                            <label for="beneficiaries-number">عدد المستفيدين الكلي<span class="text-danger">*</span></label>--}}
{{--                            <input disabled type="number" name="beneficiaries_number" class="form-control form-control" id="beneficiaries-number" value="">--}}
{{--                        </div>--}}

                        <form action="{{ route('ptp.store') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cycle-id">الدورة <span class="text-danger">*</span></label>
                                        <select class="form-control" id="cycle-id" name="cycle_id">
                                            <option>اختر الدورة</option>
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}">{{ $cycle->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="project-id">المشروع <span class="text-danger">*</span></label>
                                        <select class="form-control" id="project-id" name="project_id" disabled>
                                            <option>اختر المشروع</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="beneficiaries-number">عدد المستفيدين الكلي<span class="text-danger">*</span></label>
                                        <input disabled type="number"class="form-control form-control"  id="beneficiaries-number-show">
                                        <input hidden name="beneficiaries_number" id="beneficiaries-number">
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped mt-4">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">الأسم </th>
                                <th scope="col"> </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($persons as $person)
                                <tr>
                                    <td>{{ $person->id_number }}</td>
                                    <td>{{ $person->f_name }} {{ $person->s_name }} {{ $person->g_name }} {{ $person->l_name }}</td>
                                    <td>
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input class="form-check-input"
                                                       type="checkbox" name="persons[]"
                                                       value="{{ $person->id }}">
                                                <span class="form-check-sign"></span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                            <div class="col-md-12 mt20 mt-2">
                                <button type="submit" class="btn btn-primary">حفظ</button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@if ($errors->any())
    @section('script')
{{--        <script>--}}
            @foreach ($errors->all() as $error)
            $.notify({
                icon: 'la la-bell',
                title: 'Bootstrap notify',
                message: {{ $error }},
            }, {
                type: 'success',
                placement: {
                    from: "bottom",
                    align: "left"
                },
                time: 1000,
            });
            @endforeach
{{--        </script>--}}
    @endsection
@endif
@if($message = Session::get('success'))
    @section('script')
{{--        <script>--}}


            $.notify({
                icon: 'la la-bell',
                title: 'تمت العملية بنجاح',
                message: '{{ $message }}',
            }, {
                type: 'success',
                placement: {
                    from: "bottom",
                    align: "left"
                },
                time: 1000,
            });
{{--        </script>--}}
    @endsection
@endif

@section('script')
{{--    <script>--}}
        $(document).ready(function() {
            $('#cycle-id').change(function() {
                var cycleId = $(this).val();
                if (cycleId) {
                    $.ajax({
                        url: '/get-projects/' + cycleId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#project-id').empty().append('<option>اختر المشروع</option>');
                            $.each(data, function(key, value) {
                                $('#project-id').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                            $('#project-id').prop('disabled', false); // Enable project select
                        }
                    });
                } else {
                    $('#project-id').empty().append('<option>اختر المشروع</option>').prop('disabled', true); // Disable project select if no cycle selected
                }
            });

            $('input[name="persons[]"]').change(function() {
                var beneficiariesNumber = $('#beneficiaries-number').val();
                if ($('input[name="persons[]"]:checked').length >= beneficiariesNumber) {
                    $('input[name="persons[]"]').not(':checked').prop('disabled', true);
                } else {
                    $('input[name="persons[]"]').prop('disabled', false);
                }
            });

            // Handle checkbox disable on page load if needed
            var beneficiariesNumber = $('#beneficiaries-number').val();
            if ($('input[name="persons[]"]:checked').length >= beneficiariesNumber) {
                // $('input[name="persons[]"]').not(':checked').prop('disabled', true);
            }

        });
        $('#project-id').change(function() {
                var projectId = $(this).val();
                if (projectId) {
                    $.ajax({
                        url: '/getBeneficiaries/' + projectId, // Replace with your route
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log(data.beneficiaries_number);
                            $('#beneficiaries-number').attr('value', data.beneficiaries_number)
                            $('#beneficiaries-number-show').val(data.beneficiaries_number)
                            if (data.beneficiaries_number === 0) {
                                $('input[name="persons[]"]').not(':checked').prop('disabled', true);
                            }else {
                                $('input[name="persons[]"]').not(':checked').prop('disabled', false);
                            }
                        }
                    });
                } else {
                    $('#beneficiaries-number').val('');
                }
        });



{{--    </script>--}}
@endsection
