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
                                <span class="btn btn-sm btn-light-primary btn-export-excel d-flex align-items-center" data-url="{{ route('admin.common.export-excel', array_merge(request()->query(), ['modelName' => $modelName, 'source_route' => $routeName])) }}">
                                    <i class="bi bi-box-arrow-in-up"></i>
                                    {{ $exportExcelTitle }}
                                </span>
                            </div>
                            @endif

                            @if ($disableImportExcel)
                                <div class="d-flex justify-content-end mr-3" data-bs-toggle="modal"
                                    data-bs-target="#kt_import_excel_modal" data-kt-customer-table-toolbar="base">
                                    <span class="btn-sm btn btn-light-primary"><i class="bi bi-box-arrow-in-down"></i>{{ $importExcelTitle }}</span>
                                </div>
                            @endif

                            @if ($disableAddNew)
                                @can("create_$permission")
                                <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                                    <a href="{{ route("$routeName.create", $createParam) }}"
                                        class="btn-sm btn btn-light-primary"><i class="fa fa-plus"></i> {{ __('default.add_new') }} </a>
                                </div>
                                @endcan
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
                    <h5 class="modal-title text-white">{{ __('default.import') }}</h5>
                    <div class="btn btn-icon btn-sm ms-2 " data-bs-dismiss="modal" aria-label="{{ __('default.close') }}">
                        <i class="bi bi-x-lg text-white hover:!text-slate-600"></i>
                    </div>
                </div>

                <div class="modal-body">
                    <div>
                        <p class="text-md text-slate-600 p-0 mb-5">{{ __('default.choose_a_csv_file_from_your_computer') }}</p>

                        <input name="import_file" class="import_file" type="file" accept=".csv, .xls, .xlsx"
                            class="text-md text-slate-600 p-0 mb-5">

                        <p class="text-sm text-slate-600 p-0">{{ __('default.maxinum_file') }}: 2 MB</p>

                        <p class="text-md mt-4">{{ __('default.if_you_dont_have_a_template_please_download_it_from_here') }} <a href="{{ route('admin.common.download-import-sample-excel', ['modelName' => $modelName]) }}" class="text-primary">{{ __('default.here') }}</a>.</p>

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
                            data-model="{{ $modelName }}">{{ __('default.import') }}</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button>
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

                        $.ajax({
                            url: "{{ route('admin.common.import-excel', $modelName) }}",
                            type: 'post',
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            success: function(response) {
                                Swal.hideLoading();
                                Swal.fire({
                                    title: "Import Successful",
                                    text: response.message,
                                    icon: "success",
                                    buttonsStyling: false,
                                    showCancelButton: false,
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                        cancelButton: 'btn btn-danger'
                                    }
                                }).then(() => {
                                    location.reload()
                                })
                            },
                            error: function(xhr) {
                                Swal.hideLoading();

                                Swal.fire({
                                    title: "Import Failed",
                                    text: xhr.responseJSON.message,
                                    icon: "error",
                                    buttonsStyling: false,
                                    showCancelButton: false,
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                        cancelButton: 'btn btn-danger'
                                    }
                                })
                            }
                        });
                    },
                })

            })

            $('.btn-export-excel').on('click', function() {
                let url = $(this).attr('data-url');


                let selectedItems = [];

                $('.list-check-input:checked').each(function() {
                    selectedItems.push($(this).val());
                });

                const exportUrl = new URL(url, window.location.origin);

                if(selectedItems.length != 0) {
                    selectedItems.forEach(id => {
                        exportUrl.searchParams.append('ids[]', id);
                    });
                }

                Swal.fire({
                    title: "{{ __('default.processing_export') }}",
                    html: "{{ __('default.please_wait_while_we_prepare_your_file') }}",
                    didOpen: () => {
                        Swal.showLoading();

                        $.ajax({
                            url: exportUrl,
                            type: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {

                                console.log(response, 'response');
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
                                        "{{ __('default.export_successfully') }}" :
                                        "{{ __('default.export_failed') }}",
                                    text: response.status ?
                                        "{{ __('default.you_excel_file_has_been_exported_successfully') }}" :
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
                                console.log(xhr, 'xhr');
                                Swal.close();
                                Swal.fire({
                                    title: "{{ __('default.export_failed') }}",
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
