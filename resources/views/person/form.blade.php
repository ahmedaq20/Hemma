<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="id_number" class="form-label">رقم هوية المستفيد</label>
            <div id="resultContainer" style="color: red">
            </div>
{{--            <input type="text" name="id_number" class="form-control @error('id_number') is-invalid @enderror"--}}
{{--                   value="{{ old('id_number', $person?->id_number) }}" id="id_number" placeholder="رقم الهوية">--}}
{{--            <button id="submitButton">Submit</button>--}}
            <div style="display: flex; align-items: center;">
                <input type="text" name="id_number" class="form-control @error('id_number') is-invalid @enderror"
                       @if(Route::currentRouteName() === 'people.edit') disabled @endif
                       value="@if(Route::currentRouteName() === 'people.edit'){{$person->f_name . " " . $person->s_name . " " . $person->g_name . " " . $person->l_name . " - "}}@endif {{ old('id_number', $person?->id_number) }}"
                       id="id_number" placeholder="رقم الهوية" style="margin-right: 10px;">
                @if(Route::currentRouteName() === 'people.create')
                    <a id="submitButton" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">
                        <i class="la la-eye"></i>
                    </a>
                @endif
            </div>
            {!! $errors->first('id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

{{--        <div class="form-group mb-2 mb20">--}}
{{--            <label for="social_status" class="form-label">الحالة الإجتماعية</label>--}}
{{--            <select name="social_status" class="form-control @error('social_status') is-invalid @enderror" id="social_status">--}}
{{--                <option value="0">الحالة الإجتماعية</option>--}}
{{--                <option value="married">متزوج</option>--}}
{{--                <option value="unmarried">اعزب </option>--}}
{{--                <option value="divorced"> مطلق / مطلقة</option>--}}
{{--                <option value="widow"> ارمل / ارملة</option>--}}
{{--            </select>--}}
{{--            {!! $errors->first('social_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
{{--        </div>--}}

        <div class="form-group mb-2 mb20">
            <label for="social_status" class="form-label">الحالة الإجتماعية</label>
            <select name="social_status" class="form-control @error('social_status') is-invalid @enderror" id="social_status">
                <option value="0" {{ old('social_status', $person->social_status ?? '') == 'null' ? 'selected' : '' }}>الحالة الإجتماعية</option>
                <option value="married" {{ old('social_status', $person->social_status ?? '') == 'married' ? 'selected' : '' }}>متزوج</option>
                <option value="unmarried" {{ old('social_status', $person->social_status ?? '') == 'unmarried' ? 'selected' : '' }}>اعزب</option>
                <option value="divorced" {{ old('social_status', $person->social_status ?? '') == 'divorced' ? 'selected' : '' }}>مطلق / مطلقة</option>
                <option value="widow" {{ old('social_status', $person->social_status ?? '') == 'widow' ? 'selected' : '' }}>ارمل / ارملة</option>
            </select>
            {!! $errors->first('social_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="f_name" class="form-label">الأسم الأول</label>--}}
        {{--            <input type="text" name="f_name" class="form-control @error('f_name') is-invalid @enderror" value="{{ old('f_name', $person?->f_name) }}" id="f_name" placeholder="الأسم الأول">--}}
        {{--            {!! $errors->first('f_name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="s_name" class="form-label">اسم الأب</label>--}}
        {{--            <input type="text" name="s_name" class="form-control @error('s_name') is-invalid @enderror" value="{{ old('s_name', $person?->s_name) }}" id="s_name" placeholder="اسم الأب">--}}
        {{--            {!! $errors->first('s_name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="g_name" class="form-label">اسم الجد</label>--}}
        {{--            <input type="text" name="g_name" class="form-control @error('g_name') is-invalid @enderror" value="{{ old('g_name', $person?->g_name) }}" id="g_name" placeholder="اسم الجد">--}}
        {{--            {!! $errors->first('g_name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="l_name" class="form-label">الأسم الأخير</label>--}}
        {{--            <input type="text" name="l_name" class="form-control @error('l_name') is-invalid @enderror" value="{{ old('l_name', $person?->l_name) }}" id="l_name" placeholder="الأسم الأخير">--}}
        {{--            {!! $errors->first('l_name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        <div class="form-group mb-2 mb20" style="display: none;" id="marriedInput">
            <label for="wife_id_number" class="form-label"> رقم هوية الزوجة / الزوج</label>
            <div id="resultContainer1" style="color: red"></div>


{{--            <input type="text" name="wife_id_number" class="form-control @error('wife_id_number') is-invalid @enderror"--}}
{{--                   value="{{ old('wife_id_number', $person?->wife_id_number) }}" id="wife_id_number"--}}
{{--                   placeholder="رقم هوية الزوجة">--}}
            <div style="display: flex; align-items: center;">
                <input type="text" name="wife_id_number" class="form-control @error('wife_id_number') is-invalid @enderror"
                           value="{{ old('wife_id_number', $person?->wife_id_number) }}" id="wife_id_number" placeholder="رقم هوية الزوجة / الزوج" style="margin-right: 10px;">
                <a id="submitButton1" class="btn btn-success" style="background-color: #ff646d !important; margin-right: 5px; border: none">
                    <i class="la la-eye"></i>
                </a>
            </div>
            {!! $errors->first('wife_id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

{{--        <div class="form-group mb-2 mb20">--}}
{{--            <label for="health_status" class="form-label">الحالة الصحية</label>--}}
{{--            <select name="health_status" class="form-control @error('health_status') is-invalid @enderror" id="health_status">--}}
{{--                <option value="0">الحالة الصحية</option>--}}
{{--                <option value="good">جيدة</option>--}}
{{--                <option value="open_heart">قلب مفتوح </option>--}}
{{--                <option value="kidney">فشل كلوي</option>--}}
{{--                <option value="cancer">سرطان</option>--}}
{{--                <option value="disabled">معاق حركياً</option>--}}
{{--            </select>--}}
{{--            {!! $errors->first('health_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
{{--        </div>--}}

        <div class="form-group mb-2 mb20">
            <label for="health_status" class="form-label">الحالة الصحية</label>
            <select name="health_status" class="form-control @error('health_status') is-invalid @enderror" id="health_status">
                <option value="0" {{ old('health_status', $person->health_status ?? '') == '0' ? 'selected' : '' }}>الحالة الصحية</option>
                <option value="good" {{ old('health_status', $person->health_status ?? '') == 'good' ? 'selected' : '' }}>جيدة</option>
                <option value="open_heart" {{ old('health_status', $person->health_status ?? '') == 'open_heart' ? 'selected' : '' }}>قلب مفتوح</option>
                <option value="kidney" {{ old('health_status', $person->health_status ?? '') == 'kidney' ? 'selected' : '' }}>فشل كلوي</option>
                <option value="cancer" {{ old('health_status', $person->health_status ?? '') == 'cancer' ? 'selected' : '' }}>سرطان</option>
                <option value="disabled" {{ old('health_status', $person->health_status ?? '') == 'disabled' ? 'selected' : '' }}>معاق حركياً</option>
            </select>
            {!! $errors->first('health_status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>


        <div class="form-group mb-2 mb20">
            <label for="family_number" class="form-label">عدد أفراد الأسرة</label>
            <input type="text" name="family_number" class="form-control @error('family_number') is-invalid @enderror"
                   value="{{ old('family_number', $person?->family_number) }}" id="family_number"
                   placeholder="عدد أفراد الأسرة">
            {!! $errors->first('family_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="address" class="form-label">العنوان</label>--}}
        {{--            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $person?->address) }}" id="address" placeholder="العنوان">--}}
        {{--            {!! $errors->first('address', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        <div class="form-group mb-2 mb20">
            <label for="phone" class="form-label">رقم الجوال</label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $person?->phone) }}" id="phone" placeholder="رقم الجوال">
            {!! $errors->first('phone', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام'))
{{--            <div class="form-group mb-2 mb20">--}}
{{--                <label for="area_id" class="form-label">المنطقة</label>--}}
{{--                <select name="area_id" class="form-control @error('area_id') is-invalid @enderror" id="area_id">--}}
{{--                    <option value="null">المنطقة</option>--}}
{{--                    @foreach($areas as $area)--}}
{{--                        <option value="{{ old('area_id', $area?->id) }}">{{ $area->name }}</option>--}}
{{--                    @endforeach--}}
{{--                </select>--}}
{{--                {!! $errors->first('area_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
{{--            </div>--}}

            <div class="form-group mb-2 mb20">
                <label for="area_id" class="form-label">المنطقة</label>
                <select name="area_id" class="form-control @error('area_id') is-invalid @enderror" id="area_id">
                    <option value="null" {{ old('area_id', $person->area_id ?? '') == 'null' ? 'selected' : '' }}>المنطقة</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" {{ old('area_id', $person->area_id ?? '') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                    @endforeach
                </select>
                {!! $errors->first('area_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
            </div>


        @else
            <input type="hidden" name="area_id" value="{{ \Illuminate\Support\Facades\Auth::user()->area_id }}">
        @endif

        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="class" class="form-label">التصنيف</label>--}}
        {{--            <input type="text" name="class" class="form-control @error('class') is-invalid @enderror" value="{{ old('class', $person?->class) }}" id="class" placeholder="التصنيف">--}}
        {{--            {!! $errors->first('class', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}
        {{--        <div class="form-group mb-2 mb20">--}}
        {{--            <label for="status" class="form-label">الحالة</label>--}}
        {{--            <select name="status" class="form-control @error('status') is-invalid @enderror" id="status">--}}
        {{--                <option value="null">الحالة</option>--}}
        {{--                <option value="not-approved" @if($person->status == 'not-approved') selected @endif>قيد التدقيق</option>--}}
        {{--                <option value="approved" @if($person->status == 'approved') selected @endif>مقبول</option>--}}
        {{--            </select>--}}
        {{--            <input type="text" name="status" class="form-control @error('status') is-invalid @enderror" value="{{ old('status', $person?->status) }}" id="status" placeholder="الحالة">--}}
        {{--            {!! $errors->first('status', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
        {{--        </div>--}}

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</div>
