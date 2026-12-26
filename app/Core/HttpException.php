<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Exception carrying an HTTP status code (404, 403, 419...).
 */
class HttpException extends RuntimeException
{
    public function __construct(private int $status, string $message = '')
    {
        parent::__construct($message, $status);
    }

    public function getStatus(): int
    {
        return $this->status;
    }
}
