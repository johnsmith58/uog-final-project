@extends('layouts.master')
@section('title', 'Roles & Permissions')
@section('breadcrumb', 'Settings')
@section('breadcrumb-info', 'Roles & Permissions')
@section('content')
    @php $colors = ['danger', 'primary', 'success', 'warning', 'info', 'secondary']; @endphp
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-7">
            <div>
                <h3 class="mb-1 text-xl font-semibold">{{ __('default.roles_and_permissions') }}</h3>
                <span class="text-muted">{{ __('default.manage_staff_access_across_the_property_management_system') }}</span>
            </div>
            {{-- @can('create_role')<button class="btn btn-light-primary" data-bs-toggle="modal"
            data-bs-target="#create-role-modal"><i class="bi bi-plus-lg"></i>Create Role</button>
            @endcan --}}
        </div>
        <div class="row g-2 mb-2">
            @forelse($roles as $role)@php $color = $colors[$loop->index % count($colors)]; @endphp
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge badge-light-{{ $color }} fs-7">{{ $role->name }}</span>
                            @can('update_role')
                                <button data-bs-toggle="modal" data-bs-target="#edit-role-{{ $role->id }}" class="btn btn-sm btn-light-primary">{{ __('default.edit') }}</button>
                            @endcan
                        </div>
                        {{-- <p class="text-muted fs-7 mt-5 mb-5">
                            {{ $role->name === 'System Admin' ? 'Full system access and administration.' : 'Assigned access to relevant property management features.' }}
                        </p> --}}
                        <div class="d-flex justify-content-between pt-4 text-muted fs-7">
                            <span>{{ $role->users_count }}
                                member{{ $role->users_count === 1 ? '' : 's' }}</span><span>{{ $role->permissions->count() }}
                                permissions
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty<div class="col-12 text-muted">{{ __('ui.no_roles_found') }}</div>@endforelse
        </div>
        <div class="card permissions-matrix-card">
            <div class="card-header px-7 py-6">
                <div>
                    <h3 class="card-title">{{ __('default.permissions_matrix') }}</h3>
                    <span class="text-muted fs-7">{{ __('default.role_access_by_permission') }}</span>
                </div>
            </div>
            <div class="table-responsive px-7 pt-4 pb-7">
                <table class="table table-row-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('default.permission') }}</th>@foreach($roles as $role)
                                <th class="text-center"><span
                                        class="badge badge-light-{{ $colors[$loop->index % count($colors)] }}">{{ $role->name }}</span>
                            </th>@endforeach
                        </tr>
                    </thead>
                    <tbody>@foreach($permissionGroups as $group => $groupPermissions)
                        <tr class="bg-light">
                            <td colspan="{{ $roles->count() + 1 }}" class="ps-5 fw-bold text-uppercase text-muted fs-8">
                                {{ $group }}
                            </td>
                        </tr>@foreach($groupPermissions as $permission)
                            <tr>
                                <td class="ps-5 font-monospace">{{ str($permission->name)->replace('_', ' › ') }}</td>
                                @foreach($roles as $role)
                                    <td class="text-center">@can('update_role')<input class="form-check-input permission-toggle"
                                        type="checkbox"
                                        data-url="{{ route('admin.roles.permissions.toggle', [$role, $permission]) }}"
                                    @checked($role->permissions->contains('name', $permission->name))>@else
                                                @if($role->permissions->contains('name', $permission->name))<i
                                                class="bi bi-check-circle-fill text-success"></i>@else<i
                                            class="bi bi-x-circle text-muted"></i>@endif @endcan</td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @can('create_role')
        <div class="modal fade" id="create-role-modal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('admin.roles.store') }}" class="modal-content">@csrf<div
                        class="modal-header">
                        <h3 class="modal-title">Create New Role</h3><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-5"><label class="form-label required">Role Name</label><input name="name"
                                class="form-control" required></div><label class="form-label required">Initial
                            Permissions</label>
                        <div class="row">@foreach($permissions as $permission)
                            <div class="col-md-6 mb-3"><label class="form-check form-check-custom form-check-solid"><input
                                        class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}"><span
                                        class="form-check-label font-monospace">{{ str($permission->name)->replace('_', ' › ') }}</span></label>
                        </div>@endforeach
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary">Create Role</button></div>
                </form>
            </div>
    </div>@endcan
    @can('update_role')
        @foreach($roles as $role)
            <div class="modal fade" id="edit-role-{{ $role->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="modal-content">@csrf @method('PUT')
                        <div class="modal-header">
                            <h3 class="modal-title">Edit Role</h3><button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-5"><label class="form-label required">Role Name</label><input name="name"
                                    class="form-control" value="{{ $role->name }}" required></div><label
                                class="form-label required">{{ __('default.permissions') }}</label>
                            <div class="row">@foreach($permissions as $permission)
                                <div class="col-md-6 mb-3"><label class="form-check form-check-custom form-check-solid"><input
                                            class="form-check-input" type="checkbox" name="permissions[]"
                                            value="{{ $permission->name }}" @checked($role->permissions->contains('name', $permission->name))><span
                                            class="form-check-label font-monospace">{{ str($permission->name)->replace('_', ' › ') }}</span></label>
                            </div>@endforeach
                            </div>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary">Save Role</button></div>
                    </form>
                </div>
            </div>
        @endforeach
    @endcan
@endsection
@push('scripts')
    <script>
        document.querySelectorAll('.permission-toggle').forEach((input) => input.addEventListener('change', async () => {
            const previous = !input.checked;
            const response = await fetch(input.dataset.url, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ granted: input.checked ? 1 : 0 }) });
            if (!response.ok) { input.checked = previous; alert('Unable to update this permission.'); }
        }));
    </script>
@endpush
