<?php

namespace App\Http\Middleware;

use App\Services\MessengerAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMessengerAccess
{
    public function __construct(
        private readonly MessengerAccessService $access
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->access->allows($request->user())) {
            abort(403, __('Доступ к мессенджеру не предоставлен. Обратитесь к администратору платформы.'));
        }

        return $next($request);
    }
}
