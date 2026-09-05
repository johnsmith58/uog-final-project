@props(['active'])
<div class="nav nav-pills property-management-nav mb-6" aria-label="{{ __('ui.property_management_navigation') }}">
    <a class="nav-link {{ $active === 'properties' ? 'active' : '' }}" href="{{ route('admin.properties.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}">
        <i class="bi bi-house-door"></i><span>{{ __('default.properties') }}</span>
    </a>
    <a class="nav-link {{ $active === 'buildings' ? 'active' : '' }}" href="{{ route('admin.buildings.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}">
        <i class="bi bi-buildings"></i><span>{{ __('default.buildings') }}</span>
    </a>
    <a class="nav-link {{ $active === 'units' ? 'active' : '' }}" href="{{ route('admin.units.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}">
        <i class="bi bi-door-open"></i><span>{{ __('default.units') }}</span>
    </a>
    @can('create_unit')
        <a class="nav-link {{ $active === 'owners' ? 'active' : '' }}" href="{{ route('admin.room-owners.index') }}">
            <i class="bi bi-person-plus"></i><span>{{ __('room_owners.title') }}</span>
        </a>
    @endcan
</div>
