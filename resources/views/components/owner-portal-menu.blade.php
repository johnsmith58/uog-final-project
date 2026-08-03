<div class="nav nav-pills gap-2 mb-6 p-2 bg-white rounded">
    <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}"><i class="bi bi-house me-1"></i>Overview</a>
    <a class="nav-link {{ request()->routeIs('owner.units') ? 'active' : '' }}" href="{{ route('owner.units') }}"><i class="bi bi-buildings me-1"></i>My Units</a>
    <a class="nav-link {{ request()->routeIs('owner.tenants') ? 'active' : '' }}" href="{{ route('owner.tenants') }}"><i class="bi bi-people me-1"></i>Tenants</a>
    <a class="nav-link {{ request()->routeIs('owner.leases') ? 'active' : '' }}" href="{{ route('owner.leases') }}"><i class="bi bi-file-earmark-text me-1"></i>Lease Information</a>
    <a class="nav-link {{ request()->routeIs('owner.charges') ? 'active' : '' }}" href="{{ route('owner.charges') }}"><i class="bi bi-receipt me-1"></i>Charges & Invoices</a>
    <a class="nav-link {{ request()->routeIs('owner.maintenance*') ? 'active' : '' }}" href="{{ route('owner.maintenance') }}"><i class="bi bi-tools me-1"></i>Maintenance</a>
    <a class="nav-link {{ request()->routeIs('owner.payment-history') ? 'active' : '' }}" href="{{ route('owner.payment-history') }}"><i class="bi bi-clock-history me-1"></i>Payment History</a>
    <a class="nav-link {{ request()->routeIs('owner.notifications') ? 'active' : '' }}" href="{{ route('owner.notifications') }}"><i class="bi bi-bell me-1"></i>Notifications</a>
</div>
