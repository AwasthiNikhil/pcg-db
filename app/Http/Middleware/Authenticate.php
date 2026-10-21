<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // API calls get a 401; pages go to the admin login (there is no
        // 'login' route for players: they authenticate with API tokens).
        return $request->expectsJson() || $request->is('api/*') ? null : route('admin.login');
    }
}
