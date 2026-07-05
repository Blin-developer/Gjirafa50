<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang') ?: session()->get('locale', config('app.locale', 'sq'));

        if (in_array($locale, ['sq', 'en'], true)) {
            session()->put('locale', $locale);
            app()->setLocale($locale);
        } else {
            app()->setLocale('sq');
        }

        return $next($request);
    }
}
