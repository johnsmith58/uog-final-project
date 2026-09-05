<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <base href="">
    <title>{{ env('APP_NAME') }} | @yield('title')</title>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" href="{{ asset('backend/media/logos/new/favicon.ico') }}" />
    <!--begin::Fonts-->
    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Page Vendor Stylesheets(used by this page)-->
    <link id="theme-fullcalendar-stylesheet" href="{{ asset('backend/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Page Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link id="theme-plugins-stylesheet" href="{{ asset('backend/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link id="theme-metronic-stylesheet" href="{{ asset('backend/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <link id="theme-vis-timeline-stylesheet" href="{{ asset('backend/plugins/custom/vis-timeline/vis-timeline.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    {{--
    <link rel="stylesheet" href="{{ asset('backend/css/dataTables.bootstrap5.min.css') }}"> --}}
    <link href="{{ asset('backend/css/quill.snow.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/css/github.min.css') }}" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/mdbassit/Coloris@latest/dist/coloris.min.css" />
    <script src="{{ asset('backend/js/jquery-3.1.1.min.js') }}"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <!--end::Global Stylesheets Bundle-->
    @stack('style')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link id="theme-datatables-stylesheet" href="{{ asset('backend/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <script>
        (() => {
            const theme = localStorage.getItem('dashboard-theme') || 'light';
            const isDark = theme === 'dark';
            document.documentElement.classList.toggle('dark-mode', isDark);

            if (!isDark) {
                return;
            }

            const darkStylesheets = [
                'theme-fullcalendar-stylesheet',
                'theme-plugins-stylesheet',
                'theme-metronic-stylesheet',
                'theme-vis-timeline-stylesheet',
                'theme-datatables-stylesheet',
            ];

            darkStylesheets.forEach((id) => {
                const stylesheet = document.getElementById(id);

                if (stylesheet) {
                    stylesheet.href = stylesheet.href.replace('.bundle.css', '.dark.bundle.css');
                }
            });
        })();
    </script>
    <script src="{{ asset('backend/plugins/custom/datatables/datatables.bundle.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    html::-webkit-scrollbar,
body::-webkit-scrollbar {
    display: none;
}

    .nav-tabs {
        background: white;
        padding: 10px;
        border-radius: 10px;
    }

    .nav-tabs .nav-item {
        margin: 3px;
        /* border: 1px solid black; */
    }

    .nav-line-tabs .nav-item .nav-link {
        padding: 10px 22px;
        margin: 0;
        font-size: 12px;
    }

    .nav-line-tabs .nav-item .nav-link.active,
    .nav-line-tabs .nav-item .nav-link:hover {
        color: white !important;
        border-radius: 10px;
        background-color: #049df4 !important;
        /* color: white !important;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        background-color: #049df4 !important; */
    }

    .sticky-sidebar {
        background: white;
    }

    /* file list Styles */
    .custom-upload-container label {
        font-weight: 500;
        padding: 12px;
        font-size: 1rem;
        border-radius: 8px;
        cursor: pointer;
    }

    .files-list li {
        background: #eff5ff;
        color: #025bee;
        border: none;
        border-radius: 4px;
        padding: 10px 14px;
        margin-bottom: 8px;
    }

    /* Hide number input spinners for all browsers */
    input[type=number].no-spinner::-webkit-inner-spin-button,
    input[type=number].no-spinner::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number].no-spinner {
        -moz-appearance: textfield;
        /* Firefox */
    }
