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
        // Jika API request, jangan redirect, kembalikan null untuk auth error
        if ($request->is('api/*') || $request->expectsJson()) {
            return null;
        }
        // Untuk web request, redirect ke login page (jika ada)
        return null;
    }
}
