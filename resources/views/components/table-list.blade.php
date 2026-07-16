@php
    $route = explode('.', \Request::route()->getName());
    $typeOfRoute = end($route);
    $sortBy = request()->get('sort_by');
    $orderBy = request()->get('order_by');
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <form method="get" action="{{ route("$routeName.index") }}" id="list-filter-form">

                <input type="hidden" name="page" value="{{ request()->get('page') }}">
                <input type="hidden" name="order_by" value="{{ request()->get('order_by') }}">
                <input type="hidden" name="per_page" value="{{ request()->get('per_page') }}">
                <input type="hidden" name="sort_by" value="{{ request()->get('sort_by') }}">

                @if (isset($cardHeader) && !$cardHeader->isEmpty())
                    {{ $cardHeader }}
                @else
                    <div class="card-header border-0 pt-6 pb-6">
                        <div class="card-title">
                            <h3>{{ $title }}</h3>
                        </div>
                        <div class="card-toolbar">

                            {{-- custom buttons --}}
                            {{ isset($customButton) ? $customButton : '' }}

                            @if ($disableExportExcel)
                            <div class="d-flex justify-content-end me-3 align-items-center gap-2">
                                <span class="btn btn-sm btn-primary btn-export-excel d-flex align-items-center gap-2"
                                    data-url="{{ route('admin.common.export-excel', array_merge(request()->query(), ['modelName' => $modelName])) }}">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.25768 6.42508L9.16602 4.50841V12.5001C9.16602 12.7211 9.25381 12.9331 9.41009 13.0893C9.56637 13.2456 9.77833 13.3334 9.99935 13.3334C10.2204 13.3334 10.4323 13.2456 10.5886 13.0893C10.7449 12.9331 10.8327 12.7211 10.8327 12.5001V4.50841L12.741 6.42508C12.8185 6.50318 12.9107 6.56518 13.0122 6.60749C13.1138 6.64979 13.2227 6.67158 13.3327 6.67158C13.4427 6.67158 13.5516 6.64979 13.6532 6.60749C13.7547 6.56518 13.8469 6.50318 13.9243 6.42508C14.0025 6.34761 14.0645 6.25544 14.1068 6.15389C14.1491 6.05234 14.1708 5.94342 14.1708 5.83341C14.1708 5.7234 14.1491 5.61448 14.1068 5.51293C14.0645 5.41138 14.0025 5.31921 13.9243 5.24174L10.591 1.90841C10.5118 1.83254 10.4183 1.77307 10.316 1.73341C10.1131 1.65006 9.88557 1.65006 9.68268 1.73341C9.58039 1.77307 9.48694 1.83254 9.40768 1.90841L6.07435 5.24174C5.99665 5.31944 5.93502 5.41168 5.89297 5.5132C5.85092 5.61472 5.82927 5.72353 5.82927 5.83341C5.82927 5.94329 5.85092 6.0521 5.89297 6.15362C5.93502 6.25514 5.99665 6.34738 6.07435 6.42508C6.15205 6.50278 6.24429 6.56441 6.34581 6.60646C6.44733 6.64851 6.55613 6.67015 6.66602 6.67015C6.7759 6.67015 6.88471 6.64851 6.98622 6.60646C7.08774 6.56441 7.17998 6.50278 7.25768 6.42508ZM17.4993 11.6667C17.2783 11.6667 17.0664 11.7545 16.9101 11.9108C16.7538 12.0671 16.666 12.2791 16.666 12.5001V15.8334C16.666 16.0544 16.5782 16.2664 16.4219 16.4227C16.2657 16.5789 16.0537 16.6667 15.8327 16.6667H4.16602C3.945 16.6667 3.73304 16.5789 3.57676 16.4227C3.42048 16.2664 3.33268 16.0544 3.33268 15.8334V12.5001C3.33268 12.2791 3.24488 12.0671 3.0886 11.9108C2.93232 11.7545 2.72036 11.6667 2.49935 11.6667C2.27834 11.6667 2.06637 11.7545 1.91009 11.9108C1.75381 12.0671 1.66602 12.2791 1.66602 12.5001V15.8334C1.66602 16.4965 1.92941 17.1323 2.39825 17.6012C2.86709 18.07 3.50297 18.3334 4.16602 18.3334H15.8327C16.4957 18.3334 17.1316 18.07 17.6004 17.6012C18.0693 17.1323 18.3327 16.4965 18.3327 15.8334V12.5001C18.3327 12.2791 18.2449 12.0671 18.0886 11.9108C17.9323 11.7545 17.7204 11.6667 17.4993 11.6667Z" fill="white"/>
                                    </svg>
                                    {{ $exportExcelTitle }}
                                </span>
                            </div>
                            @endif

                            @if ($disableImportExcel)
                                <div class="d-flex justify-content-end mr-3" data-bs-toggle="modal"
                                    data-bs-target="#kt_import_excel_modal" data-kt-customer-table-toolbar="base">
                                    <span class="btn-sm btn btn-primary"><i
                                            class="bi bi-box-arrow-in-down"></i>{{ $importExcelTitle }}</span>
                                </div>
                            @endif

                            @if ($disableAddNew)
                                {{-- @can("create_$permission") --}}
                                <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                                    <a href="{{ route("$routeName.create", $createParam) }}"
                                        class="btn-sm btn btn-primary"><i class="fa fa-plus"></i> {{ __('default.add_new') }} </a>
                                </div>
                                {{-- @endcan --}}
                            @endif
                        </div>
                    </div>
                @endif

                {{-- filters --}}
                <div class="card-header border-0 @if (!$disableSearch && $isDisableBulkActions) !min-h-0 @endif flex flex-wrap gap-4 items-center overflow-x-auto whitespace-nowrap">

                    <div class="flex justify-center items-center flex-nowrap">
                        <div class="flex items-center flex-nowrap">
                            <i class="bi bi-search fs-2 mr-3"></i>
                            <input type="text" class="form-control" autocomplete="false"
                                placeholder="{{ __('default.search_by_keyword') }}" name="search" value="{{ request()->search }}"
                                id="search_input"
                                style="border-top-right-radius: .625rem !important; border-bottom-right-radius: .625rem !important; min-width: 300px;" />
                        </div>

                        {{ $customFilters ?? '' }}
                    </div>


                    <div class="flex">
                        {{-- @if ($disableDateFilter || $disableFilterStatus || $disableSearch)
                            <x-table.filter :$searchableColumns :disableDateFilter="$disableDateFilter" :statuses="$statuses" :disableFilterStatus="$disableFilterStatus" />

                            <x-table.sorting :disableDateFilter="$disableDateFilter" :data-list-headers="$listHeaders" :route-name-link="$routeName" />
                        @endif --}}

                        {{-- bulk actions --}}
                        @if (!$isDisableBulkActions)
                            <div class="card-title filter-style">
                                <div class="filter-section">
                                    <div class="card-toolbar">
                                        <div class="d-flex justify-content-center min-w-150px">
                                            <select id="bulk_actions_select" class="form-select form-select-solid"
                                                data-control="select2" data-placeholder="Select an option"
                                                data-hide-search="true">
                                                <option disabled selected>{{ __('default.bulk_actions') }}</option>
                                                <option data-message="{{ __('default.delete_all') }}" value="delete_all">
                                                    {{ __('default.delete_all') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        {{-- bulk actions --}}

                        @if ($typeOfRoute == 'index')
                            <x-table-display />
                        @endif
                    </div>


                </div>
                {{-- filters --}}
            </form>

            @if (!$isDisableBulkActions)
                <form action="{{ route('admin.common.bulk-actions') }}" method="POST" id="bulk_action_forms">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="model_name" value="{{ $modelName }}">
                    @foreach ($relations as $relation)
                        <input type="hidden" name="relations[]" value="{{ $relation }}">
                    @endforeach
                </form>
            @endif

            <div class="card-body pt-0 dataTables_wrapper dt-bootstrap4 no-footer">

                @if (!$isDisableBulkActions)
                    <div class="flex flex-row justify-between py-3 border-b-2 border-dashed border-b-gray-100 hidden"
                        id="record_select_div">
                        <div>
                            <span class="text-md font-medium text-gray-500" id="total-record-count-text"></span>
                        </div>
                        <div>
                            <button type="button" class="text-md font-medium text-blue-500 mr-3"
                                data-kt-indicator="off" id="select_all_click">
                                <span class="indicator-progress">
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                                <span class="select_all_text ml-3 underline">{{ __('default.select_all') }} {{ $list->total() }}</span>
                            </button>

                            <button type="button" class="text-md font-medium underline text-red-500"
                                id="deselect_all_click">
                                {{ __('default.deselect_all') }}
                            </button>
                        </div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-row-bordered gy-7 gs-7">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">

                                    <th data-col="id" class="w-3">
                                        @if (!$isDisableBulkActions)
                                        <div class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input list-check-all" id="list-check-all"
                                                type="checkbox" value="" />
                                                <span class="ml-4">#</span>
                                        </div>
                                        @else
                                            <span class="">#</span>
                                        @endif
                                    </th>

                                {{-- <th data-col="id" class="w-3">
                                    @if ($isDisableBulkActions)
                                        #
                                    @else
                                        <div class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input list-check-all" id="list-check-all"
                                                type="checkbox" value="" />
                                            <span class="ml-4">#</span>
                                        </div>
                                    @endif
                                </th> --}}
                                @foreach ($listHeaders as $item)
                                    @php
                                        $thClass = '';
                                        if ($item['is_sort']) {
                                            $thClass .= 'th-sort cursor-pointer sorting';
                                            if ($sortBy == $item['column']) {
                                                if ($orderBy == 'desc') {
                                                    $thClass .= ' sorting_desc';
                                                } else {
                                                    $thClass .= ' sorting_asc';
                                                }
                                            }
                                        }
                                    @endphp
                                    <th @if ($item['is_sort']) data-col="{{ $item['column'] }}" @endif
                                        class="text-uppercase min-w-200px text-truncate {{ $trStyle }} {{ $thClass }} @if (isset($item['permission'])) @cannot($item['permission']) hidden @endcan @endif {{-- check permission for activate column --}}
                                        ">
                                        <div class="flex justify-between items-center">
                                            <span>{{ $item['title'] }}</span>

                                            <div class="flex flex-col">
                                                @if($item['is_sort'])
                                                    @if ($sortBy == $item['column'])
                                                        @if ($orderBy == 'asc')
                                                            <i class="bi bi-caret-up-fill fs-10"></i>
                                                            <i class="bi bi-caret-down fs-10"></i>
                                                        @else
                                                            <i class="bi bi-caret-up fs-10"></i>
                                                            <i class="bi bi-caret-down-fill fs-10"></i>
                                                        @endif
                                                    @else
                                                        <i class="bi bi-caret-up fs-10"></i>
                                                        <i class="bi bi-caret-down fs-10"></i>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>

                                    </th>
                                @endforeach
                                @if ($disableAction)
                                    <th class="text-end min-w-[120px] sorting_disabled action-td">{{ __('default.action') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600">
                            {{ $tbody }}
                        </tbody>
                    </table>
                </div>
                <div class="row my-3">
                    <div
                        class="col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start">
                        @if ($typeOfRoute == 'index')
                            <span class='text-gray-500 text-sm'>{{ __('default.diplaying_items_from') }} {{ $list->currentPage() }} {{ __('default.to') }} {{ $list->perPage() }} {{ __('default.of') }} {{ $list->total() }} {{ __('default.items') }}.</span>
                        @endif
                    </div>
                    <div
                        class="col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end">
                        <div class="pagination-wrapper"> {!! $list->links('pagination::bootstrap-4')->render() !!}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="kt_import_excel_modal">
        <div class="modal-dialog" style="margin: 13rem auto;">
            <div class="modal-content">
                <div class="modal-header bg-primary !p-4">
                    <h5 class="modal-title text-white">Import</h5>
                    <div class="btn btn-icon btn-sm ms-2 " data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg text-white hover:!text-slate-600"></i>
                    </div>
                </div>

                <div class="modal-body">
                    <div>
                        <p class="text-md text-slate-600 p-0 mb-5">Choose a CSV file from your computer.</p>

                        <input name="import_file" class="import_file" type="file" accept=".csv, .xls, .xlsx"
                            class="text-md text-slate-600 p-0 mb-5">

                        <p class="text-sm text-slate-600 p-0">Maximum size: 2 MB</p>

                        {{-- <div class="mt-7">
                            <p class="text-md text-slate-800 p-0 mb-5">Update existing data</p>

                            <div class="form-check form-check-custom form-check-solid form-check-sm !items-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexRadioLg" />
                                <label class="form-check-label text-md text-slate-600" for="flexRadioLg">
                                    Existing data that matched will be updated. Data that do not exist will be skipped.
                                </label>
                            </div>

                        </div> --}}

                    </div>

                    <div class="mt-9">
                        <button type="button" class="btn btn-primary mr-2 btn-import-excel"
                            data-model="{{ $modelName }}">Import</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
    <script>
        $(document).ready(function() {

            $('.th-sort').on('click', function(e) {
                $('input[name="sort_by"]').val($(this).attr('data-col'));

                let order_by = $('input[name="order_by"]').val();
                order_by = order_by == 'desc' ? 'asc' : 'desc';
                $('input[name="order_by"]').val(order_by);

                $('#list-filter-form').submit();
            })

            //per page change
            $('#per_page').on('change', function(e) {
                $('input[name="per_page"]').val(e.target.value);
                $('input[name="page"]').val(1);
                $('#list-filter-form').submit();
            })
            let recordCount = 0;

            //bulk actions
            $('.list-check-all').on('change', function() {
                if ($(this).is(':checked')) {
                    $(".list-check-input").prop('checked', true)
                    recordCount = $('.list-check-input').length
                    writeRecordSelect(recordCount)
                } else {
                    $(".list-check-input").prop('checked', false)
                    recordCount = 0;
                    writeRecordSelect(0)
                }
            })

            $('.list-check-input').on('change', function() {
                if ($(this).is(':checked')) {
                    recordCount++;
                } else {
                    recordCount--;
                }
                writeRecordSelect(recordCount)
            })

            function writeRecordSelect(count) {
                if (count == 0) {
                    $('#record_select_div').addClass('hidden')
                } else {
                    $('#record_select_div').removeClass('hidden')
                }
                let text = `${count} ${count == 1 ? 'record' : 'records'}  select`
                $("#total-record-count-text").text(text)
            }

            $('#select_all_click').on('click', function() {

                //add loading
                $(this).attr('data-kt-indicator', 'on');
                $(this).attr("disabled", true);

                let modelName = "{!! $modelName !!}"
                let url = '{!! route('admin.common.get-ids', ['modelName' => $modelName]) !!}';

                $.ajax({
                    type: 'get',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response['status'] == true && response['data']) {
                            let ids = response['data'];

                            ids.forEach(function(item) {
                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'id[]',
                                    value: item['id']
                                }).addClass('bulk-action-ids').appendTo(
                                    '#bulk_action_forms');
                            });

                            $(".list-check-all").prop('checked', true)
                            $(".list-check-input").prop('checked', true)
                            recordCount = ids.length;
                            writeRecordSelect(ids.length);

                        }
                    }
                })

                //remove loading
                setTimeout(() => {
                    $(this).attr('data-kt-indicator', 'off');
                    $(this).attr("disabled", false);
                }, 1000);

            })

            $('#deselect_all_click').on('click', function() {
                $(".list-check-all").prop('checked', false);
                $(".list-check-input").prop('checked', false);
                $('.bulk-action-ids').remove();
                recordCount = 0;
                writeRecordSelect(0);
            })

            $('#bulk_actions_select').on('change', function() {

                var element = $(this).find('option:selected');
                var message = element.attr("data-message");

                //check if have any checked
                if ($('.list-check-input:checked').length == 0) {
                    Swal.fire({
                        title: "Oops...",
                        text: "Please select at least one item to perform this action.",
                        icon: "error",
                        buttonsStyling: false,
                        showCancelButton: false,
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: 'btn btn-danger'
                        }
                    }).then(() => {
                        location.reload()
                    })
                } else {
                    Swal.fire({
                            html: message,
                            icon: "question",
                            buttonsStyling: false,
                            showCancelButton: true,
                            confirmButtonText: "Yes",
                            cancelButtonText: 'Cancel',
                            customClass: {
                                confirmButton: "btn btn-primary",
                                cancelButton: 'btn btn-danger'
                            }
                        })
                        .then((result) => {
                            if (result.isConfirmed) {
                                if ($(this).val() == "delete_all") {
                                    let selectedItems = [];

                                    $('.list-check-input:checked').each(function() {
                                        selectedItems.push($(this).val());
                                    });

                                    //add bulk actions ids
                                    selectedItems.forEach(function(item) {
                                        $('<input>').attr({
                                            type: 'hidden',
                                            name: 'id[]',
                                            value: item
                                        }).appendTo('#bulk_action_forms');
                                    });

                                    //add bulk actions type
                                    $('<input>').attr({
                                        type: 'hidden',
                                        name: 'type',
                                        value: "delete_all"
                                    }).appendTo('#bulk_action_forms');

                                    //form submit
                                    $('#bulk_action_forms').submit();
                                }

                            } else {
                                location.reload(true);
                            }
                        })
                }
            })

            $('.btn-import-excel').on('click', function() {

                let formData = new FormData();
                let file = $('.import_file')[0].files[0];

                formData.append('file', file);


                Swal.fire({
                    title: "Processing Import!",
                    html: "Your file is being uploaded and processed. Please hold on.",
                    didOpen: () => {
                        Swal.showLoading();

                        // $.ajax({
                        //     url: "{{ route('admin.common.import-excel', $modelName) }}",
                        //     type: 'post',
                        //     data: formData,
                        //     processData: false,
                        //     contentType: false,
                        //     headers: {
                        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        //             'content')
                        //     },
                        //     success: function(response) {
                        //         Swal.hideLoading();
                        //         Swal.fire({
                        //             title: "Import Successful",
                        //             text: response.message,
                        //             icon: "success",
                        //             buttonsStyling: false,
                        //             showCancelButton: false,
                        //             customClass: {
                        //                 confirmButton: "btn btn-primary",
                        //                 cancelButton: 'btn btn-danger'
                        //             }
                        //         }).then(() => {
                        //             location.reload()
                        //         })
                        //     },
                        //     error: function(xhr) {
                        //         Swal.hideLoading();

                        //         Swal.fire({
                        //             title: "Import Failed",
                        //             text: xhr.responseJSON.message,
                        //             icon: "error",
                        //             buttonsStyling: false,
                        //             showCancelButton: false,
                        //             customClass: {
                        //                 confirmButton: "btn btn-primary",
                        //                 cancelButton: 'btn btn-danger'
                        //             }
                        //         })
                        //     }
                        // });
                    },
                })

            })

            $('.btn-export-excel').on('click', function() {
                let url = $(this).attr('data-url');

                Swal.fire({
                    title: "Processing Export!",
                    html: "Please wait while we prepare your file.",
                    didOpen: () => {
                        Swal.showLoading();

                        $.ajax({
                            url: url,
                            type: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            success: function(response) {
                                Swal.close();

                                if (response && response.file_path) {

                                    var link = document.createElement('a');
                                    link.href = response.file_path;
                                    var customFileName = response.filename ||
                                        'default_filename.xls';
                                    link.download = customFileName;
                                    document.body.appendChild(link);
                                    link.click();
                                    document.body.removeChild(link);

                                }

                                Swal.fire({
                                    title: response.status ?
                                        "Export Successful!" :
                                        "Export Failed!",
                                    text: response.status ?
                                        "Your Excel file has been successfully exported." :
                                        response.message,
                                    icon: response.status ? "success" :
                                        "error",
                                    buttonsStyling: false,
                                    showCancelButton: false,
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                    }
                                })
                            },
                            error: function(xhr) {
                                Swal.close();
                                Swal.fire({
                                    title: "Export Failed!",
                                    text: xhr.responseJSON.message,
                                    icon: "error",
                                    buttonsStyling: false,
                                    showCancelButton: false,
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                    }
                                })
                            }
                        });
                    },
                })
            })

            //search submit
            $(document).on('keydown', '#search_input', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    resetPage();
                    $('#list-filter-form').submit();
                }
            });

            //custom filters select change
            $('.custom-filter-select').on('change', function(e) {
                e.preventDefault();
                resetPage();
                $('#list-filter-form').submit();
            });

            // Reset page to 1
            function resetPage() {
                let $form = $('#list-filter-form');
                let $pageInput = $form.find('input[name="page"]');

                if ($pageInput.length) {
                    $pageInput.val(1);
                } else {
                    $form.append('<input type="hidden" name="page" value="1">');
                }
            }

        });
    </script>
@endpush

@push('style')
    <style>
        .table-list-tr {
            border: 1px solid #DADADA !important;
            background: #F5F8FA !important;
        }

        th.action-td,
        td.action-td {
            position: sticky;
            right: 0px;
            background-color: white;
            min-width: 120px !important;
        }

        th {
            color: #B5B5C3 !important;
            font-size: 12px !important;
        }

        td {
            color: #464E5F !important;
            font-size: 14px !important;
            font-weight: 400 !important;
        }

        .th-color {
            color: #B5B5C3 !important;
        }

        .fs-10 {
            font-size: 7px !important;
        }
    </style>
@endpush