</style>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed"
    style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">
    <script>
        document.body.classList.toggle('dark-mode', document.documentElement.classList.contains('dark-mode'));
    </script>
    <!--begin::Main-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Page-->
        <div class="page d-flex flex-row flex-column-fluid">
            <!--begin::Aside-->
            @include('layouts.sidebar')
            <!--end::Aside-->
            <!--begin::Wrapper-->
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <!--begin::Header-->
                @include('layouts.header')
                <!--end::Header-->
                <!--begin::Content-->
                <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                    {{-- <div class="toolbar" id="kt_toolbar">
                        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                            <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                                data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                                class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">@yield('breadcrumb')
                                </h1>
                                <span class="h-20px border-gray-300 border-start mx-4"></span>
                                <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                                    <li class="breadcrumb-item text-muted">
                                        @yield('breadcrumb-info')
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div> --}}
                    <div class="post flex-column-fluid" id="kt_post">

                        <div class="container">
                            {{-- <x-flash-common-errors /> --}}
                            <x-flash-message />
                        </div>

                        @yield('content')
                    </div>
                </div>

                <!--end::Content-->
                <!--begin::Footer-->
                @include('layouts.footer')
                <!--end::Footer-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::Root-->
    <!--end::Main-->
    <!--begin::Scrolltop-->
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
        <span class="svg-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)"
                    fill="currentColor" />
                <path
                    d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z"
                    fill="currentColor" />
            </svg>
        </span>
        <!--end::Svg Icon-->
    </div>
    <!--end::Scrolltop-->
    <!--begin::Javascript-->
    {{--
    <script src="{{ asset('backend/js/table/scripts.bundle.js') }}"></script>
    <script src="{{ asset('backend/js/table/table.js') }}"></script>
    <script src="{{ asset('backend/js/table/datatables.bundle.js') }}"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js"
        integrity="sha512-u3fPA7V8qQmhBPNT5quvaXVa1mnnLSXUep5PS1qo5NRzHwG19aHmNJnj1Q8hpA/nBWZtZD4r4AX6YOt5ynLN2g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('backend/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('backend/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('backend/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
    <script src="{{ asset('backend/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('backend/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('backend/js/custom/widgets.js') }}"></script>
    <script src="{{ asset('backend/js/custom/apps/customers/list/list.js') }}"></script>
    <script src="{{ asset('backend/js/stand-alone-button.js') }}"></script>

    <!--begin::Page Custom Javascript(used by this page)-->
    <script type="module" src="{{ asset('backend/js/widgets.bundle.js') }}"></script>
    <script src="{{ asset('backend/js/custom/widgets.js') }}"></script>
    <script src="{{ asset('backend/js/custom/apps/chat/chat.js') }}"></script>
    <script src="{{ asset('backend/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
    <script src="{{ asset('backend/js/custom/utilities/modals/create-app.js') }}"></script>
    <script src="{{ asset('backend/js/custom/utilities/modals/users-search.js') }}"></script>
    <script src="{{ asset('backend/plugins/custom/vis-timeline/vis-timeline.bundle.js') }}"></script>
    <script src="{{ asset('backend/js/quill.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('backend/js/quill@1.3.7/quill.js') }}"></script>
    <script src="{{ asset('backend/js/quill-html-edit-button@2.2.7/quill.htmlEditButton.min.js') }}"></script>
    {{--
    <script src="{{ asset('backend/js/highlight.min.js') }}"></script> --}}
    <script src="{{ asset('backend/js/2.0.0-dev.4-quill.min.js') }}"></script>
    {{--
    <script src="{{ asset('backend/js/quilleditor.js') }}"></script> --}}
    <script src="{{ asset('backend/plugins/custom/tinymce/tinymce.bundle.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/gh/mdbassit/Coloris@latest/dist/coloris.min.js"></script>
    <script>
        (() => {
            const storageKey = 'dashboard-theme';
            const stylesheetIds = [
                'theme-fullcalendar-stylesheet',
                'theme-plugins-stylesheet',
                'theme-metronic-stylesheet',
                'theme-vis-timeline-stylesheet',
                'theme-datatables-stylesheet',
            ];

            const applyTheme = (theme) => {
                const isDark = theme === 'dark';

                document.documentElement.classList.toggle('dark-mode', isDark);
                document.body.classList.toggle('dark-mode', isDark);

                stylesheetIds.forEach((id) => {
                    const stylesheet = document.getElementById(id);

                    if (!stylesheet) {
                        return;
                    }

                    const lightHref = stylesheet.href.replace('.dark.bundle.css', '.bundle.css');
                    stylesheet.href = isDark
                        ? lightHref.replace('.bundle.css', '.dark.bundle.css')
                        : lightHref;
                });

                document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
                    toggle.setAttribute('aria-pressed', String(isDark));
                    toggle.querySelector('[data-theme-label]').textContent = isDark ? 'Dark mode' : 'Light mode';
                    toggle.querySelector('[data-theme-icon]').className = isDark
                        ? 'bi bi-moon-stars-fill fs-4 me-3'
                        : 'bi bi-sun-fill fs-4 me-3';
                });
            };

            applyTheme(localStorage.getItem(storageKey) || 'light');

            document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
                toggle.addEventListener('click', () => {
                    const theme = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
                    localStorage.setItem(storageKey, theme);
                    applyTheme(theme);
                });
            });
        })();
    </script>
    <script>
        $('.show_confirm_delete').click(function (e) {
            e.preventDefault();
            let form = $(this).parent();
            Swal.fire({
                html: `Are you sure you want to delete?`,
                icon: "warning",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Delete",
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: 'btn btn-danger'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    </script>
    <script>
        function statusChange(id, url, status) {
            console.log(status, 'status')
            Swal.fire({
                html: `Want to ${status == '1' ? 'disable' : 'enable'}?`,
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
                        $.ajax({
                            type: 'post',
                            url: url,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: id
                            },
                            success: function (response) {
                                console.log(response, 'response')
                                if (response.status == true) {

                                    toastr.success('You have successfully changed Status');

                                    if (id) {
                                        let message = response.model_status == undefined ? (response
                                            .is_active ? 'UNLOCK' : 'LOCK') : (response.model_status ==
                                                'publish' ? 'PUBLISH' : 'UNPUBLISH');
                                        if (response.model_status == 'publish' || response.is_active) {
                                            $('#status-' + id).html(
                                                `<span class="badge badge-success" style="padding:5px 8px;">${message}</span>`
                                            );
                                        } else {
                                            $('#status-' + id).html(
                                                `<span class="badge badge-danger">${message}</span>`
                                            );
                                        }
                                    }
                                    location.reload(true);
                                }
                            },

                        })
                    } else {
                        location.reload(true);
                    }
                })
        }
    </script>


    @stack('scripts')
    <x-toast />
</body>
<!--end::Body-->

</html>
