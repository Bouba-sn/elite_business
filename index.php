<?php

declare(strict_types=1);

/**
 * Root Front Controller Bridge (for shared hosting like InfinityFree where
 * the webroot is htdocs/ and cannot be pointed directly to /public).
 */
require __DIR__ . '/public/index.php';
