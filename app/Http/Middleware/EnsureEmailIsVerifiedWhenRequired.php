<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerifiedWhenRequired
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('lk.require_email_verification') || $request->user()?->hasVerifiedEmail()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, __('Необходимо подтвердить адрес электронной почты.'));
        }

        return redirect()->guest(route('verification.notice'));
    }
}
