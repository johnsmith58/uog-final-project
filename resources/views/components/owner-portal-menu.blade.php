<div class="nav nav-pills gap-2 mb-6 p-2 bg-white rounded">
    <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard', request()->only('property_id')) }}"><i class="bi bi-house me-1"></i>{{ __('portal.overview') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.units') ? 'active' : '' }}" href="{{ route('owner.units', request()->only('property_id')) }}"><i class="bi bi-buildings me-1"></i>{{ __('portal.my_units') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.tenants') ? 'active' : '' }}" href="{{ route('owner.tenants', request()->only('property_id')) }}"><i class="bi bi-people me-1"></i>{{ __('portal.tenants') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.leases') ? 'active' : '' }}" href="{{ route('owner.leases', request()->only('property_id')) }}"><i class="bi bi-file-earmark-text me-1"></i>{{ __('portal.lease_information') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.charges') ? 'active' : '' }}" href="{{ route('owner.charges', request()->only('property_id')) }}"><i class="bi bi-receipt me-1"></i>{{ __('portal.charges_invoices') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.maintenance*') ? 'active' : '' }}" href="{{ route('owner.maintenance', request()->only('property_id')) }}"><i class="bi bi-tools me-1"></i>{{ __('portal.maintenance') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.payment-history') ? 'active' : '' }}" href="{{ route('owner.payment-history', request()->only('property_id')) }}"><i class="bi bi-clock-history me-1"></i>{{ __('portal.payment_history') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.rent-payments*') ? 'active' : '' }}" href="{{ route('owner.rent-payments', request()->only('property_id')) }}"><i class="bi bi-cash-stack me-1"></i>{{ __('portal.tenant_rent_payments') }}</a>
    <a class="nav-link {{ request()->routeIs('owner.notifications') ? 'active' : '' }}" href="{{ route('owner.notifications', request()->only('property_id')) }}"><i class="bi bi-bell me-1"></i>{{ __('notifications.notifications') }}</a>
</div>
