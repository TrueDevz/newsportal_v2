<?php

declare(strict_types=1);

namespace Core;

final class Application
{
    private Router $router;
    private array $config;
    private Database $database;

    public function __construct(private readonly string $basePath)
    {
        if (!defined('APP_BASE_PATH')) {
            define('APP_BASE_PATH', $basePath);
        }

        $this->config = [
            'app' => require base_path('config/app.php'),
            'database' => require base_path('config/database.php'),
            'demo' => require base_path('config/demo.php'),
        ];

        date_default_timezone_set((string) ($this->config['app']['timezone'] ?? 'UTC'));

        $this->router = new Router();
        $this->database = new Database($this->config['database']);
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function config(): array
    {
        return $this->config;
    }

    public function database(): Database
    {
        return $this->database;
    }

    public function run(string $prefix = ''): void
    {
        $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->router->dispatch($method, $uri, $prefix);
    }
}
