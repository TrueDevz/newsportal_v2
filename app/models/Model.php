<?php

declare(strict_types=1);

namespace App\Models;

use Core\Database;
use Core\Session;

abstract class Model
{
    protected Database $db;
    protected array $demo;

    public function __construct()
    {
        $app = $GLOBALS['app'];
        $this->db = $app->database();

        $baseDemo = $app->config()['demo'] ?? [];
        $sessionDemo = Session::get('_demo_data', []);
        $this->demo = array_replace($baseDemo, is_array($sessionDemo) ? $sessionDemo : []);
    }

    protected function usingDatabase(): bool
    {
        return $this->db->pdo() !== null;
    }

    protected function demoRows(string $key): array
    {
        return array_values($this->demo[$key] ?? []);
    }

    protected function persistDemoRows(string $key, array $rows): void
    {
        $this->demo[$key] = array_values($rows);
        Session::put('_demo_data', $this->demo);
    }

    protected function nextDemoId(string $key): int
    {
        $rows = $this->demoRows($key);
        if ($rows === []) {
            return 1;
        }

        return max(array_map(static fn (array $row): int => (int) ($row['id'] ?? 0), $rows)) + 1;
    }

    protected function paginationMeta(int $page, int $perPage, int $totalItems): array
    {
        $perPage = max(1, $perPage);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = max(1, min($page, $totalPages));
        $from = $totalItems === 0 ? 0 : (($page - 1) * $perPage) + 1;
        $to = min($totalItems, $page * $perPage);

        return [
            'current_page' => $page,
            'per_page' => $perPage,
            'total_items' => $totalItems,
            'total_pages' => $totalPages,
            'has_previous' => $page > 1,
            'has_next' => $page < $totalPages,
            'previous_page' => max(1, $page - 1),
            'next_page' => min($totalPages, $page + 1),
            'from' => $from,
            'to' => $to,
        ];
    }

    protected function paginateCollection(array $items, int $page, int $perPage): array
    {
        $pagination = $this->paginationMeta($page, $perPage, count($items));
        $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

        return [
            'items' => array_slice($items, $offset, $pagination['per_page']),
            'pagination' => $pagination,
        ];
    }
}
