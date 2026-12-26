<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use Closure;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next, ?string $arg = null): Response
    {
        if (!Auth::admin()) {
            if ($request->isAjax()) {
                throw new HttpException(401, 'Session administrateur expirée.');
            }
            return Response::redirect(route('admin.login'));
        }
        return $next($request);
    }
}
