<?php

use App\Support\HomepageMaintenance;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->usePublicPath(__DIR__);

$request = Request::capture();

if (
    $request->getPathInfo() === '/'
    && in_array($request->getMethod(), ['GET', 'HEAD'], true)
    && HomepageMaintenance::enabled()
) {
    (new Response('Service temporarily unavailable.', Response::HTTP_SERVICE_UNAVAILABLE, [
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Cache-Control' => 'no-store',
    ]))->prepare($request)->send();

    return;
}

$kernel = $app->make(Kernel::class);

$response = $kernel->handle($request)->send();

$kernel->terminate($request, $response);
