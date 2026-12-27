<?php

declare(strict_types=1);

/**
 * Root Front Controller (works directly in InfinityFree htdocs/ even without public/index.php).
 */
require_once __DIR__ . '/app/bootstrap.php';

use App\Core\App;
use App\Core\Request;

$app = new App();
$request = Request::capture();
$response = $app->handle($request);
$response->send();
