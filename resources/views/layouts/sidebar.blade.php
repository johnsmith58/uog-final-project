@php
    $sidebarUser = auth()->user();
    $sidebarMenuConfig = $sidebarUser?->hasRole(\App\Models\Role::$propertyOwner)
        ? 'owner_menus'
        : ($sidebarUser?->hasRole(\App\Models\Role::$tenant) ? 'tenant_menus' : 'menus');
    $sidebarMenus = config($sidebarMenuConfig . '.sidebars', []);
    $sidebarHomeRoute = $sidebarMenuConfig === 'owner_menus'
        ? 'owner.dashboard'
        : ($sidebarMenuConfig === 'tenant_menus' ? 'tenant.dashboard' : 'admin.dashboard');
@endphp
<!--begin::Aside-->
<div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start"
    data-kt-drawer-toggle="#kt_aside_mobile_toggle">

    <!--begin::Brand-->
    <div class="aside-logo flex-column-auto" id="kt_aside_logo">
        <!--begin::Logo-->
        <a href="{{ route($sidebarHomeRoute) }}">
            <img alt="Logo" src="{{ asset(env('APP_LOGO')) }}" class="logo" style="width: 69%;" />
        </a>
        <!--end::Logo-->
        <!--begin::Aside toggler-->
        <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="aside-minimize">
            <!--begin::Svg Icon | path: icons/duotune/arrows/arr079.svg-->
            <span class="svg-icon svg-icon-1 rotate-180">
                <svg xmlns="{{ asset('bootstrap-icons') }}" width="24" height="24" viewBox="0 0 24 24"
                    fill="none">
                    <path opacity="0.5"
                        d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z"
                        fill="currentColor" />
                    <path
                        d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z"
                        fill="currentColor" />
                </svg>
            </span>
            <!--end::Svg Icon-->
        </div>
        <!--end::Aside toggler-->
    </div>
    <!--end::Brand-->

    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid">
        <!--begin::Aside Menu-->
        <div class="hover-scroll-overlay-y my-5 my-lg-5 !mt-0" id="kt_aside_menu_wrapper" data-kt-scroll="true"
            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu"
            data-kt-scroll-offset="0">
            <!--begin::Menu-->
            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
                id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">

                <!--menus-sidebar-->
                @foreach ($sidebarMenus as $k1)
                    @php($visibleSectionMenus = collect($k1['menus'])->filter(fn ($menu) => userHasPermission($menu['permissions']) && (!isset($menu['roles']) || $sidebarUser?->hasAnyRole($menu['roles']))))
                    @if ($k1['title'] != null && $visibleSectionMenus->isNotEmpty())
                        <div class="menu-item">
                            <div class="menu-content pt-8 pb-2">
                                <span
                                    class="menu-section text-muted text-uppercase fs-8 ls-1">{{ __($k1['title']) }}</span>
                            </div>
                        </div>
                    @endif
                    @foreach ($visibleSectionMenus as $k2)
                        @if (userHasPermission($k2['permissions']))
                            @if (count($k2['menus']) == 0)
                                <div class="menu-item {{ active($k2['tags'], 'here show') }}">
                                    <a class="menu-link"
                                        href="{{ isset($k2['default_params']) && $k2['default_params'] != null ? route($k2['route'], $k2['default_params']) : route($k2['route']) }}">
                                        <span class="menu-icon">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen019.svg-->
                                            {!! $k2['svg_icon'] !!}
                                            <!--end::Svg Icon-->
                                        </span>
                                        <span class="menu-title">{{ __($k2['title']) }}</span>
                                    </a>
                                </div>
                            @else
                                <div data-kt-menu-trigger="click"
                                    class="menu-item menu-accordion {{ active($k2['tags'], 'here show') }}">
                                    <span class="menu-link">
                                        <span class="menu-icon">
                                            <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm007.svg-->
                                            <span class="svg-icon svg-icon-2">
                                                {!! $k2['svg_icon'] !!}
                                            </span>
                                            <!--end::Svg Icon-->
                                        </span>
                                        <span class="menu-title">{{ __($k2['title']) }}</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg {{ active($k2['tags'], 'here show') }}">
                                        @if (count($k2['menus']) > 1)
                                            @foreach ($k2['menus'] as $k3)
                                                @if (count($k3['menus']) > 1)
                                                    <div data-kt-menu-trigger="click"
                                                        class="menu-item menu-accordion {{ active($k3['tags'], 'here show') }}">
                                                        <span class="menu-link">
                                                            <span class="menu-bullet">
                                                                <span class="bullet bullet-dot"></span>
                                                            </span>
                                                            <span class="menu-title">{{ __($k3['title']) }}</span>
                                                            <span class="menu-arrow"></span>
                                                        </span>
                                                        <div class="menu-sub menu-sub-accordion menu-active-bg">
                                                            @foreach ($k3['menus'] as $k5)
                                                                <div class="menu-item">
                                                                    <a class="menu-link {{ active($k5['tags'], 'active') }}"
                                                                        href="{{ isset($k5['default_params']) && $k5['default_params'] != null ? route($k5['route'], $k5['default_params']) : route($k5['route']) }}">
                                                                        <span class="menu-bullet">
                                                                            <span class="bullet bullet-dot"></span>
                                                                        </span>
                                                                        <span
                                                                            class="menu-title">{{ __($k5['title']) }}</span>
                                                                    </a>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="menu-item {{ active($k3['tags'], 'here show') }}">
                                                        <a class="menu-link {{ active($k3['tags'], 'active') }}"
                                                            href="{{ isset($k3['default_params']) && $k3['default_params'] != null ? route($k3['route'], $k3['default_params']) : route($k3['route']) }}">
                                                            <span class="menu-bullet">
                                                                <span class="bullet bullet-dot"></span>
                                                            </span>
                                                            <span class="menu-title">{{ __($k3['title']) }}</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            @foreach ($k2['menus'] as $k4)
                                                <div class="menu-item {{ active($k4['tags'], 'here show') }}">
                                                    <a class="menu-link {{ active($k4['tags'], 'active') }}"
                                                        href="{{ isset($k4['default_params']) && $k4['default_params'] != null ? route($k4['route'], $k4['default_params']) : route($k4['route']) }}">
                                                        <span class="menu-bullet">
                                                            <span class="bullet bullet-dot"></span>
                                                        </span>
                                                        <span class="menu-title">{{ __($k4['title']) }}</span>
                                                    </a>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                                {{-- <div data-kt-menu-trigger="click"
                                    class="menu-item menu-accordion {{ active($k2['tags'], 'here show') }} ">
                                    <span class="menu-link">
                                        <span class="menu-icon">
                                            {!! $k2['svg_icon'] !!}
                                        </span>
                                        <span class="menu-title">{{ $k2['title'] }}</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        @foreach ($k2['menus'] as $k3)
                                            <div class="menu-item {{ active($k3['tags'], 'here show') }}">
                                                <a class="menu-link {{ active(['admin/member', 'admin/member/*'], 'active') }}"
                                                    href="{{ isset($k3['default_params']) && $k3['default_params'] != null ? route($k3['route'], $k3['default_params']) : route($k3['route']) }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">{{ $k3['title'] }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div> --}}
                            @endif
                        @endif
                    @endforeach
                @endforeach



                <!--menus-sidebar-->

                <!--sticky-sidebar-->
                <div class="sticky-sidebar bg-white z-10">
                    <div class="menu-item">
                        <div class="">
                            <div class="separator mx-1 my-4"></div>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="menu-icon">
                                <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="{{ asset('bootstrap-icons') }}" width="16" height="16"
                                        fill="currentColor" class="bi bi-power" viewBox="0 0 16 16">
                                        <path d="M7.5 1v7h1V1h-1z" />
                                        <path
                                            d="M3 8.812a4.999 4.999 0 0 1 2.578-4.375l-.485-.874A6 6 0 1 0 11 3.616l-.501.865A5 5 0 1 1 3 8.812z" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </span>
                            <span class="menu-title sidebar-text">{{ __('default.sign_out') }}</span>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                        </a>
                    </div>
                </div>
                <!--sticky-sidebar-->
            </div>
            <!--end::Menu-->
        </div>
        <!--end::Aside Menu-->
    </div>
    <!--end::Aside menu-->
    <!--begin::Footer-->
</div>

<!--end::Aside-->
