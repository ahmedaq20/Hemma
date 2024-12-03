<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="name" class="form-label">الأسم</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member?->name) }}" id="name" placeholder=" الأسم">
            {!! $errors->first('name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group">
            <label for="cv" class="form-label">السيرة الذاتية</label>
            <textarea name="cv" class="form-control @error('cv') is-invalid @enderror" id="cv" rows="3">{{ old('cv', $member?->cv) }}</textarea>
            {!! $errors->first('cv', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}

        </div>

        <div class="form-group">
            <label for="user_id" class="form-label"> منطقة اللجنة</label>
            <select class="form-control" id="user_id" name="user_id">
                @foreach($users as $user)
                    <option value="{{ $user?->id }}"  {{ old('user_id', $member->user_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user?->name }} => {{ $user?->area->name }}</option>
                @endforeach
            </select>
            {!! $errors->first('user_id', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>


        <div class="form-group">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"> الصورة الشخصية</span>
                </div>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="photo" name="photo">
                    <label class="custom-file-label" for="photo">حدد الصورة </label>
                </div>
                {!! $errors->first('photo', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
            </div>
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</div>
