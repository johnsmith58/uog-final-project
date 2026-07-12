<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">

            <input class="form-control form-control-solid form-input-date-component" name="{{ $inputName }}"
                value="{{ old($inputName) ?? ($inputValue ? $inputValue->format('YYYY/MM/DD') : '') }}"
                placeholder="Select date" id="" />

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
            let minYear = '{!! $minYear !!}' == '' ? new Date().getFullYear() : parseInt({!! $minYear !!});

            $(".form-input-date-component").daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                minYear: minYear,
                autoApply: true,
                maxDate: moment().startOf("hour"),
                maxYear: parseInt(moment().format("YYYY")) + parseInt({!! $maxNextYear !!}),
                locale: {
                    format: '{!! $format !!}'
                }
            });
        })
    </script>
@endpush
