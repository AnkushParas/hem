<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];
    
    
    /**
     * Keep Laravel 12's token requirement, including same-origin requests.
     */
    protected function hasValidOrigin($request)
    {
        return false;
    }
}
