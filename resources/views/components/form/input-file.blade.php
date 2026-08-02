@props([
    'accept' => null,
    'isRequired' => true,
])

<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label fw-bold fs-6 @if ($isRequired) required @endif">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">
            <input type="file" name="{{ $inputName }}" class="form-control form-control-lg form-control-solid"
                @if ($accept) accept="{{ $accept }}" @endif @if ($isRequired) required @endif>
            <div class="form-text">PDF, JPG, JPEG, or PNG. Maximum file size: 10 MB.</div>
            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>
