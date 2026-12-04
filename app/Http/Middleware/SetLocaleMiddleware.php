<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['id', 'en'];
        $lang = $request->query('lang');

        if (is_string($lang) && in_array($lang, $supported, true)) {
            $request->session()->put('locale', $lang);
        }

        $locale = $request->hasSession()
            ? $request->session()->get('locale', 'id')
            : ($request->header('Accept-Language', 'id') === 'en' ? 'en' : 'id');

        if (! in_array($locale, $supported, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}

