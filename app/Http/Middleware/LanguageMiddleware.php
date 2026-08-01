<?php
// app/Http/Middleware/LanguageMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check session for language
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } elseif ($request->has('lang')) {
            $lang = $request->get('lang');
            if (in_array($lang, ['en', 'fr'])) {
                App::setLocale($lang);
                Session::put('locale', $lang);
            }
        } else {
            // Auto-detect from browser
            $browserLang = substr($request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);
            if (in_array($browserLang, ['en', 'fr'])) {
                App::setLocale($browserLang);
                Session::put('locale', $browserLang);
            }
        }

        return $next($request);
    }
}