<?php

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Maintenance mode
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoloader composer
require __DIR__.'/../vendor/autoload.php';

// Bootstrap aplikasi
$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var Kernel $kernel */
$kernel = $app->make(Kernel::class);

// Capture request
$request = Request::capture();

// Handle dan kirim response
$response = $kernel->handle($request);
$response->send();

// Terminasi kernel
$kernel->terminate($request, $response);
