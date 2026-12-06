<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class SetLocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Set locale from session if set, default to ar
        $appLocale = Session::get('locale', config('app.locale', 'ar'));
        if (!in_array($appLocale, ['ar', 'en'], true)) {
            $appLocale = 'ar';
        }

        App::setLocale($appLocale);
        Carbon::setLocale($appLocale);

        return $next($request);
    }
}
