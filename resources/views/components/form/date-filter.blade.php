<div class="{{ $className }}">
    <div class="input-group">
        <span class="input-group-text">From</span>
        <input type="text" placeholder="From Date" autocomplete="off" name="from_date" value="{{ $fromDate }}" class="form-control date-filter-input" />
    </div>
    <div class="input-group ms-2">
        <span class="input-group-text">{{ __('default.to') }}</span>
        <input type="text" name="to_date" placeholder="To Date" autocomplete="off" value="{{ $toDate }}" class="form-control date-filter-input to-date-filter-input" />
    </div>
</div>
@push('scripts')
    <script>
        $(".date-filter-input").daterangepicker({
            autoUpdateInput: false,
            singleDatePicker: true,
            showDropdowns: true,
            maxYear: moment().format("YYYY"),
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY'
            }
        });

        $('.to-date-filter-input').daterangepicker({
            autoUpdateInput: false,
            singleDatePicker: true,
            showDropdowns: true,
            maxYear: moment().format("YYYY"),
            autoApply: true,
            maxDate: moment(),
            locale: {
                format: 'DD/MM/YYYY'
            }
        });

        $('.date-filter-input').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY'));
            $('input[name="from_date"]').trigger('change')
        });
    </script>
@endpush
