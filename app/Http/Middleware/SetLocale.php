<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED_LOCALES = [
        'en',
        'ar',
    ];

    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $locale = $request->session()->get(
            'locale',
            config('app.locale', 'en')
        );

        if (! in_array(
            $locale,
            self::SUPPORTED_LOCALES,
            true
        )) {
            $locale = 'en';
        }

        // Application Language
        App::setLocale($locale);

        // Date and Time Language
        Carbon::setLocale($locale);

        return $next($request);
    }
}
