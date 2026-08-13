@props(['active'])
<div class="nav nav-pills gap-2 mb-6 p-2 bg-white rounded">
    <a class="nav-link {{ $active === 'properties' ? 'active' : '' }}" href="{{ route('admin.properties.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}"><i class="bi bi-house-door me-1"></i>Properties</a>
    <a class="nav-link {{ $active === 'buildings' ? 'active' : '' }}" href="{{ route('admin.buildings.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}"><i class="bi bi-buildings me-1"></i>Buildings</a>
    <a class="nav-link {{ $active === 'units' ? 'active' : '' }}" href="{{ route('admin.units.index', [ "page" => 1, "per_page" => 10, "order_by" => "desc"]) }}"><i class="bi bi-door-open me-1"></i>Units</a>
    @can('create_unit')<a class="nav-link {{ $active === 'owners' ? 'active' : '' }}" href="{{ route('admin.room-owners.index') }}"><i class="bi bi-person-plus me-1"></i>{{ __('room_owners.title') }}</a>@endcan
</div>
