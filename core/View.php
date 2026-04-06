<?php

declare(strict_types=1);

namespace Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'main', string $namespace = 'app'): void
    {
        $viewRoot = $namespace === 'admin' ? base_path('admin/views') : base_path('app/views');
        $viewFile = $viewRoot . '/' . ltrim($view, '/') . '.php';
        $layoutFile = $viewRoot . '/layouts/' . $layout . '.php';

        if (!is_file($viewFile) || !is_file($layoutFile)) {
            throw new \RuntimeException('View or layout not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }
}
