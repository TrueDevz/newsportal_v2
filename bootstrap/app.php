<?php

declare(strict_types=1);

use Core\Application;
use Core\Session;

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'Core\\' => __DIR__ . '/../core/',
        'App\\' => __DIR__ . '/../app/',
        'Admin\\' => __DIR__ . '/../admin/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    }
});

require_once __DIR__ . '/../core/helpers.php';

$app = new Application(dirname(__DIR__));
$GLOBALS['app'] = $app;
$GLOBALS['app_config'] = $app->config();

Session::start();

return $app;
