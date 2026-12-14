<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class Localization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = null;
         if ( Auth::check() && ( Auth::user()->id > 0 ) ) { 
            $locale = Auth::user()->language;
        } else if ( $request->hasHeader("Accept-Language" ) ) { 
            $locale = $request->header("Accept-Language", 'en');
        }

        if ($locale !== null) {
            // Language lists previously used fallback translations. Updated Carbon
            // rejects them as locale names, so preserve that fallback behavior.
            if (! preg_match('/^[a-zA-Z0-9_@.\-]+$/D', $locale)) {
                $locale = config('app.fallback_locale');
            }
            App::setLocale($locale);
        }
        
        return $next($request);
    }
}
