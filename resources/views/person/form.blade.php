<div class="row padding-1 p-1">
    <div class="col-md-12">

        {{--        @if(Route::currentRouteName() === 'people.edit')--}}
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="id_number" class="form-label">رقم هوية المستفيد</label>--}}
        {{--            <div id="resultContainer" style="color: red">--}}
        {{--            </div>--}}
        {{--            <div style="display: flex; align-items: center;">--}}
        {{--                <input type="text" name="id_number" class="form-control @error('id_number') is-invalid @enderror"--}}
        {{--                       @if(Route::currentRouteName() === 'people.edit') disabled @endif--}}
        {{--                       value="@if(Route::currentRouteName() === 'people.edit'){{$person->f_name . " " . $person->s_name . " " . $person->g_name . " " . $person->l_name . " - "}}@endif {{ old('id_number', $person?->id_number) }}"--}}
        {{--                       id="id_number" placeholder="رقم الهوية" style="margin-right: 10px;">--}}
        {{--                @if(Route::currentRouteName() === 'people.create')--}}
        {{--                    <a id="submitButton" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">--}}
        {{--                        <i class="la la-eye"></i>--}}
        {{--                    </a>--}}
        {{--                @endif--}}
        {{--            </div>--}}
        {{--            {!! $errors->first('id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        {{--        @endif--}}


        @livewire('search-person', [
            'id' => 'id_number',
            'label' => 'رقم هوية المستفيد',
            'number' => $person?->id_number ,
            'oldName' => $person->f_name . " " . $person->s_name . " " . $person->g_name . " " . $person->l_name,
        ])


        <div class="form-group mb-2 mb20">
            <label for="social_status" class="form-label">الحالة الإجتماعية</label>
            <select name="social_status" class="form-control @error('social_status') is-invalid @enderror"
                    id="social_status">
                <option value="0" {{ old('social_status', $person->social_status ?? '') == 'null' ? 'selected' : '' }}>
                    الحالة الإجتماعية
                </option>
                <option
                    value="married" {{ old('social_status', $person->social_status ?? '') == 'married' ? 'selected' : '' }}>
                    متزوج
                </option>
                <option
                    value="unmarried" {{ old('social_status', $person->social_status ?? '') == 'unmarried' ? 'selected' : '' }}>
                    اعزب
                </option>
                <option
                    value="divorced" {{ old('social_status', $person->social_status ?? '') == 'divorced' ? 'selected' : '' }}>
                    مطلق / مطلقة
                </option>
                <option
                    value="widow" {{ old('social_status', $person->social_status ?? '') == 'widow' ? 'selected' : '' }}>
                    ارمل / ارملة
                </option>
            </select>
            {!! $errors->first('social_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="row form-group" id="wifes">
            @livewire('search-person', [
                '_id' => 'marriedInput1',
                'id' => 'wife_id_number',
                'label' => 'رقم هوية الزوجة الاولى / الزوج',
                'number' => $person?->wife_id_number ,
            ])
            @livewire('search-person', [
                '_id' => 'marriedInput2',
                'id' => 'wife_id_number2',
                'label' => 'رقم هوية الزوجة الثانية',
                'number' => $person?->wife_id_number2 ,
            ])
            @livewire('search-person', [
      '_id' => 'marriedInput3',
      'id' => 'wife_id_number3',
      'label' => 'رقم هوية الزوجة الثالثة',
      'number' => $person?->wife_id_number3 ,
    ])
            @livewire('search-person', [
    '_id' => 'marriedInput4',
    'id' => 'wife_id_number4',
    'label' => 'رقم هوية الزوجة الرابعة',
    'number' => $person?->wife_id_number4 ,
    ])
        </div>

        {{--        <div class="form-group mb-2 mb20" style="display: none;" id="marriedInput1">--}}
        {{--            <label for="wife_id_number" class="form-label"> رقم هوية الزوجة الاولى / الزوج</label>--}}
        {{--            <div id="resultContainer2" style="color: red"></div>--}}

        {{--            <div style="display: flex; align-items: center;">--}}
        {{--                <input type="text" name="wife_id_number" class="form-control @error('wife_id_number') is-invalid @enderror"--}}
        {{--                           value="{{ old('wife_id_number', $person?->wife_id_number) }}" id="wife_id_number" placeholder="رقم هوية الزوجة الاولى / الزوج" style="margin-right: 10px;">--}}
        {{--                <a id="submitButton1" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">--}}
        {{--                    <i class="la la-eye"></i>--}}
        {{--                </a>--}}
        {{--            </div>--}}
        {{--            {!! $errors->first('wife_id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        {{--        <div class="form-group mb-2 mb20" style="display: none;" id="marriedInput2">--}}
        {{--            <label for="wife_id_number2" class="form-label"> رقم هوية الزوجة الثانية</label>--}}
        {{--            <div id="resultContainer3" style="color: red"></div>--}}

        {{--            <div style="display: flex; align-items: center;">--}}
        {{--                <input type="text" name="wife_id_number2" class="form-control @error('wife_id_number2') is-invalid @enderror"--}}
        {{--                       value="{{ old('wife_id_number2', $person?->wife_id_number2) }}" id="wife_id_number2" placeholder="رقم هوية الزوجة الثانية" style="margin-right: 10px;">--}}
        {{--                <a id="submitButton2" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">--}}
        {{--                    <i class="la la-eye"></i>--}}
        {{--                </a>--}}
        {{--            </div>--}}
        {{--            {!! $errors->first('wife_id_number2', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        {{--        <div class="form-group mb-2 mb20" style="display: none;" id="marriedInput3">--}}
        {{--            <label for="wife_id_number3" class="form-label"> رقم هوية الزوجة الثالثة</label>--}}
        {{--            <div id="resultContainer4" style="color: red"></div>--}}

        {{--            <div style="display: flex; align-items: center;">--}}
        {{--                <input type="text" name="wife_id_number3" class="form-control @error('wife_id_number3') is-invalid @enderror"--}}
        {{--                       value="{{ old('wife_id_number3', $person?->wife_id_number3) }}" id="wife_id_number3" placeholder="رقم هوية الزوجة الثالثة" style="margin-right: 10px;">--}}
        {{--                <a id="submitButton3" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">--}}
        {{--                    <i class="la la-eye"></i>--}}
        {{--                </a>--}}
        {{--            </div>--}}
        {{--            {!! $errors->first('wife_id_number3', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        {{--        <div class="form-group mb-2 mb20" style="display: none;" id="marriedInput4">--}}
        {{--            <label for="wife_id_number4" class="form-label"> رقم هوية الزوجة الرابعة</label>--}}
        {{--            <div id="resultContainer5" style="color: red"></div>--}}

        {{--            <div style="display: flex; align-items: center;">--}}
        {{--                <input type="text" name="wife_id_number4" class="form-control @error('wife_id_number4') is-invalid @enderror"--}}
        {{--                       value="{{ old('wife_id_number4', $person?->wife_id_number4) }}" id="wife_id_number4" placeholder="رقم هوية الزوجة الرابعة" style="margin-right: 10px;">--}}
        {{--                <a id="submitButton4" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">--}}
        {{--                    <i class="la la-eye"></i>--}}
        {{--                </a>--}}
        {{--            </div>--}}
        {{--            {!! $errors->first('wife_id_number4', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        <div class="form-group mb-2 mb20">
            <label for="health_status" class="form-label">الحالة الصحية</label>
            <select name="health_status" class="form-control @error('health_status') is-invalid @enderror"
                    id="health_status">
                <option value="0" {{ old('health_status', $person->health_status ?? '') == '0' ? 'selected' : '' }}>
                    الحالة الصحية
                </option>
                <option
                    value="good" {{ old('health_status', $person->health_status ?? '') == 'good' ? 'selected' : '' }}>
                    جيدة
                </option>
                <option
                    value="open_heart" {{ old('health_status', $person->health_status ?? '') == 'open_heart' ? 'selected' : '' }}>
                    قلب مفتوح
                </option>
                <option
                    value="kidney" {{ old('health_status', $person->health_status ?? '') == 'kidney' ? 'selected' : '' }}>
                    فشل كلوي
                </option>
                <option
                    value="cancer" {{ old('health_status', $person->health_status ?? '') == 'cancer' ? 'selected' : '' }}>
                    سرطان
                </option>
                <option
                    value="disabled" {{ old('health_status', $person->health_status ?? '') == 'disabled' ? 'selected' : '' }}>
                    معاق حركياً
                </option>
            </select>
            {!! $errors->first('health_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>


        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="family_number" class="form-label">عدد أفراد الأسرة</label>--}}
        {{--            <input type="text" name="family_number" class="form-control @error('family_number') is-invalid @enderror"--}}
        {{--                   value="{{ old('family_number', $person?->family_number) }}" id="family_number"--}}
        {{--                   placeholder="عدد أفراد الأسرة">--}}
        {{--            {!! $errors->first('family_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}

        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="number_of_children_0_2" class="form-label">عدد الأبناء أقل من سنتين</label>--}}
        {{--            <input type="text" name="number_of_children_0_2" class="form-control @error('number_of_children_0_2') is-invalid @enderror"--}}
        {{--                   value="{{ old('number_of_children_0_2', $person?->number_of_children_0_2) }}" id="number_of_children_0_2"--}}
        {{--                   placeholder="عدد الأبناء أقل من سنتين">--}}
        {{--            {!! $errors->first('number_of_children_0_2', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="number_of_children_2_6" class="form-label">عدد الأبناء من 2 - 6 سنوات</label>--}}
        {{--            <input type="text" name="number_of_children_2_6" class="form-control @error('number_of_children_2_6') is-invalid @enderror"--}}
        {{--                   value="{{ old('number_of_children_2_6', $person?->number_of_children_2_6) }}" id="number_of_children_2_6"--}}
        {{--                   placeholder="عدد الأبناء من 2 - 6 سنوات">--}}
        {{--            {!! $errors->first('number_of_children_2_6', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}


        <div class="row">
            <div class="col-md-4 mb-2 mb20">
                <div class="form-group">
                    <label for="family_number" class="form-label">عدد أفراد الأسرة</label>
                    <input type="number" name="family_number"
                           class="form-control @error('family_number') is-invalid @enderror"
                           value="{{ old('family_number', $person?->family_number) }}" id="family_number"
                           placeholder="عدد أفراد الأسرة">
                    {!! $errors->first('family_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-4 mb-2 mb20">
                <div class="form-group">
                    <label for="male_number" class="form-label">عدد الذكور</label>
                    <input type="number" name="male_number"
                           class="form-control @error('male_number') is-invalid @enderror"
                           value="{{ old('male_number', $person?->male_number) }}" id="male_number"
                           placeholder="عدد الذكور">
                    {!! $errors->first('male_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-4 mb-2 mb20">
                <div class="form-group">
                    <label for="female_number" class="form-label">عدد الإناث</label>
                    <input type="number" name="female_number"
                           class="form-control @error('female_number') is-invalid @enderror"
                           value="{{ old('female_number', $person?->female_number) }}" id="female_number"
                           placeholder="عدد الإناث">
                    {!! $errors->first('female_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-3 mb-2 mb20">
                <div class="form-group">
                    <label for="number_of_children_0_2" class="form-label">عدد الأبناء أقل من سنتين</label>
                    <input type="number" name="number_of_children_0_2"
                           class="form-control @error('number_of_children_0_2') is-invalid @enderror"
                           value="{{ old('number_of_children_0_2', $person?->number_of_children_0_2) }}"
                           id="number_of_children_0_2"
                           placeholder="عدد الأبناء أقل من سنتين">
                    {!! $errors->first('number_of_children_0_2', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-3 mb-2 mb20">
                <div class="form-group">
                    <label for="number_of_children_2_6" class="form-label">عدد الأبناء من 2 - 6 سنوات</label>
                    <input type="number" name="number_of_children_2_6"
                           class="form-control @error('number_of_children_2_6') is-invalid @enderror"
                           value="{{ old('number_of_children_2_6', $person?->number_of_children_2_6) }}"
                           id="number_of_children_2_6"
                           placeholder="عدد الأبناء من 2 - 6 سنوات">
                    {!! $errors->first('number_of_children_2_6', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-3 mb-2 mb20">
                <div class="form-group">
                    <label for="number_of_children_6_18" class="form-label">عدد الأبناء من 6 - 18 سنة</label>
                    <input type="number" name="number_of_children_6_18"
                           class="form-control @error('number_of_children_6_18') is-invalid @enderror"
                           value="{{ old('number_of_children_6_18', $person?->number_of_children_6_18) }}"
                           id="number_of_children_6_18"
                           placeholder="عدد الأبناء من 6 - 18 سنة">
                    {!! $errors->first('number_of_children_6_18', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-3 mb-2 mb20">
                <div class="form-group">
                    <label for="older_number" class="form-label">عدد المسننين</label>
                    <input type="number" name="older_number"
                           class="form-control @error('older_number') is-invalid @enderror"
                           value="{{ old('older_number', $person?->older_number) }}"
                           id="older_number"
                           placeholder="عدد المسننين">
                    {!! $errors->first('older_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-2 mb20">
                    <label for="phone" class="form-label">رقم الجوال</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $person?->phone) }}" id="phone" placeholder="رقم الجوال">
                    {!! $errors->first('phone', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-2 mb20">
                    <label for="phone2" class="form-label">رقم جوال بديل</label>
                    <input type="text" name="phone2" class="form-control @error('phone2') is-invalid @enderror"
                           value="{{ old('phone2', $person?->phone2) }}" id="phone2" placeholder="رقم جوال بديل">
                    {!! $errors->first('phone2', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
                </div>
            </div>
        </div>




        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام'))
            <div class="form-group mb-2 mb20">
                <label for="area_id" class="form-label">المنطقة</label>
                <select name="area_id" class="form-control @error('area_id') is-invalid @enderror" id="area_id">
                    <option value="null" {{ old('area_id', $person->area_id ?? '') == 'null' ? 'selected' : '' }}>
                        المنطقة
                    </option>
                    @foreach($areas as $area)
                        <option
                            value="{{ $area->id }}" {{ old('area_id', $person->area_id ?? '') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                    @endforeach
                </select>
                {!! $errors->first('area_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
            </div>
        @else
            <input type="hidden" name="area_id" value="{{ \Illuminate\Support\Facades\Auth::user()->area_id }}">
        @endif

        <div class="form-group mb-2 mb20">
            <label for="zone" class="form-label">المربع</label>
            <select name="zone" class="form-control @error('zone') is-invalid @enderror" id="zone">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
            </select>
            {!! $errors->first('zone', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</div>
