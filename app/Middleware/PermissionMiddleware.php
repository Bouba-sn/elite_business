<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use Closure;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        if (!$permission || !Auth::can($permission)) {
            throw new HttpException(403, "Action non autorisée. Permission requise : {$permission}");
        }
        return $next($request);
    }
}
