<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * HTTP kernel: boots the session, applies global security middleware,
 * dispatches the route and converts exceptions into responses.
 */
final class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->router->aliasMiddleware(require BASE_PATH . '/config/middleware.php');
        $router = $this->router;
        require BASE_PATH . '/routes/web.php';
        require BASE_PATH . '/routes/admin.php';
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function handle(Request $request): Response
    {
        View::reset();
        try {
            Session::start();
            $this->verifyCsrf($request);
            View::share('request', $request);
            $response = $this->router->dispatch($request);
        } catch (ValidationException $e) {
            if ($request->isAjax()) {
                $response = Response::json(['success' => false, 'message' => $e->getMessage(), 'errors' => $e->errors()], 422);
            } else {
                Session::flash('_errors', $e->errors());
                Session::flashInput($request->all());
                Session::flash('error', $e->getMessage());
                $response = Response::back();
            }
        } catch (HttpException $e) {
            $response = $this->renderHttpError($request, $e);
        }
        return $this->securityHeaders($response, $request);
    }

    private function verifyCsrf(Request $request): void
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return;
        }
        // Payment provider webhooks are authenticated by signature instead
        if (str_starts_with($request->path(), '/webhooks/')) {
            return;
        }
        $token = $request->input('_token') ?? $request->header('X-CSRF-TOKEN');
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            throw new HttpException(419, 'Votre session a expiré. Veuillez actualiser la page et réessayer.');
        }
    }

    private function renderHttpError(Request $request, HttpException $e): Response
    {
        $status = $e->getStatus();
        if ($request->isAjax()) {
            return Response::json(['success' => false, 'message' => $e->getMessage()], $status);
        }
        $view = in_array($status, [403, 404, 419, 429], true) ? (string) $status : '500';
        try {
            View::reset();
            $layout = str_starts_with($request->path(), '/admin') ? 'layouts/minimal' : 'layouts/app';
            return Response::html(View::render('errors/' . $view, ['status' => $status, 'message' => $e->getMessage()], $layout), $status);
        } catch (Throwable) {
            return Response::html(View::render('errors/' . $view, ['status' => $status, 'message' => $e->getMessage()], 'layouts/minimal'), $status);
        }
    }

    private function securityHeaders(Response $response, Request $request): Response
    {
        $response
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->header('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->header('Cross-Origin-Opener-Policy', 'same-origin')
            ->header('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: blob: https:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'");
        if ($request->isSecure()) {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        return $response;
    }
}
