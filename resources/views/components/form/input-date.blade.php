<div class="{{ $className }}">
    <div class="form-group">
        @if($inputTitle)
        <label class="col-form-label @if($isRequired) required @endif fw-bold fs-6">{{ $inputTitle }}</label>
        @endif
        <div class="fv-row fv-plugins-icon-container">

            <input class="form-control form-control-solid form-input-date-component" name="{{ $inputName }}"
                value="{{ old($inputName) ?? ($inputValue ? $inputValue->format($phpFormat) : '') }}"
                placeholder="{{ __('ui.select_date') }}" id="" @if($isRequired) required @endif />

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
        $(document).ready(function () {
            let minYear = '{!! $minYear !!}' == '' ? new Date().getFullYear() : parseInt({!! $minYear !!});

            $(".form-input-date-component").daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                autoUpdateInput: false,
                // minYear: minYear,
                autoApply: true,
                maxDate: @if ($allowFuture) false @else moment().startOf("hour") @endif,
                maxYear: parseInt(moment().format("YYYY")) + parseInt({!! $maxNextYear !!}),
                locale: {
                    format: '{!! $format !!}'
                }
            });

            $('.form-input-date-component').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('{!! $format !!}'));
            });

            $('.form-input-date-component').on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });
        })
    </script>
@endpush
