@extends('layouts.dashboard')

@section('css')

@endsection

@section('content')

    <!-- Form Repeater -->
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">إضافة طلاب</h5>
            <div class="card-body">
                <form class="form-repeater">

                    @php
                        $levels = [
                            99 => 'التمهيدي',
                            98 => 'البستان',
                            1 => 'الأول الإبتدائي',
                            2 => 'الثاني الإبتدائي',
                            3 => 'الثالث الإبتدائي',
                            4 => 'الرابع الإبتدائي',
                            5 => 'الخامس الإبتدائي',
                            6 => 'السادس الإبتدائي',
                            7 => 'السابع الإعدادي',
                            8 => 'الثامن الإعدادي',
                            9 => 'التاسع الإعدادي',
                            10 => 'العاشر الثانوي',
                            11 => 'الحادي عشر',
                            12 => 'الثاني عشر',
                        ];
                    @endphp
                    <div class="row">
                        <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                            <label class="form-label" for="level">المرحلة</label>
                            <select class="select2" id="level" name="level" class="form-control">
                                <option label=" "></option>
                                @foreach($levels as $level => $name)
                                    @if($room->type === 'kindergarten' && $level > 90)
                                        <option value="{{$level}}">{{ $name }}</option>
                                    @elseif($room->type === 'primary' && $level >= 1 && $level < 7)
                                        <option value="{{$level}}">{{ $name }}</option>
                                    @elseif($room->type === 'middle' && $level >= 7 && $level < 10)
                                        <option value="{{$level}}">{{ $name }}</option>
                                    @elseif($room->type === 'secondary' && $level >= 10 && $level <= 12)
                                        <option value="{{$level}}">{{ $name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                            <label class="form-label">الفرع</label>
                            <input type="text" disabled value="{{ $room->branch ?: '-' }}" class="form-control" />
                            <input type="hidden" name="branch" value="{{ $room->branch ?: null }}">
                        </div>
                        <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                            <label class="form-label" > الفصل</label>
                            <input type="text" disabled value="{{ $room->name }}" class="form-control" />
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                        </div>
                        <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                            <label class="form-label" > المدرسة</label>
                            <input type="text" disabled value="{{ $room->school->name }}" class="form-control" />
                            <input type="hidden" name="school_id" value="{{ $room->school_id }}">
                        </div>
                    </div>

                    <div data-repeater-list="students">
                        <div data-repeater-item>
                            <div class="row">



                                <div class="mb-3 col-lg-1 col-xl-1 col-3 mb-0">
                                    <label class="form-label" for="count-1">#</label>
                                    <input type="text" id="count-1" class="form-control" value="1" disabled />
                                </div>



                                <!-- id_number -->
                                <div class="mb-3 col-lg-5 col-xl-2 col-9 mb-0">
                                    <label class="form-label" for="form-repeater-1-1">رقم الهوية</label>
                                    <input type="text" name="id_number" id="form-repeater-1-1" class="form-control" placeholder="400000000" />
                                </div>

                                <!-- name -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-2">الإسم</label>
                                    <input type="text" name="name" id="form-repeater-1-2" class="form-control name" placeholder="محمد محمد" />
                                </div>

                                <!-- name_en -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-3">الاسم بالانحليزية</label>
                                    <input type="text" name="name_en" id="form-repeater-1-3" class="form-control" placeholder="mohammed mohammed" />
                                </div>

                                <!-- dob -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-4">تاريخ الميلاد </label>
{{--                                    <input type="text" name="dob" id="form-repeater-1-4" class="form-control" placeholder="20-020-2000" />--}}
                                    <input
                                        type="text"
                                        name="dob"
                                        id="form-repeater-1-4"
                                        class="form-control dob"
                                        placeholder="Month DD, YYYY"/>
                                </div>

                                <!-- phone -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-5">رقم الهاتف </label>
                                    <input type="text" name="phone" id="form-repeater-1-5" class="form-control" placeholder="20-020-2000" />
                                </div>

                                <!-- old_school -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-6">المدرسة القديمة</label>
                                    <input type="text" name="old_school" id="form-repeater-1-6" class="form-control" placeholder="هارون الرشيد" />
                                </div>

                                <!-- new_address -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-7">عنوان السكن الحالي</label>
                                    <input type="text" name="new_address" id="form-repeater-1-7" class="form-control" placeholder="جباليا" />
                                </div>

                                <!-- last_address -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-8">عنوان السكن السابق</label>
                                    <input type="text" name="last_address" id="form-repeater-1-8" class="form-control last_address" placeholder="مواصي خانيونس" />
                                </div>

                                <!-- gender -->
                                <div class="mb-3 col-lg-6 col-xl-3 col-12 mb-0">
                                    <label class="form-label" for="form-repeater-1-8">الجنس</label>
                                    <select name="gender" id="form-repeater-1-8" class="select2">
                                        <option value="male">ذكر</option>
                                        <option value="female">أنثى</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-lg-12 col-xl-2 col-12 d-flex align-items-end mb-0">
                                    <button class="btn btn-label-danger" data-repeater-delete>
                                        <i class="ti ti-x ti-xs me-1"></i>
                                        <span class="align-middle">حذف</span>
                                    </button>
                                </div>
                            </div>
                            <hr class="mt-0" />
                        </div>
                    </div>
                    <div class="mb-0">
                        <button class="btn btn-success" data-repeater-create>
                            <i class="ti ti-plus ti-xs me-2"></i>
                            <span class="align-middle">إضافة طالب</span>
                        </button>
                        <button class="btn btn-primary ms-5" id="submitAll">
                            <i class="ti ti-check ti-xs me-2"></i>
                            <span class="align-middle">حفظ جميع الطلاب</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Form Repeater -->
@endsection

@section('js')
    <script src="{{ asset('assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/pickr/pickr.js') }}"></script>

    <script !src="">

        // Human Friendly
        const flatpickrFriendly = document.querySelector('.dob');
        let dobPicker;
        if (flatpickrFriendly) {
            dobPicker = flatpickrFriendly.flatpickr({
                dateFormat: 'Y-m-d',
                minDate: '2000-01-01',
                // maxDate: '2010-12-31',
            });
        }


        // bootstrap-maxlength & repeater (jquery)
        $(function () {
            var maxlengthInput = $('.bootstrap-maxlength-example'),
                formRepeater = $('.form-repeater');

            // Bootstrap Max Length
            // --------------------------------------------------------------------
            if (maxlengthInput.length) {
                maxlengthInput.each(function () {
                    $(this).maxlength({
                        warningClass: 'label label-success bg-success text-white',
                        limitReachedClass: 'label label-danger',
                        separator: ' out of ',
                        preText: 'You typed ',
                        postText: ' chars available.',
                        validate: true,
                        threshold: +this.getAttribute('maxlength')
                    });
                });
            }


            if (formRepeater.length) {
                var row = 2;
                var col = 1;
                formRepeater.on('submit', function (e) {
                    e.preventDefault();
                });
                formRepeater.repeater({
                    show: function () {
                        if (row > {{ 30 - $room->number_of_students }} ) {
                            Swal.fire({
                                title: 'حد الإضافة',
                                text: 'لا يمكنك إضافة أكثر من {{ 30 - $room->number_of_students }} طالبًا.',
                                icon: 'warning',
                                confirmButtonText: 'حسنًا',
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false,
                            });
                            return; // Prevent adding the row
                        }

                        var fromControl = $(this).find('.form-control, .form-select');
                        var formLabel = $(this).find('.form-label');

                        // Update the count input dynamically
                        $(this).find('.form-control#count-1').each(function () {
                            $(this).val(row); // Set the new value
                            $(this).attr('id', `count-${row}`); // Update ID to be unique
                        });

                        fromControl.each(function (i) {
                            var id = 'form-repeater-' + row + '-' + col;
                            $(fromControl[i]).attr('id', id);
                            $(formLabel[i]).attr('for', id);

                            // const flatpickrElements = document.querySelectorAll('.dob');
                            // flatpickrElements.forEach(flatpickrFriendly => {
                            //     flatpickrFriendly.flatpickr({
                            //         dateFormat: 'Y-m-d',
                            //         minDate: '2000-01-01',
                            //         // maxDate: '2010-12-31',
                            //     });
                            // });


                            // select2
                            const select2 = $('.select2');
                            if (select2.length) {
                                select2.each(function () {
                                    var $this = $(this);
                                    $this.wrap('<div class="position-relative"></div>');
                                    $this.select2({
                                        placeholder: 'إختر قيمة',
                                        dropdownParent: $this.parent()
                                    });
                                });
                            }

                            col++;
                        });

                        row++;



                        $(this).slideDown();

                        // Reinitialize Flatpickr for new DOB fields
                        const dobFields = $(this).find('.dob');
                        dobFields.each(function () {
                            if (!this._flatpickr) {
                                flatpickr(this, {
                                    dateFormat: 'Y-m-d',
                                    minDate: '2000-01-01'
                                });
                            }
                        });
                    },
                    hide: function (e) {
                        window.confirmAction({
                            title: 'حذف طالب من القائمة',
                            text: 'هل أنت متأكد من رغبتك في إزالة هذا الطالب من قائمة الإدخال؟',
                            type: 'danger',
                            confirmText: 'نعم، إزالة',
                            cancelText: 'إلغاء'
                        }).then((confirmed) => {
                            if (confirmed) {
                                $(this).slideUp(e);
                            }
                        });
                    }
                });
            }
        });

        $(function () {
            const select2 = $('.select2'),
                selectPicker = $('.selectpicker');

            // Bootstrap select
            if (selectPicker.length) {
                selectPicker.selectpicker();
            }

            // select2
            if (select2.length) {
                select2.each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>');
                    $this.select2({
                        placeholder: 'إختر قيمة',
                        dropdownParent: $this.parent()
                    });
                });
            }
        });

        $(document).ready(function () {
        $('#submitAll').on('click', function (e) {
            e.preventDefault();
            // Get form data
            let formData = $('.form-repeater').serializeArray();

            console.log(formData)
            // Send AJAX request
            $.ajax({
                url: '{{ route("students.multi.store") }}', // Laravel route
                method: 'POST',
                data: {
                    students: formData,
                    _token: '{{ csrf_token() }}' // CSRF token for security
                },
                success: function (response) {
                    if (response.success) {
                        var timerInterval;
                        Swal.fire({
                            title: 'تم بنجاح!',
                            html: 'تمت إضافة  <strong></strong> بنجاح.',
                            timer: 2000,
                            customClass: {
                                confirmButton: 'btn btn-primary waves-effect waves-light'
                            },
                            buttonsStyling: false,
                            willOpen: function () {
                                Swal.showLoading();
                                timerInterval = setInterval(function () {
                                    Swal.getHtmlContainer().querySelector('strong').textContent = 'الطلاب';
                                }, 100);
                            },
                            willClose: function () {
                                clearInterval(timerInterval);
                            }
                        }).then(function (result) {
                            if (
                                // Read more about handling dismissals
                                result.dismiss === Swal.DismissReason.timer
                            ) {
                                $('.form-repeater')[0].reset();
                                location.reload();
                            }
                        });
                    } else {
                        alert('حدث خطأ أثناء الحفظ. حاول مرة أخرى.');
                    }
                },
                error: function (xhr, status, error) {
                    console.log(xhr);
                    // Custom error messages based on status code
                    if (xhr.status === 422) { // Validation error
                        let errorMessages = '';
                        const fieldTranslations = {
                            id_number: 'رقم الهوية',
                            name: 'الاسم',
                            dob: 'تاريخ الميلاد',
                        };
                        const errorTranslations = {
                            "validation.required": "هذا الحقل مطلوب."
                        };
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            for (let field in xhr.responseJSON.errors) {
                                let [index, attribute] = field.split('.'); // "0.id_number"  ["0", "id_number"]
                                let translatedField = fieldTranslations[attribute] || attribute;
                                xhr.responseJSON.errors[field].forEach(message => {
                                    let translatedMessage = errorTranslations[message] || message;
                                    errorMessages += ` الطالب رقم ${parseInt(index) + 1} (${translatedField}): ${translatedMessage}<br>`;                                });
                            }
                        } else {
                            errorMessages = 'حدث خطأ غير متوقع.';
                        }

                        Swal.fire({
                            title: 'خطأ في البيانات!',
                            html: `تأكد من إدخال جميع الحقول المطلوبة بشكل صحيح<br>${errorMessages}`,
                            icon: 'error',
                            confirmButtonText: 'حسنًا',
                            customClass: {
                                confirmButton: 'btn btn-primary waves-effect waves-light'
                            },
                            buttonsStyling: false,
                        });
                    } else if(xhr.status === 421){
                        Swal.fire({
                            title: 'خطأ في البيانات!',
                            html: xhr.responseJSON.errors,
                            icon: 'error',
                            confirmButtonText: 'حسنًا',
                            customClass: {
                                confirmButton: 'btn btn-primary waves-effect waves-light'
                            },
                            buttonsStyling: false,
                        });
                    }

                }
            });
        });
    });


        // Event delegation for dynamic fields
        document.addEventListener('input', function (e) {
            const regex = /students\[(.+)]\[(.+)]/;
            const matches = (e.target.name).match(regex);
            if (matches[2] === 'id_number') { // Use class instead of id
                let inputElement = e.target;
                if (inputElement.value.length === 9) {
                    let id_number = inputElement.value;
                    // Find the closest repeater item
                    let repeaterItem = inputElement.closest('[data-repeater-item]');

                    if (repeaterItem) {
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

                                    // Populate fields within the same repeater item
                                    repeaterItem.querySelector('.name').value = person.fname + ' ' + person.sname + ' ' + person.gname + ' ' + person.lname;

                                    // Set the date of birth
                                    // let dobInput = repeaterItem.querySelector('.dob');
                                    // if (dobInput && dobPicker) {
                                    //     dobPicker.setDate(person.dob, true);
                                    // }
                                    // if (dobInput) {
                                    //     dobInput.value = person.dob;
                                    // }

                                    let dobField = repeaterItem.querySelector('.dob');
                                    if (dobField) {
                                        if (!dobField._flatpickr) {
                                            flatpickr(dobField, {
                                                dateFormat: 'Y-m-d',
                                                minDate: '2000-01-01'
                                            });
                                        }
                                        dobField._flatpickr.setDate(person.dob, true);
                                        dobField.value = person.dob;
                                    }

                                    // Set last address
                                    repeaterItem.querySelector('.last_address').value = person.address;
                                } else {
                                    repeaterItem.querySelector('.name').value = '';
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });
                    }
                }
            }
        });


    </script>
@endsection
