<div class="card-title">
    <!-- Sort Button -->
    <span id="sortButton" class="btn btn-icon btn-light-twitter mr-3">
        <i class="fa-solid fa-arrow-down-wide-short"></i>
    </span>

    <!-- Modal Structure -->
    <div class="modal fade" id="sortModal" tabindex="-1" aria-labelledby="sortModalLabel" aria-hidden="true">
        <div class="modal-dialog min-w-96">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <span><i class="fa-solid fa-arrow-down-wide-short"></i></span> Sort
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('default.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="grid grid-cols-2">
                        @if (!empty($dataListHeaders))
                            @php
                                $sortList = array_filter($dataListHeaders, function($v, $k) {
                                                return $v["is_sort"] && !empty($v['column']);
                                            }, ARRAY_FILTER_USE_BOTH);
                                $countSortList = count($sortList);
                            @endphp
                            @foreach ($sortList as $index => $header)
                                @if (!empty($header['is_sort']) && !empty($header['column']))
                                    <div @if($index != ($countSortList-1) && $index != ($countSortList-2)) class="mb-5" @endif>
                                        @if($header['title'] == 'Published at' || $header['title'] == 'Created at' || $header['title'] == 'Activity Time')
                                            <div class="text-gray-600 text-base mb-2">{{ $header['title'] }}</div>
                                            <div class="form-check">
                                                <input type="radio"
                                                    @if(request()->get('sort_by') == $header['column'])
                                                        @if(request()->get('order_by') == "asc") checked @endif
                                                    @endif
                                                    class="form-check-input filter-sorting-element text-base"
                                                    data-col="{{ $header['column'] }}"
                                                    data-sort-type="asc"
                                                    value="{{ $header['column'] }}"
                                                    name="filter-sorty-by-column"
                                                    form=""
                                                >
                                                <label class="form-check-label text-base" for="dateAsc">{{ __('ui.ascending') }}</label>
                                            </div>
                                            <div class="form-check mt-3">
                                                <input type="radio"
                                                    @if(request()->get('sort_by') == $header['column'])
                                                        @if(request()->get('order_by') == "desc") checked @endif
                                                    @endif
                                                    class="form-check-input filter-sorting-element"
                                                    data-col="{{ $header['column'] }}"
                                                    data-sort-type="desc"
                                                    value="{{ $header['column'] }}"
                                                    name="filter-sorty-by-column"
                                                    form=""
                                                >
                                                <label class="form-check-label text-base" for="dateDesc">{{ __('ui.descending') }}</label>
                                            </div>
                                        @else
                                            <div class="text-gray-600 text-base mb-2">{{ $header['title'] }}</div>
                                            <div class="form-check">
                                                <input type="radio"
                                                    @if(request()->get('sort_by') == $header['column'])
                                                        @if(request()->get('order_by') == "asc") checked @endif
                                                    @endif
                                                    class="form-check-input filter-sorting-element"
                                                    data-col="{{ $header['column'] }}"
                                                    data-sort-type="asc"
                                                    value="{{ $header['column'] }}"
                                                    name="filter-sorty-by-column"
                                                    form=""
                                                >
                                                <label class="form-check-label text-base" for="nameAsc">A-Z</label>
                                            </div>
                                            <div class="form-check mt-3">
                                                <input type="radio"
                                                    @if(request()->get('sort_by') == $header['column'])
                                                        @if(request()->get('order_by') == "desc") checked @endif
                                                    @endif
                                                    class="form-check-input filter-sorting-element"
                                                    data-col="{{ $header['column'] }}"
                                                    data-sort-type="desc"
                                                    value="{{ $header['column'] }}"
                                                    name="filter-sorty-by-column"
                                                        form=""
                                                >
                                                <label class="form-check-label text-base" for="nameDesc">Z-A</label>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" id="clearSortButton">{{ __('ui.reset') }}</button>
                    <button type="button" class="btn btn-primary" id="applySortButton">Apply Now</button>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function(){
        //Modal box position
        document.getElementById('sortButton').addEventListener('click', function(event) {
            const buttonRect = event.target.getBoundingClientRect();
            const modal = document.getElementById('sortModal');
            const modalDialog = modal.querySelector('.modal-dialog');

            // Position modal near the sort button
            modalDialog.style.position = 'absolute';
            modalDialog.style.top = `${buttonRect.top + window.scrollY + buttonRect.height}px`;
            modalDialog.style.left = `${buttonRect.left + window.scrollX - modalDialog.offsetWidth - 300}px`;

            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        });

        //change value on table-list.blade.php form
        $(".filter-sorting-element").on("click", function(){
            $("input[name='sort_by']").val($(this).attr("data-col"));
            $("input[name='order_by']").val($(this).attr("data-sort-type"));
        })

        //submit table-list.blade.php form
        $("#applySortButton").on("click", function() {
            $("#list-filter-form").submit();
        })

        // Reset button click handler
        document.getElementById('clearSortButton').addEventListener('click', function() {
            // Reset radio buttons by unchecking them
            document.querySelectorAll('#sortModal input[type="radio"]').forEach(function(el) {
                el.checked = false;
            });
            $("input[name='sort_by']").val("");
            $("input[name='order_by']").val("desc");

            // Clear hidden input values
            document.getElementById('order_by').value = '';
            document.getElementById('sort_by').value = '';
        });
    });
</script>
@endpush
