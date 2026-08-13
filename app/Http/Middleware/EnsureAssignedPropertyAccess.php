<?php

namespace App\Http\Middleware;

use App\Models\Building;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAssignedPropertyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user?->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            return $next($request);
        }

        $propertyIds = $user->assignedProperties()->pluck('properties.id')->all();
        if ($ownerId = $request->route('propertyOwner')) {
            abort_unless(User::role(Role::$propertyOwner)->whereKey($ownerId)->whereIn('assigned_property_id', $propertyIds)->exists(), 404);
        }
        $this->authorizeDynamicAction($request);
        $this->assertIds($request->input('property_id'), fn ($id) => in_array($id, $propertyIds, true));
        $this->assertIds($request->input('assigned_property_id'), fn ($id) => in_array($id, $propertyIds, true));
        $this->assertIds($request->input('property_ids'), fn ($id) => in_array($id, $propertyIds, true));
        $this->assertIds($request->input('building_id'), fn ($id) => Building::query()->whereKey($id)->exists());
        $this->assertIds($request->input('unit_id'), fn ($id) => Unit::query()->whereKey($id)->exists());
        $this->assertIds($request->input('unit_ids'), fn ($id) => Unit::query()->whereKey($id)->exists());
        $this->assertIds($request->input('charge_id'), fn ($id) => Charge::query()->whereKey($id)->exists());
        $this->assertIds($request->input('charge_ids'), fn ($id) => Charge::query()->whereKey($id)->exists());
        $this->assertIds($request->input('payment_id'), fn ($id) => Payment::query()->whereKey($id)->exists());

        return $next($request);
    }

    private function assertIds(mixed $value, callable $allowed): void
    {
        foreach (array_filter((array) $value) as $id) {
            abort_unless($allowed($id), 403, 'This record is outside your assigned properties.');
        }
    }

    private function authorizeDynamicAction(Request $request): void
    {
        if (! $request->routeIs('admin.common.switch-active', 'admin.common.bulk-actions')) {
            return;
        }

        $model = strtolower((string) ($request->route('modelName') ?? $request->input('model_name')));
        $permission = match ($model) {
            'property' => 'update_property',
            'building' => 'update_building',
            'unit' => 'update_unit',
            'lease' => 'update_lease',
            'maintenancerequest', 'maintenance_request' => 'update_maintenance_request',
            'user' => $this->userPermission($request),
            default => null,
        };

        abort_unless($permission && $request->user()->can($permission), 403);

        if ($model === 'user') {
            $ids = $request->route('modelId') ?? $request->input('id', []);
            $path = parse_url((string) $request->header('referer'), PHP_URL_PATH);
            foreach ((array) $ids as $id) {
                $query = User::query()->whereKey($id);
                if (str_contains($path, 'property-owners')) {
                    $query->role(Role::$propertyOwner)->whereIn('assigned_property_id', $request->user()->assignedProperties()->pluck('properties.id'));
                } elseif (str_contains($path, 'admins')) {
                    $query->whereHas('assignedProperties', fn ($propertyQuery) => $propertyQuery->whereIn('properties.id', $request->user()->assignedProperties()->pluck('properties.id')));
                } else {
                    $query->role(Role::$tenant)->whereIn('assigned_property_id', $request->user()->assignedProperties()->pluck('properties.id'));
                }
                abort_unless($query->exists(), 403);
            }
        }
    }

    private function userPermission(Request $request): string
    {
        $path = parse_url((string) $request->header('referer'), PHP_URL_PATH);
        $action = $request->routeIs('admin.common.bulk-actions') ? 'delete' : 'update';

        return match (true) {
            str_contains($path, 'property-owners') => "{$action}_property_owner",
            str_contains($path, 'admins') => "{$action}_staff",
            default => "{$action}_tenant",
        };
    }
}
