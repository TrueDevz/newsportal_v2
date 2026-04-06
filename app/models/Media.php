<?php

declare(strict_types=1);

namespace App\Models;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

final class Media extends Model
{
    public function all(): array
    {
        if ($this->usingDatabase()) {
            $rows = $this->db->select('SELECT id, file_path, type, created_at FROM media ORDER BY id DESC');
            return array_map(fn (array $row): array => $this->hydrateMedia($row), $rows);
        }

        $items = [];
        foreach ($this->defaultDemoMedia() as $row) {
            $items[$row['file_path']] = $row;
        }
        foreach ($this->demoRows('media') as $row) {
            $items[$row['file_path']] = $row;
        }

        $items = array_values($items);
        usort($items, static fn (array $a, array $b): int => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
        return array_map(fn (array $row): array => $this->hydrateMedia($row), $items);
    }

    public function paginated(int $page = 1, int $perPage = 12): array
    {
        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM media')['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => array_map(fn (array $row): array => $this->hydrateMedia($row), $this->db->select('SELECT id, file_path, type, created_at FROM media ORDER BY id DESC LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset)),
                'pagination' => $pagination,
            ];
        }

        return $this->paginateCollection($this->all(), $page, $perPage);
    }

    public function register(string $path, string $mimeType): int
    {
        if ($this->usingDatabase()) {
            $existing = $this->db->first('SELECT id FROM media WHERE file_path = ?', [$path]);
            if ($existing) {
                return (int) $existing['id'];
            }

            $this->db->execute('INSERT INTO media (file_path, type, created_at) VALUES (?, ?, NOW())', [$path, $mimeType]);
            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('media');
        foreach ($rows as $row) {
            if (($row['file_path'] ?? '') === $path) {
                return (int) ($row['id'] ?? 0);
            }
        }

        $id = $this->nextDemoId('media');
        $rows[] = [
            'id' => $id,
            'file_path' => $path,
            'type' => $mimeType,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->persistDemoRows('media', $rows);
        return $id;
    }

    public function deleteByPath(string $path): bool
    {
        $path = ltrim(str_replace('\\', '/', trim($path)), '/');
        if ($path === '' || !str_starts_with($path, 'uploads/')) {
            return false;
        }

        $fullPath = base_path('public/' . $path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }

        if ($this->usingDatabase()) {
            return $this->db->execute('DELETE FROM media WHERE file_path = ?', [$path]);
        }

        $rows = array_values(array_filter($this->demoRows('media'), static fn (array $row): bool => ($row['file_path'] ?? '') !== $path));
        $this->persistDemoRows('media', $rows);
        return true;
    }

    private function hydrateMedia(array $row): array
    {
        $row['url'] = media_url((string) ($row['file_path'] ?? ''));
        $row['deletable'] = str_starts_with((string) ($row['file_path'] ?? ''), 'uploads/');
        return $row;
    }

    private function defaultDemoMedia(): array
    {
        $files = [];
        $roots = [base_path('public/assets/images'), base_path('public/uploads')];
        $id = 1;

        foreach ($roots as $root) {
            if (!is_dir($root)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }

                $path = str_replace('\\', '/', substr($file->getPathname(), strlen(base_path('public')) + 1));
                $files[] = [
                    'id' => $id++,
                    'file_path' => $path,
                    'type' => mime_content_type($file->getPathname()) ?: 'application/octet-stream',
                    'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }
        }

        usort($files, static fn (array $a, array $b): int => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
        return $files;
    }
}
