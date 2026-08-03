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
        $requiredRole = match ($portalRole) {
            'system_admin' => Role::$systemAdmin,
            'property_owner' => Role::$propertyOwner,
            'tenant' => Role::$tenant,
            default => null,
        };

        abort_unless($requiredRole && $request->user()?->hasRole($requiredRole), 403);

        return $next($request);
    }
}
