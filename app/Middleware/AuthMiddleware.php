<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use Closure;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next, ?string $arg = null): Response
    {
        if (!Auth::check()) {
            if ($request->isAjax()) {
                throw new HttpException(401, 'Veuillez vous connecter pour continuer.');
            }
            return Response::redirect(route('login'));
        }
        return $next($request);
    }
}
