<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label @if($isRequired) required @endif fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">
            <input 
                type="{{ $inputType }}"
                name="{{ $inputName }}"
                class="form-control form-control-lg form-control-solid"
                placeholder="{{ $inputTitle }} {{ __('default.enter') }}..."
                value="{{ old($inputName) ?? $inputValue }}" {{ $inputActive ? '' : 'readonly' }}
                @if($isRequired) required @endif
            />
            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>
