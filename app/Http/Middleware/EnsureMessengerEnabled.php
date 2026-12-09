<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnsureMessengerEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('lk.messenger_enabled')) {
            throw new NotFoundHttpException;
        }

        return $next($request);
    }
}
