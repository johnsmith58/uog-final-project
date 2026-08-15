@php
    $headerUser = auth()->user();
    $headerMenuConfig = $headerUser?->hasRole(\App\Models\Role::$propertyOwner)
        ? 'owner_menus'
        : ($headerUser?->hasRole(\App\Models\Role::$tenant) ? 'tenant_menus' : 'menus');
    $headerMenus = config($headerMenuConfig . '.sidebars', []);
    $headerHomeRoute = $headerMenuConfig === 'owner_menus'
        ? 'owner.dashboard'
        : ($headerMenuConfig === 'tenant_menus' ? 'tenant.dashboard' : 'admin.dashboard');
@endphp
<div id="kt_header" style="" class="header align-items-stretch">
    <div class="container-fluid d-flex align-items-stretch justify-content-between">
        <div class="d-flex align-items-center d-lg-none ms-n2 me-2" title="{{ __('ui.show_aside_menu') }}">
            <div class="btn btn-icon btn-active-light-primary w-30px h-30px w-md-40px h-md-40px"
                id="kt_aside_mobile_toggle">
                <span class="svg-icon svg-icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z"
                            fill="currentColor" />
                        <path opacity="0.3"
                            d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z"
                            fill="currentColor" />
                    </svg>
                </span>
            </div>
        </div>
        <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
            <a href="{{ route($headerHomeRoute) }}" class="d-lg-none">
                <img alt="Logo" src=" {{ asset(env('APP_LOGO')) }}" class="h-30px" />
            </a>
        </div>
        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
            <div class="d-flex align-items-stretch" id="kt_header_nav">
                <div class="header-menu align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="header-menu"
                    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="end"
                    data-kt-drawer-toggle="#kt_header_menu_mobile_toggle" data-kt-swapper="true"
                    data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
                    <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch"
                        id="#kt_header_menu" data-kt-menu="true">

                        @foreach ($headerMenus as $k1)
                            @if (count($k1['menus']) == 1)
                                @foreach ($k1['menus'] as $k1)
                                    <div class="menu-item">
                                        <a class="menu-link py-3 items-center" href="{{ route($k1['route']) }}">
                                            <span class="menu-title">{{ __($k1['title']) }}</span>
                                        </a>
                                    </div>
                                @endforeach
                            @elseif (count($k1['menus']) > 1)
                                <div data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start"
                                    class="menu-item menu-lg-down-accordion me-lg-1">
                                    <span class="menu-link py-3">
                                        <span class="menu-title">{{ __($k1['title']) }}</span>
                                        <span class="menu-arrow d-lg-none"></span>
                                    </span>
                                    <div
                                        class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown menu-rounded-0 py-lg-4 w-lg-225px">
                                        @foreach ($k1['menus'] as $k2)
                                            @if (count($k2['menus']) > 0)
                                                <div data-kt-menu-trigger="{default:'click', lg: 'hover'}"
                                                    data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
                                                    <span class="menu-link py-3">
                                                        <span class="menu-icon">
                                                            <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm007.svg-->
                                                            {!! $k2['svg_icon'] !!}
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                        <span class="menu-title">{{ __($k2['title']) }}</span>
                                                        <span class="menu-arrow"></span>
                                                    </span>
                                                    <div
                                                        class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown menu-active-bg py-lg-4 w-lg-225px">

                                                        @foreach ($k2['menus'] as $k3)
                                                            @if (count($k3['menus']) > 1)
                                                                <div data-kt-menu-trigger="{default:'click', lg: 'hover'}"
                                                                    data-kt-menu-placement="right-start"
                                                                    class="menu-item menu-lg-down-accordion">
                                                                    <span class="menu-link py-3">
                                                                        <span class="menu-bullet">
                                                                            <span class="bullet bullet-dot"></span>
                                                                        </span>
                                                                        <span class="menu-title">{{ __($k3['title']) }}</span>
                                                                        <span class="menu-arrow"></span>
                                                                    </span>
                                                                    <div
                                                                        class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown menu-active-bg py-lg-4 w-lg-225px">
                                                                        @foreach ($k3['menus'] as $k4)
                                                                            <div class="menu-item">
                                                                                <a class="menu-link py-3"
                                                                                    href="{{ isset($k4['default_params']) && $k4['default_params'] != null ? route($k4['route'], $k4['default_params']) : route($k4['route']) }}">
                                                                                    <span class="menu-bullet">
                                                                                        <span class="bullet bullet-dot"></span>
                                                                                    </span>
                                                                                    <span class="menu-title">{{ __($k4['title']) }}</span>
                                                                                </a>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <div class="menu-item">
                                                                    <a class="menu-link py-3"
                                                                        href="{{ isset($k3['default_params']) && $k3['default_params'] != null ? route($k3['route'], $k3['default_params']) : route($k3['route']) }}">
                                                                        <span class="menu-bullet">
                                                                            <span class="bullet bullet-dot"></span>
                                                                        </span>
                                                                        <span class="menu-title">{{ __($k3['title']) }}</span>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        @endforeach



                                                    </div>
                                                </div>
                                            @else
                                                <div class="menu-item">
                                                    <a class="menu-link"
                                                        href="{{ isset($k2['default_params']) && $k2['default_params'] != null ? route($k2['route'], $k2['default_params']) : route($k2['route']) }}">
                                                        <span class="menu-icon">
                                                            <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm007.svg-->
                                                            {!! $k2['svg_icon'] !!}
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                        <span class="menu-title">{{ __($k2['title']) }}</span>
                                                    </a>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
                <!--begin::Menu wrapper-->
                <div class="cursor-pointer symbol symbol-30px symbol-md-40px" data-kt-menu-trigger="click"
                    data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                    <div class="symbol symbol-30px">
                        <div class="symbol-label fs-2 fw-bold text-success">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
                <!--begin::User account menu-->
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                    data-kt-menu="true" style="">
                    <!--begin::Menu item-->
                    <div class="menu-item px-3">
                        <div class="menu-content d-flex align-items-center px-3">
                            <!--begin::Avatar-->
                            <div class="symbol symbol-30px mr-3">
                                <div class="symbol-label fs-2 fw-bold text-success">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </div>
                            <!--end::Avatar-->
                            <!--begin::Username-->
                            <div class="d-flex flex-column">
                                <div class="fw-bolder d-flex align-items-center fs-5">
                                    {{ auth()->user()->name }}
                                </div>
                            </div>
                            <!--end::Username-->
                        </div>
                    </div>
                    <!--end::Menu item-->
                    <!--begin::Menu separator-->
                    <div class="separator my-2"></div>
                    <!--end::Menu separator-->
                    <!--begin::Menu item-->
                    <div class="menu-item px-5">
                        <a href={{ route('admin.auth.user', Auth::user()->id) }} class="menu-link px-5">{{ __('default.my_profile') }}</a>
                    </div>
                    <!--end::Menu item-->
                    <div class="menu-item px-5">
                        <button type="button" class="menu-link px-5 w-100 border-0 bg-transparent text-start"
                            data-theme-toggle aria-pressed="false">
                            <i class="bi bi-sun-fill fs-4 me-3" data-theme-icon></i>
                            <span data-theme-label>{{ __('ui.light_mode') }}</span>
                        </button>
                    </div>
                    <!--end::Theme menu item-->
                    <div class="menu-item px-5" data-kt-menu-trigger="hover" data-kt-menu-placement="left-start">
                        <a href="#" class="menu-link px-5">
                            <span class="menu-title position-relative">{{ __('default.language') }}
                                <span class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0 d-flex">
                                    @php
                                        $currentLocaleLabel = match (app()->getLocale()) {
                                            'mm' => __('default.myanmar'),
                                            'jp' => __('default.japanese'),
                                            default => __('default.english'),
                                        };
                                        $currentLocaleFlag = match (app()->getLocale()) {
                                            'mm' => asset('backend/media/flags/myanmar.svg'),
                                            'jp' => asset('backend/media/flags/japan.svg'),
                                            default => asset('backend/media/flags/united-kingdom.svg'),
                                        };
                                    @endphp
                                    {{ $currentLocaleLabel }}
                                    <img class="w-15px h-15px rounded-1 ms-2" src="{{ $currentLocaleFlag }}" alt="">
                                </span>
                            </span>
                        </a>
                        <!--begin::Menu sub-->
                        <div class="menu-sub menu-sub-dropdown w-175px py-4" style="">
                            @php
                                $currentRouteName = request()->route() ? request()->route()->getName() : null;
                                $currentRouteParams = request()->route() ? request()->route()->parameters() : [];
                                $currentQueryParams = request()->query();
                            @endphp
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="{{ route('common.update-locale', ['lang' => 'en']) }}"
                                   class="menu-link d-flex px-5 {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('backend/media/flags/united-kingdom.svg') }}" alt="">
                                    </span>{{ __('default.english') }}
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="{{ route('common.update-locale', ['lang' => 'mm']) }}"
                                   class="menu-link d-flex px-5 {{ app()->getLocale() === 'mm' ? 'active' : '' }}">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('backend/media/flags/myanmar.svg') }}" alt="">
                                    </span>{{ __('default.myanmar') }}
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="{{ route('common.update-locale', ['lang' => 'jp']) }}"
                                   class="menu-link d-flex px-5 {{ app()->getLocale() === 'jp' ? 'active' : '' }}">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('backend/media/flags/japan.svg') }}" alt="">
                                    </span>{{ __('default.japanese') }}
                                </a>
                            </div>
                            <!--end::Menu item-->
                        </div>
                        <!--end::Menu sub-->
                    </div>
                    <!--begin::Menu item-->
                    <div class="menu-item px-5">
                        <a class="menu-link px-5" href="{{ url('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('default.sign_out') }}
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                        </a>
                    </div>
                    <!--end::Menu item-->
                </div>
                <!--end::User account menu-->
                <!--end::Menu wrapper-->
            </div>
        </div>
    </div>
</div>
