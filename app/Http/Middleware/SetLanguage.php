<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user) {
            $newLocale = $user->language ?? 'en';

            $currentLocale = App::getLocale();
            if ($currentLocale != $newLocale && in_array($newLocale, ['en', 'fr', 'de', 'it'])) {
                App::setLocale($newLocale);
            }
        }
        elseif ($request->hasHeader('Accept-Language')) {
            $newLocale = $request->header('Accept-Language');
            App::setLocale($newLocale);
        }
        // elseif ($request->hasHeader('Accept-Language')) {

        //     $browserLang = $request->header('Accept-Language');

        //     // Convert "en-US,en;q=0.9" → "en"
        //     $browserLang = substr($browserLang, 0, 2);

        //     if (in_array($browserLang, ['en', 'fr', 'de', 'it'])) {
        //         App::setLocale($browserLang);
        //     } else {
        //         App::setLocale('en');
        //     }
        // } 
        else {
            $newLocale = $request->query('language') ? $request->query('language') : ($request->input('language') ? $request->input('language') : 'en');
            App::setLocale($newLocale);
        }
        return $next($request);
    }
}
