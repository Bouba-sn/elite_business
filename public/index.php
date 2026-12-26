<?php

declare(strict_types=1);

/**
 * ELITE BUSINESS E-COMMERCE
 * Front Controller (public/index.php)
 */

require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\App;
use App\Core\Request;

$app = new App();
$request = Request::capture();
$response = $app->handle($request);
$response->send();
