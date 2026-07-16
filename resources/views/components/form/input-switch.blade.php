<div class="{{ $className }}">
    <div class="form-group">
        <label class="form-check form-switch form-check-custom form-check-solid col-form-label">
            <input class="form-check-input" type="checkbox" 
                name="{{ $inputName }}"
                @if($isChecked) checked="checked" @endif
            />
            <span class="form-check-label fw-bold text-muted">
                {{ $inputTitle }}
            </span>
        </label>
        <div class="fv-plugins-message-container invalid-feedback">
            @error($inputName)
                {{ $message }}
            @enderror
        </div>
    </div>
</div>