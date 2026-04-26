<div class="form-group mb-2 mb20" id="{{ $_id }}">
    <label for="inputField" class="form-label">{{ $label }}</label>
    <div id="resultContainer" style="color: red">
        {{ $personName }}
    </div>
    <div class="d-flex align-items-center">
        <input type="text" wire:model.debounce.500ms="{{$id}}" style="margin-left: 15px;" name="{{ $id }}"
               class="form-control @error($id) is-invalid @enderror me-2" placeholder="{{ $label }}"
               value="{{ old($id, $number) }}"
               @if($isDisabled) disabled @endif>

        @if(!$isDisabled)
            <button wire:click.prevent="searchPerson" class="btn btn-success" style="background-color: #ff646d !important; border: none;">
                <i class="la la-eye"></i>
            </button>
        @endif

    </div>
    {!! $errors->first('{{$id}}', '<div class="invalid-feedback" roles="alert"><strong>:message</strong></div>') !!}
</div>

