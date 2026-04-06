<?php

declare(strict_types=1);

namespace App\Models;

final class Category extends Model
{
    public function all(): array
    {
        if ($this->usingDatabase()) {
            return $this->db->select('SELECT id, name, slug, parent_id FROM categories ORDER BY name');
        }

        return $this->demoRows('categories');
    }

    public function paginated(int $page = 1, int $perPage = 10): array
    {
        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM categories')['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => $this->db->select('SELECT id, name, slug, parent_id FROM categories ORDER BY name LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset),
                'pagination' => $pagination,
            ];
        }

        $items = $this->all();
        usort($items, static fn (array $a, array $b): int => strcmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? '')));
        return $this->paginateCollection($items, $page, $perPage);
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->all() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public function findById(int $id): ?array
    {
        foreach ($this->all() as $category) {
            if ((int) $category['id'] === $id) {
                return $category;
            }
        }

        return null;
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($this->usingDatabase()) {
            $sql = 'SELECT id FROM categories WHERE slug = ?';
            $params = [$slug];
            if ($ignoreId !== null) {
                $sql .= ' AND id != ?';
                $params[] = $ignoreId;
            }

            return $this->db->first($sql, $params) !== null;
        }

        foreach ($this->all() as $category) {
            if ($category['slug'] !== $slug) {
                continue;
            }

            if ($ignoreId === null || (int) $category['id'] !== $ignoreId) {
                return true;
            }
        }

        return false;
    }

    public function create(array $data): int
    {
        if ($this->usingDatabase()) {
            $this->db->execute('INSERT INTO categories (name, slug, parent_id) VALUES (?, ?, ?)', [
                $data['name'],
                $data['slug'],
                $data['parent_id'] ?: null,
            ]);

            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('categories');
        $id = $this->nextDemoId('categories');
        $rows[] = [
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'parent_id' => $data['parent_id'] ?: null,
        ];
        $this->persistDemoRows('categories', $rows);

        return $id;
    }

    public function update(int $id, array $data): bool
    {
        if ($this->usingDatabase()) {
            return $this->db->execute('UPDATE categories SET name = ?, slug = ?, parent_id = ? WHERE id = ?', [
                $data['name'],
                $data['slug'],
                $data['parent_id'] ?: null,
                $id,
            ]);
        }

        $rows = $this->demoRows('categories');
        foreach ($rows as &$row) {
            if ((int) $row['id'] !== $id) {
                continue;
            }

            $row['name'] = $data['name'];
            $row['slug'] = $data['slug'];
            $row['parent_id'] = $data['parent_id'] ?: null;
            $this->persistDemoRows('categories', $rows);
            return true;
        }

        return false;
    }

    public function delete(int $id): bool
    {
        if ($this->usingDatabase()) {
            return $this->db->execute('DELETE FROM categories WHERE id = ?', [$id]);
        }

        $rows = array_values(array_filter($this->demoRows('categories'), static fn (array $row): bool => (int) ($row['id'] ?? 0) !== $id));
        $this->persistDemoRows('categories', $rows);
        return true;
    }
}
