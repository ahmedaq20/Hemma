@extends('layouts.dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bs-stepper/bs-stepper.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
@endsection

@section('content')
    <!-- Validation Wizard -->
    <div class="col-12 mb-6">
        <div id="wizard-validation" class="bs-stepper mt-2">
            <div class="bs-stepper-header">
                <div class="step" data-target="#account-details-validation">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-circle">1</span>
                        <span class="bs-stepper-label mt-1">
                            <span class="bs-stepper-title">البيانات الشخصية</span>
                            <span class="bs-stepper-subtitle">أضف رقم الهوية</span>
                          </span>
                    </button>
                </div>
                <div class="line">
                    <i class="ti ti-chevron-right"></i>
                </div>
                <div class="step" data-target="#personal-info-validation">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-circle">2</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">بيانات الأسرة</span>
                            <span class="bs-stepper-subtitle">أضف البيانات المطلوبة</span>
                          </span>
                    </button>
                </div>
                <div class="line">
                    <i class="ti ti-chevron-right"></i>
                </div>
                <div class="step" data-target="#social-links-validation">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-circle">3</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">بيانات إضافية</span>
                            <span class="bs-stepper-subtitle">أضف البيانات المطلوبة</span>
                          </span>
                    </button>
                </div>
            </div>
            <div class="bs-stepper-content">
                <div id="app" data-people-store-url="{{ route('people.store') }}"></div>
                <form id="wizard-validation-form" onSubmit="return false">
                    <!-- Account Details -->
                    <div id="account-details-validation" class="content">
                        <div class="content-header mb-4">
                            <h6 class="mb-0">البيانات الشخصية</h6>
                            <small>أضف رقم الهوية</small>
                        </div>
                        <div class="row g-6">
                            <div class="col-sm-6">
                                <label class="form-label" for="id_number">رقم الهوية</label>
                                <input
                                    type="text"
                                    name="id_number"
                                    id="id_number"
                                    class="form-control"
                                    placeholder="400000000" />
                            </div>
                            <div class="col-sm-6"  id="resultContainer">
                                <!-- show name -->
                            </div>

                            <div class="col-12 d-flex justify-content-between">
                                <button class="btn btn-label-secondary btn-prev" disabled>
                                    <i class="ti ti-arrow-left ti-xs me-sm-2 me-0"></i>
                                    <span class="align-middle d-sm-inline-block d-none">السابق</span>
                                </button>
                                <button class="btn btn-primary btn-next">
                                    <span class="align-middle d-sm-inline-block d-none me-sm-2">التالي</span>
                                    <i class="ti ti-arrow-right ti-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Personal Info -->
                    <div id="personal-info-validation" class="content">
                        <div class="content-header mb-4">
                            <h6 class="mb-0">بيانات الأسرة</h6>
                            <small>أضف البيانات المطلوبة</small>
                        </div>
                        <div class="row g-6">

                            <div class="col-sm-6">
                                <label class="form-label" for="health_status">الحالة الصحية</label>
                                <select class="select2" id="health_status" name="health_status">
                                    <option label=" "></option>
                                    <option value="good">جيدة</option>
                                    <option value="open_heart">قلب مفتوح</option>
                                    <option value="kidney"> فشل كلوي</option>
                                    <option value="cancer">سرطان</option>
                                    <option value="disabled">معاق حركياً</option>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label" for="social_status">الحالة الإجتماعية</label>
                                <select onchange="toggleWifeIdInputs()" class="select2" id="social_status" name="social_status">
                                    <option label=" "></option>
                                    <option value="married">متزوج</option>
                                    <option value="unmarried">اعزب</option>
                                    <option value="divorced"> مطلق / مطلقة</option>
                                    <option value="widow">ارمل / ارملة</option>
                                </select>
                            </div>


                            <div class="col-sm-6">
                                <label class="form-label" for="wife_id_number">رقم هوية الزوجة الأولى</label>
                                <input disabled
                                    type="text"
                                    name="wife_id_number"
                                    id="wife_id_number"
                                    class="form-control"
                                    placeholder="400000000" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="wife_id_number2">رقم هوية الزوجة الثانية</label>
                                <input disabled
                                    type="text"
                                    name="wife_id_number2"
                                    id="wife_id_number2"
                                    class="form-control"
                                    placeholder="400000000" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="wife_id_number3">رقم هوية الزوجة الثالثة</label>
                                <input disabled
                                    type="text"
                                    name="wife_id_number3"
                                    id="wife_id_number3"
                                    class="form-control"
                                    placeholder="400000000" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="wife_id_number4">رقم هوية الزوجة الرابعة</label>
                                <input disabled
                                    type="text"
                                    name="wife_id_number4"
                                    id="wife_id_number4"
                                    class="form-control"
                                    placeholder="400000000" />
                            </div>



                            <div class="col-sm-4">
                                <label class="form-label" for="family_number">عدد أفراد الأسرة</label>
                                <input
                                    type="number"
                                    id="family_number"
                                    name="family_number"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="male_number">عدد الذكور</label>
                                <input
                                    type="number"
                                    id="male_number"
                                    name="male_number"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="female_number">عدد الإناث</label>
                                <input
                                    type="number"
                                    id="female_number"
                                    name="female_number"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>

                            <div class="col-sm-3">
                                <label class="form-label" for="number_of_children_0_2">عدد الأبناء أقل من سنتين</label>
                                <input
                                    type="number"
                                    id="number_of_children_0_2"
                                    name="number_of_children_0_2"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="number_of_children_2_6">عدد الأبناء من 2 - 6 سنوات</label>
                                <input
                                    type="number"
                                    id="number_of_children_2_6"
                                    name="number_of_children_2_6"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="number_of_children_6_18">عدد الأبناء من 6 - 18 سنة</label>
                                <input
                                    type="number"
                                    id="number_of_children_6_18"
                                    name="number_of_children_6_18"
                                    class="form-control"
                                    value="0"
                                    placeholder="0" />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="older_number">عدد المسننين</label>
                                <input
                                    type="number"
                                    id="older_number"
                                    name="older_number"
                                    value="0"
                                    class="form-control"
                                    placeholder="0" />
                            </div>


                            <div class="col-12 d-flex justify-content-between">
                                <button class="btn btn-label-secondary btn-prev">
                                    <i class="ti ti-arrow-left ti-xs me-sm-2 me-0"></i>
                                    <span class="align-middle d-sm-inline-block d-none">السابق</span>
                                </button>
                                <button class="btn btn-primary btn-next">
                                    <span class="align-middle d-sm-inline-block d-none me-sm-2">التالي</span>
                                    <i class="ti ti-arrow-right ti-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Social Links -->
                    <div id="social-links-validation" class="content">
                        <div class="content-header mb-4">
                            <h6 class="mb-0">بيانات إضافية</h6>
                            <small>أضف البيانات المطلوبة</small>
                        </div>
                        <div class="row g-6">

                            <div class="col-sm-6 col-md-4">
                                <label class="form-label" for="phone">رقم الهاتف</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    class="form-control"
                                    placeholder="0599999999" />
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <label class="form-label" for="area_id">المنطقة</label>
                                <select class="select2" id="area_id" name="area_id"
                                        @if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام')) disabled @endif>
                                    <option label=" "></option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}"
                                                @if ($area->id == \Illuminate\Support\Facades\Auth::user()->area_id) selected @endif>
                                            {{ $area->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام'))
                                    <input type="hidden" name="area_id" value="{{ \Illuminate\Support\Facades\Auth::user()->area_id }}">
                                @endif
                            </div>

                            <div class="col-sm-4">
                                <label class="form-label" for="damage_type">نوع الضرر</label>
                                <select class="select2" id="damage_type" name="damage_type">
                                    <option label=" "></option>
                                    <option value="total">هدم كلي</option>
                                    <option value="partial">ضرر جزئي قابل للسكن</option>
                                </select>
                            </div>

                            <div class="col-sm-4">
                                <label class="form-label" for="residence">الاقامة</label>
                                <select class="select2" id="residence" name="residence">
                                    <option label=" "></option>
                                    <option value="residence">مقيم</option>
                                    <option value="displaced">نازح</option>
                                </select>
                            </div>

                            <div class="col-sm-4">
                                <label class="form-label" for="phone2">اسم المفوض</label>
                                <input
                                    type="text"
                                    id="phone2"
                                    name="phone2"
                                    class="form-control"
                                    placeholder="المفوض" />
                            </div>

                            @php
                                if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام'))
                                {
                                    $zones = \App\Models\Zone::where('area_id', Auth::user()->area_id)->get();
                                }else{
                                    $zones = \App\Models\Zone::all();
                                }
                             @endphp


                            <div class="col-sm-4">
                                <label class="form-label" for="zone">المربع</label>
                                <select class="select2" id="zone" name="zone">
                                    <option label=" "></option>
                                    @foreach($zones as $zone)
                                        <option value="{{ $zone->id }}">{{ $zone->name }}  - {{ $zone->area->name }}</option>
                                    @endforeach
                                </select>
                                <small> عليك فتح مربع جديد اذا غير موجود <a href="{{ route('zones.index') }}"> اضافة مربع جديد</a> </small>
                            </div>


                            <div class="col-12 d-flex justify-content-between">
                                <button class="btn btn-label-secondary btn-prev">
                                    <i class="ti ti-arrow-left ti-xs me-sm-2 me-0"></i>
                                    <span class="align-middle d-sm-inline-block d-none">السابق</span>
                                </button>
                                <button class="btn btn-success btn-next btn-submit">حفظ</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Validation Wizard -->
@endsection

@section('js')
    <script src="{{ asset('assets/vendor/libs/bs-stepper/bs-stepper.js') }}"></script>
{{--    <script src="{{ asset('assets/js/form-wizard-numbered.js') }}"></script>--}}
    <script src="{{ asset('assets/js/form-wizard-validation.js') }}"></script>

    <script>

        // Get name using id number
        document.addEventListener('input', function (e) {
                let x = document.getElementById('id_number');
                if(x.value.length == 9) {
                    let id_number = $('#id_number').val();
                    $.ajax({
                        url: "{{ route('ctz.result.json') }}",
                        type: "POST",
                        data: {
                            id_number: id_number,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {

                            if (response.length > 0) {
                                let person = response[0];
                                let displayText = `
                                <label class="form-label" for="showName">الأسم</label>
                                <input disabled name="getingName" class="form-control" value="${person.fname} ${person.sname} ${person.gname} ${person.lname}">
                            `;
                                $('#resultContainer').html(displayText);
                            } else {
                                let noResult = `
                                <label class="form-label" for="showName">الأسم</label>
                                <input disabled class="form-control" value="لا يوجد بيانات">
                            `;
                                $('#resultContainer').html(noResult);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

        // Disable, Enable wifeIdNumbers inputs.
        function toggleWifeIdInputs() {
            const socialStatus = document.getElementById('social_status');
            const wifeIdNumbers = [
                document.getElementById('wife_id_number'),
                document.getElementById('wife_id_number2'),
                document.getElementById('wife_id_number3'),
                document.getElementById('wife_id_number4'),
            ];
            if (socialStatus.value === 'married') {
                wifeIdNumbers.forEach(input => {
                    input.disabled = false; // Enable inputs if married
                });
            } else {
                wifeIdNumbers.forEach(input => {
                    input.disabled = true; // Disable inputs if not married
                    input.value = ''; // Clear input values when disabled
                });
            }
        }



    </script>

@endsection
