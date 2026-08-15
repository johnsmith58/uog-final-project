<div class="card-title">
    <!-- Filter Button -->
    <span id="filterButton" class="btn btn-icon btn-light-twitter mr-3"><i class="fa-solid fa-filter"></i></span>

    <!-- Modal Structure -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog  min-w-96">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel"><span><i class="fa-solid fa-filter"></i></span> Filter
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('default.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        @if ($disableDateFilter)
                            <div class="text-gray-600 text-base">
                                Date Range
                            </div>
                            <div>
                                <x-form.date-filter :from-date="request()->get('from_date')" :to-date="request()->get('to_date')" :class-name="'d-flex align-items-center position-relative my-1'" />
                            </div>
                        @endif
                    </div>
                    <div class="mb-5">
                        <div class="text-gray-600 text-base">
                            Keyword Search
                        </div>
                        <div>
                            <input id="search" type="text" name="keyword" value="{{ request()->get('keyword') }}"
                                class="form-control form-control-solid w-full" placeholder="Search...">
                        </div>
                    </div>
                    <div>
                        @if ($disableFilterStatus)
                            <div class="text-gray-600 text-base">
                                Status filter
                            </div>
                            <div>
                                <x-form.status-filter :filter-name="'status'" :selected-status="request()->get('status')" :statuses="$statuses"
                                    :class-name="'filter-style w-full'" />
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="resetDateRangeButton">{{ __('room_owners.clear') }}</button>
                    <button type="button" class="btn btn-primary">Apply</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            document.getElementById('filterButton').addEventListener('click', function(event) {
                // Get the position of the button
                const buttonRect = event.target.getBoundingClientRect();

                // Get the modal dialog element
                const modal = document.getElementById('filterModal');
                const modalDialog = modal.querySelector('.modal-dialog');

                // Position the modal near the button
                modalDialog.style.position = 'absolute';
                modalDialog.style.top =
                `${buttonRect.top + window.scrollY + buttonRect.height}px`; // Position it below the button
                modalDialog.style.left =
                    `${buttonRect.left + window.scrollX - modalDialog.offsetWidth - 500}px`;


                // Show the modal
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            });

            // Apply filters when clicking the "Apply Filters" button
            $('#filterModal .btn-primary').on('click', function() {
                $('#list-filter-form').submit();
            });

            // Reset Date Range
            $('#resetDateRangeButton').on('click', function() {
                $('#list-filter-form input[name="keyword"]').val('');
                $('#list-filter-form input[name="from_date"]').val('');
                $('#list-filter-form input[name="to_date"]').val('');
                $('#list-filter-form select[name="status"]').val('');

                // $('#list-filter-form').submit();
            });
        })
    </script>
@endpush
