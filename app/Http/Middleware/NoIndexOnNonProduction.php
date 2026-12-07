<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoIndexOnNonProduction
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production')) {
            return $next($request);
        }

        return $next($request)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
