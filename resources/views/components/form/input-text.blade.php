<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">
            <input type="{{ $inputType }}" name="{{ $inputName }}" class="form-control form-control-lg form-control-solid"
                placeholder="Enter {{ $inputTitle }}..." value="{{ old($inputName) ?? $inputValue }}" {{ $inputActive ? '' : 'readonly' }}>
            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>
