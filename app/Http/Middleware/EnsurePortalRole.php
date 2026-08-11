<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalRole
{
    public function handle(Request $request, Closure $next, string $portalRole): Response
    {
        $requiredRoles = match ($portalRole) {
            'system_admin' => [Role::$systemAdmin, Role::$propertyManager, Role::$assistantPropertyManager],
            'property_owner' => [Role::$propertyOwner],
            'tenant' => [Role::$tenant],
            default => [],
        };

        abort_unless($requiredRoles && $request->user()?->hasAnyRole($requiredRoles), 403);

        return $next($request);
    }
}
