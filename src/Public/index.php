<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\Response;
use App\Router;

try {
    $router = new Router($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

    /** @var Response $response */
    $response = $router->dispatch();

    echo $response->send();
} catch (Throwable $e) {
    $response = (new Response(Response::HTTP_INTERNAL_SERVER_ERROR))->setContent('Internal Server Error Occurred');

    echo $response->send();
}
