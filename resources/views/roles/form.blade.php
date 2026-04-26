<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="name" class="form-label">اسم الدور</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $role?->name) }}" id="name" placeholder="اسم الدور">
            {!! $errors->first('name', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        @if(isset($permission) && $permission->isNotEmpty())
        <div class="form-group mb-2 mb20">
            <label class="form-label">الصلاحيات</label>
            <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" id="check-all-permissions">
                <label class="form-check-label" for="check-all-permissions">تحديد الكل</label>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                @foreach($permission as $value)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="permission[{{ $value->id }}]"
                               value="{{ $value->id }}"
                               id="perm-{{ $value->id }}"
                               {{ isset($role) && $role->permissions->contains('id', $value->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="perm-{{ $value->id }}">
                            {{ trans('permission.' . $value->name) }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</div>
