<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'abilities' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
            'ability' => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,
            // 'auth.sanctum' => \App\Http\Middleware\CustomSanctumAuth::class, // Override Sanctum Auth,
            'locale' => \App\Http\Middleware\SetLocaleFromHeader::class,
            'portal.role' => \App\Http\Middleware\EnsurePortalRole::class,
            'assigned.properties' => \App\Http\Middleware\EnsureAssignedPropertyAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if (!$request->is('api/*')) {
                if ($e instanceof AuthenticationException) {
                    // return redirect()->route('login');
                }
                if ($e instanceof ValidationException) {
                    // return redirect()->back()->withErrors($e->errors())->withInput();
                }
                if ($e instanceof Exception) {
                    // return redirect()->back()->with('com-errors', $e->getMessage());
                }
            }
            if ($request->is('api/*')) {
                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'code' => 404,
                        'message' => $e->getMessage(),
                    ], 404);
                }
                if ($e instanceof AuthenticationException) {

                    $token = $request->bearerToken();

                    $accessToken = PersonalAccessToken::findToken($token);

                    if ($accessToken && ($accessToken->expires_at && now()->greaterThan($accessToken->expires_at))) {
                        return response()->json([
                            'code' => 498,
                            'message' => 'Token expired'
                        ], 498);
                    }

                    return response()->json([
                        'code' => 401,
                        'message' => $e->getMessage(),
                    ], 401);
                }

                if ($e instanceof ValidationException) {
                    return response()->json([
                        'message' => $e->getMessage(),
                        'errors' => $e->errors(),
                    ], $e->status);
                }

                $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

                Log::error($e->getMessage());

                if ($statusCode >= 500) {
                    return response()->json([
                        'code' => 500,
                        'message' => __('auth.SERVER_ERROR'),
                        'error' => config('app.debug') ? $e->getMessage() : null
                    ], 500);
                }
            }
        });
    })->create();
