<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\ValidationException;
use App\Core\Validator;
use App\Core\View;

/**
 * Base controller with rendering, JSON and validation helpers.
 */
abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/app', int $status = 200): Response
    {
        return Response::html(View::render($view, $data, $layout), $status);
    }

    protected function json(array $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $to): Response
    {
        return Response::redirect($to);
    }

    protected function back(): Response
    {
        return Response::back();
    }

    protected function success(string $message): void
    {
        Session::flash('success', $message);
    }

    protected function error(string $message): void
    {
        Session::flash('error', $message);
    }

    /**
     * Validates input and returns only the validated fields.
     * @throws ValidationException
     */
    protected function validate(Request $request, array $rules, array $labels = []): array
    {
        $v = Validator::make($request->all(), $rules, $labels);
        if ($v->fails()) {
            throw new ValidationException($v->errors());
        }
        return $v->validated();
    }

    protected function abort(int $status, string $message = ''): never
    {
        throw new HttpException($status, $message ?: match ($status) {
            403 => 'Accès refusé.',
            404 => 'Page introuvable.',
            default => 'Erreur.',
        });
    }
}
