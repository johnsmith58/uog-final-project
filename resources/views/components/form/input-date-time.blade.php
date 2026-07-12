<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">

            <input class="form-control form-control-solid form-input-date-time-component" name="{{ $inputName }}"
                value="{{ old($inputName) ?? ($inputValue ? $inputValue : '') }}" placeholder="Select datetime" />

            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $(".form-input-date-time-component").flatpickr({
                minDate: '{!! $minDateTime !!}',
                maxDate: '{!! $maxDateTime !!}',
                enableTime: true,
                time_24hr: true,
                dateFormat: '{!! $format !!}',
            });
        })
    </script>
@endpush
