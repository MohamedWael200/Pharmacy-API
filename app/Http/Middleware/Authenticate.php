<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * This is a REST API only - there is no 'login' web route to redirect to.
     * Returning null lets the exception handler turn this into a clean
     * 401 JSON response instead.
     */
    protected function redirectTo($request): ?string
    {
        return null;
    }
}
