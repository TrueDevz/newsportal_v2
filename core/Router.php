<?php

declare(strict_types=1);

namespace Core;

final class Router
{
    /** @var array<string, array<int, array{pattern:string, handler:mixed}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $pattern, mixed $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, mixed $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, mixed $handler): void
    {
        $this->routes[$method][] = [
            'pattern' => '/' . trim($pattern, '/'),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri, string $prefix = ''): void
    {
        $normalizedUri = '/' . trim($uri, '/');
        $normalizedPrefix = trim($prefix, '/');

        if ($normalizedPrefix !== '' && str_starts_with($normalizedUri, '/' . $normalizedPrefix)) {
            $normalizedUri = substr($normalizedUri, strlen('/' . $normalizedPrefix)) ?: '/';
        }

        $normalizedUri = $normalizedUri === '' ? '/' : $normalizedUri;

        foreach ($this->routes[$method] ?? [] as $route) {
            $regex = preg_replace('#\\{([a-zA-Z_][a-zA-Z0-9_]*)\\}#', '(?P<$1>[^/]+)', $route['pattern']);
            $regex = '#^' . ($regex === '/' ? '/?' : rtrim($regex, '/')) . '/?$#';

            if (!preg_match($regex, $normalizedUri, $matches)) {
                continue;
            }

            $params = array_filter($matches, static fn ($key) => !is_int($key), ARRAY_FILTER_USE_KEY);
            $this->invokeHandler($route['handler'], $params);
            return;
        }

        http_response_code(404);
        View::render('errors/404', ['pageTitle' => 'Page Not Found'], 'main', 'app');
    }

    private function invokeHandler(mixed $handler, array $params = []): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            $instance = new $class();
            call_user_func_array([$instance, $method], $params);
        }
    }
}
