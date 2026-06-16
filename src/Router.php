<?php

declare(strict_types=1);

namespace App;

use App\Controllers\UrlController;

class Router
{
    private array $routes = [
        'GET' => [
            '/' => UrlController::class . '@index',
            '/{code}' => UrlController::class . '@redirect',
        ],
        'POST' => [
            '/' => UrlController::class . '@create',
        ]
    ];

    public function __construct(
        readonly private string $requestMethod,
        readonly private string $requestUri,
    )
    {
    }

    public function dispatch(): ResponseInterface
    {
        $path = strtok($this->requestUri, '?');

        foreach ($this->routes[$this->requestMethod] as $route => $handler) {
            $params = $this->match($route, $path);

            if ($params === null) {
                continue;
            }

            if (is_string($handler) && str_contains($handler, '@')) {
                [$controller, $method] = explode('@', $handler);

                return (new $controller())->$method(...$params);
            }

            if (is_callable($handler)) {
                return $handler(...$params);
            }
        }

        return (new Response(Response::HTTP_NOT_FOUND))->setContent('Page Not Found');
    }

    /**
     * AI WRITTEN - Prompt write a function that matches {code} in the route to be parsed into the called function.
     *
     * Returns an array of named params if the route matches, or null otherwise.
     */
    private function match(string $route, string $path): ?array
    {
        $pattern = preg_replace('#\{(\w+)}#', '(?P<$1>[^/]+)', $route);

        if (!preg_match('#^' . $pattern . '$#', $path, $matches)) {
            return null;
        }

        return array_filter(
            $matches,
            static fn (int|string $key) => is_string($key),
            ARRAY_FILTER_USE_KEY
        );
    }
}
