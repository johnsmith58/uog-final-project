<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $lang = $request->route('lang') ?? $request->header('lang') ?? $request->session()->get('locale') ?? config('app.fallback_locale', 'en');
        
        app()->setLocale(session('locale', config('app.locale', 'en')));

        // if ($lang && in_array($lang, ['en', 'mm', 'jp'])) {
        //     App::setLocale($lang);
        //     $request->session()->put('locale', $lang);
        //     URL::defaults(['lang' => $lang]);
        // }

        return $next($request);
    }
}
