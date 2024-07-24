{{--<div class="form-group mb-2 mb20">--}}
{{--    <label for="id_number" class="form-label">رقم هوية المستفيد</label>--}}
{{--    <div id="resultContainer" style="color: red">--}}
{{--        {{$name}}--}}
{{--    </div>--}}
{{--    <div class="d-flex align-items-center">--}}
{{--        <input type="text" wire:model.debounce.500ms="id_number" style="margin-left: 15px;"--}}
{{--               class="form-control @error('id_number') is-invalid @enderror me-2" placeholder="رقم الهوية">--}}

{{--        <button wire:click.prevent="searchPerson" id="submitButton" class="btn btn-success" style="background-color: #ff646d !important; border: none;">--}}
{{--            <i class="la la-eye"></i>--}}
{{--        </button>--}}
{{--    </div>--}}
{{--    {!! $errors->first('id_number', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}--}}
{{--</div>--}}

<div class="form-group mb-2 mb20" id="{{ $_id }}">
    <label for="inputField" class="form-label">{{ $label }}</label>
    <div id="resultContainer" style="color: red">
        {{ $personName }}
    </div>
    <div class="d-flex align-items-center">
        <input type="text" wire:model.debounce.500ms="{{$id}}" style="margin-left: 15px;" name="{{ $id }}"
               class="form-control @error($id) is-invalid @enderror me-2" placeholder="{{ $label }}">

        <button wire:click.prevent="searchPerson" class="btn btn-success" style="background-color: #ff646d !important; border: none;">
            <i class="la la-eye"></i>
        </button>
    </div>
    {!! $errors->first('{{$id}}', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
</div>

