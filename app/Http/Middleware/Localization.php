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
         if ( Auth::check() && ( Auth::user()->id > 0 ) ) { 
            App::setLocale( Auth::user()->language );
        } else if ( $request->hasHeader("Accept-Language" ) ) { 
            App::setLocale( $request->header("Accept-Language", 'en'));
        } 
        
        return $next($request);
    }
}
