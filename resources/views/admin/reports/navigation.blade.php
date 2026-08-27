<div class="row g-2 mb-4">
    @foreach ([
            ['key' => 'financial', 'route' => 'admin.reports.financial.index', 'icon' => 'bi-currency-dollar', 'title' => 'default.financial', 'description' => 'default.financial_tab_description'],
            ['key' => 'occupancy', 'route' => 'admin.reports.occupancy.index', 'icon' => 'bi-house-check', 'title' => 'default.occupancy', 'description' => 'default.occupancy_tab_description'],
            ['key' => 'lease', 'route' => 'admin.reports.lease.index', 'icon' => 'bi-file-earmark-text', 'title' => 'default.lease', 'description' => 'default.lease_tab_description'],
            ['key' => 'maintenance', 'route' => 'admin.reports.maintenance.index', 'icon' => 'bi-tools', 'title' => 'default.maintenance', 'description' => 'default.maintenance_tab_description'],
            ['key' => 'tenants', 'route' => 'admin.reports.tenants.index', 'icon' => 'bi-people', 'title' => 'default.tenants', 'description' => 'default.tenants_tab_description'],
            ['key' => 'owner-portfolio', 'route' => 'admin.reports.owner-portfolio.index', 'icon' => 'bi-buildings', 'title' => 'default.owner_portfolio', 'description' => 'default.owner_portfolio_tab_description'],
        ] as $tab)
        <div class="col-md-6 col-xl-2">
            @if ($active === $tab['key'])
                <div class="card h-100 bg-primary report-navigation-card-active">
                    <div class="card-body"><i class="bi {{ $tab['icon'] }} fs-3"></i>
                        <h5 class="mt-3 fw-bold fs-5">{{ __($tab['title']) }}</h5>
                        <span class="fs-7">{{ __($tab['description']) }}</span>
                    </div>
                </div>
            @else
                <a href="{{ route($tab['route'], request()->only('property_id', 'start_date', 'end_date')) }}"
                    class="card h-100 text-decoration-none">
                    <div class="card-body"><i class="bi {{ $tab['icon'] }} text-primary fs-3"></i>
                        <h5 class="mt-3 fw-bold fs-5">{{ __($tab['title']) }}</h5>
                        <span class="text-muted fs-7">{{ __($tab['description']) }}</span>
                    </div>
                </a>
            @endif
        </div>
    @endforeach
</div>