<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $available = config('app.available_locales', ['en', 'sw', 'fr', 'ar', 'zh']);

        // 1. Explicit switch via ?lang=xx (sets session + redirects handled in route)
        // 2. Session value from a previous visit
        // 3. Browser Accept-Language header
        // 4. Fallback to app default
        $locale = $request->query('lang')
            ?? session('locale')
            ?? $request->getPreferredLanguage($available)
            ?? config('app.fallback_locale');

        if (! in_array($locale, $available, true)) {
            $locale = config('app.fallback_locale');
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return $next($request);
    }
}
