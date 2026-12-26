<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Thrown by controllers when validation fails; turned into a redirect-back (HTML)
 * or a 422 JSON response (AJAX) by the kernel.
 */
final class ValidationException extends \RuntimeException
{
    public function __construct(private array $errors, string $message = 'Les données envoyées sont invalides.')
    {
        parent::__construct($message, 422);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
