<?php

declare(strict_types=1);

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = defined('APP_BASE_PATH') ? APP_BASE_PATH : dirname(__DIR__);
        return $path ? $base . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : $base;
    }
}

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        static $loaded = false;

        if (!$loaded) {
            $envFile = base_path('.env');
            if (is_file($envFile)) {
                $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                        continue;
                    }
                    [$name, $value] = array_map('trim', explode('=', $line, 2));
                    $_ENV[$name] = trim($value, "\"'");
                }
            }
            $loaded = true;
        }

        return $_ENV[$key] ?? getenv($key) ?: $default;
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        $config = $GLOBALS['app_config'] ?? [];
        $segments = explode('.', $key);
        $value = $config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('slugify')) {
    function slugify(string $value): string
    {
        $value = trim(mb_strtolower($value));
        $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
        $value = trim($value, '-');
        return $value !== '' ? $value : 'item';
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = '';
        if (!empty($_SERVER['HTTP_HOST'])) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $base = $scheme . '://' . $_SERVER['HTTP_HOST'];
        }

        if ($base === '') {
            $base = rtrim((string) config('app.url', ''), '/');
        }

        $path = '/' . ltrim($path, '/');
        return rtrim($base, '/') . ($path === '/' ? '' : $path);
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return url('public/' . ltrim($path, '/'));
    }
}

if (!function_exists('media_url')) {
    function media_url(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return asset_url('assets/images/feature-1.svg');
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');
        if (str_starts_with($path, 'public/')) {
            return url($path);
        }

        return asset_url($path);
    }
}

if (!function_exists('query_url')) {
    function query_url(array $overrides = []): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $currentQuery = [];
        parse_str((string) parse_url($uri, PHP_URL_QUERY), $currentQuery);
        $query = array_merge($currentQuery, $overrides);
        $query = array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '');

        $queryString = http_build_query($query);
        return $queryString === '' ? $path : $path . '?' . $queryString;
    }
}

if (!function_exists('render_pagination')) {
    function render_pagination(array $pagination): string
    {
        if (($pagination['total_pages'] ?? 1) <= 1) {
            return '';
        }

        $currentPage = (int) ($pagination['current_page'] ?? 1);
        $totalPages = (int) ($pagination['total_pages'] ?? 1);
        $start = max(1, $currentPage - 2);
        $end = min($totalPages, $currentPage + 2);

        $html = '<nav aria-label="Pagination" class="mt-4"><div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">';
        $html .= '<div class="text-secondary small">Showing ' . (int) ($pagination['from'] ?? 0) . '–' . (int) ($pagination['to'] ?? 0) . ' of ' . (int) ($pagination['total_items'] ?? 0) . '</div>';
        $html .= '<ul class="pagination mb-0">';

        $prevClass = !empty($pagination['has_previous']) ? '' : ' disabled';
        $nextClass = !empty($pagination['has_next']) ? '' : ' disabled';
        $html .= '<li class="page-item' . $prevClass . '"><a class="page-link" href="' . e(query_url(['page' => (int) ($pagination['previous_page'] ?? 1)])) . '">Previous</a></li>';

        for ($page = $start; $page <= $end; $page++) {
            $active = $page === $currentPage ? ' active' : '';
            $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e(query_url(['page' => $page])) . '">' . $page . '</a></li>';
        }

        $html .= '<li class="page-item' . $nextClass . '"><a class="page-link" href="' . e(query_url(['page' => (int) ($pagination['next_page'] ?? $totalPages)])) . '">Next</a></li>';
        $html .= '</ul></div></nav>';

        return $html;
    }
}
