<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="name" class="form-label">اسم المنطقة</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $area?->name) }}" id="name" placeholder="اسم المنطقة">
            {!! $errors->first('name', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="map_paths" class="form-label">حدود المنطقة على الخريطة</label>
            <textarea name="map_paths" class="form-control @error('map_paths') is-invalid @enderror" id="map_paths" required>
             {{ old('map_paths', isset($area) ? json_encode($area->map_paths) : '') }}
            </textarea>
            {!! $errors->first('map_paths', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
        </div>
        <div id="mapforpath"></div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</div>
