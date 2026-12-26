<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use Closure;

class GuestMiddleware
{
    public function handle(Request $request, Closure $next, ?string $arg = null): Response
    {
        if (Auth::check()) {
            return Response::redirect(route('account'));
        }
        return $next($request);
    }
}
