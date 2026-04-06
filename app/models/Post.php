<?php

declare(strict_types=1);

namespace App\Models;

final class Post extends Model
{
    public function latest(int $limit = 10): array
    {
        return $this->latestPaginated(1, $limit)['items'];
    }

    public function latestPaginated(int $page = 1, int $perPage = 8): array
    {
        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM posts WHERE status = ?', ['published'])['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => $this->db->select(
                    'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                     FROM posts p
                     LEFT JOIN categories c ON c.id = p.category_id
                     LEFT JOIN users u ON u.id = p.author_id
                     WHERE p.status = ?
                     ORDER BY p.published_at DESC
                     LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset,
                    ['published']
                ),
                'pagination' => $pagination,
            ];
        }

        $posts = array_values(array_filter($this->demoRows('posts'), static fn (array $post): bool => ($post['status'] ?? 'draft') === 'published'));
        usort($posts, static fn (array $a, array $b): int => strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? '')));
        $paginated = $this->paginateCollection($posts, $page, $perPage);
        $paginated['items'] = array_map(fn (array $post): array => $this->hydratePost($post), $paginated['items']);
        return $paginated;
    }

    public function allForAdmin(?int $limit = null): array
    {
        return $this->allForAdminPaginated(1, $limit ?? 1000)['items'];
    }

    public function allForAdminPaginated(int $page = 1, int $perPage = 10): array
    {
        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM posts')['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => $this->db->select(
                    'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                     FROM posts p
                     LEFT JOIN categories c ON c.id = p.category_id
                     LEFT JOIN users u ON u.id = p.author_id
                     ORDER BY COALESCE(p.published_at, p.created_at) DESC
                     LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset
                ),
                'pagination' => $pagination,
            ];
        }

        $posts = $this->demoRows('posts');
        usort($posts, static function (array $a, array $b): int {
            $left = (string) ($a['published_at'] ?? $a['created_at'] ?? '');
            $right = (string) ($b['published_at'] ?? $b['created_at'] ?? '');
            return strcmp($right, $left);
        });
        $paginated = $this->paginateCollection($posts, $page, $perPage);
        $paginated['items'] = array_map(fn (array $post): array => $this->hydratePost($post), $paginated['items']);
        return $paginated;
    }

    public function featured(int $limit = 3): array
    {
        $posts = array_values(array_filter($this->latest(20), static fn (array $post): bool => (bool) ($post['is_featured'] ?? false)));
        return array_slice($posts, 0, $limit);
    }

    public function trending(int $limit = 5): array
    {
        $posts = $this->latest(20);
        usort($posts, static fn (array $a, array $b): int => ((int) ($b['views'] ?? 0) <=> (int) ($a['views'] ?? 0)));
        return array_slice($posts, 0, $limit);
    }

    public function findBySlug(string $slug): ?array
    {
        if ($this->usingDatabase()) {
            return $this->db->first(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                 FROM posts p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN users u ON u.id = p.author_id
                 WHERE p.slug = ? AND p.status = ?',
                [$slug, 'published']
            );
        }

        foreach ($this->demoRows('posts') as $post) {
            if (($post['slug'] ?? '') === $slug && ($post['status'] ?? 'draft') === 'published') {
                return $this->hydratePost($post);
            }
        }

        return null;
    }

    public function findById(int $id): ?array
    {
        if ($this->usingDatabase()) {
            return $this->db->first(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                 FROM posts p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN users u ON u.id = p.author_id
                 WHERE p.id = ?',
                [$id]
            );
        }

        foreach ($this->demoRows('posts') as $post) {
            if ((int) ($post['id'] ?? 0) === $id) {
                return $this->hydratePost($post);
            }
        }

        return null;
    }

    public function byCategory(string $categorySlug, int $limit = 10): array
    {
        return $this->byCategoryPaginated($categorySlug, 1, $limit)['items'];
    }

    public function byCategoryPaginated(string $categorySlug, int $page = 1, int $perPage = 12): array
    {
        $category = (new Category())->findBySlug($categorySlug);
        if (!$category) {
            return ['items' => [], 'pagination' => $this->paginationMeta($page, $perPage, 0)];
        }

        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM posts WHERE status = ? AND category_id = ?', ['published', $category['id']])['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => $this->db->select(
                    'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                     FROM posts p
                     LEFT JOIN categories c ON c.id = p.category_id
                     LEFT JOIN users u ON u.id = p.author_id
                     WHERE p.status = ? AND p.category_id = ?
                     ORDER BY p.published_at DESC
                     LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset,
                    ['published', $category['id']]
                ),
                'pagination' => $pagination,
            ];
        }

        $posts = array_values(array_filter($this->demoRows('posts'), fn (array $post): bool => ($post['status'] ?? 'draft') === 'published' && (int) ($post['category_id'] ?? 0) === (int) $category['id']));
        usort($posts, static fn (array $a, array $b): int => strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? '')));
        $paginated = $this->paginateCollection($posts, $page, $perPage);
        $paginated['items'] = array_map(fn (array $post): array => $this->hydratePost($post), $paginated['items']);
        return $paginated;
    }

    public function search(string $term, int $limit = 10): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        if ($this->usingDatabase()) {
            $like = '%' . $term . '%';
            return $this->db->select(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                 FROM posts p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN users u ON u.id = p.author_id
                 WHERE p.status = ? AND (p.title LIKE ? OR p.subtitle LIKE ? OR p.content LIKE ?)
                 ORDER BY p.published_at DESC
                 LIMIT ' . (int) $limit,
                ['published', $like, $like, $like]
            );
        }

        $needle = mb_strtolower($term);
        $matches = array_values(array_filter($this->demoRows('posts'), static function (array $post) use ($needle): bool {
            $haystack = mb_strtolower(((string) ($post['title'] ?? '')) . ' ' . ((string) ($post['subtitle'] ?? '')) . ' ' . strip_tags((string) ($post['content'] ?? '')));
            return str_contains($haystack, $needle) && ($post['status'] ?? 'draft') === 'published';
        }));

        usort($matches, static fn (array $a, array $b): int => strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? '')));
        return array_map(fn (array $post): array => $this->hydratePost($post), array_slice($matches, 0, $limit));
    }

    public function related(array $post, int $limit = 3): array
    {
        $posts = array_values(array_filter($this->byCategory((string) $post['category_slug'], 10), static fn (array $candidate): bool => (int) $candidate['id'] !== (int) $post['id']));
        return array_slice($posts, 0, $limit);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($this->usingDatabase()) {
            $sql = 'SELECT id FROM posts WHERE slug = ?';
            $params = [$slug];
            if ($ignoreId !== null) {
                $sql .= ' AND id != ?';
                $params[] = $ignoreId;
            }

            return $this->db->first($sql, $params) !== null;
        }

        foreach ($this->demoRows('posts') as $post) {
            if (($post['slug'] ?? '') !== $slug) {
                continue;
            }

            if ($ignoreId === null || (int) ($post['id'] ?? 0) !== $ignoreId) {
                return true;
            }
        }

        return false;
    }

    public function create(array $data): int
    {
        $record = $this->normalizePostData($data);

        if ($this->usingDatabase()) {
            $this->db->execute(
                'INSERT INTO posts (title, slug, subtitle, excerpt, content, image, category_id, author_id, views, status, is_featured, published_at, meta_title, meta_description, keywords, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
                [
                    $record['title'],
                    $record['slug'],
                    $record['subtitle'],
                    $record['excerpt'],
                    $record['content'],
                    $record['image'],
                    $record['category_id'],
                    $record['author_id'],
                    $record['views'],
                    $record['status'],
                    $record['is_featured'],
                    $record['published_at'],
                    $record['meta_title'],
                    $record['meta_description'],
                    $record['keywords'],
                ]
            );

            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('posts');
        $id = $this->nextDemoId('posts');
        $record['id'] = $id;
        $record['created_at'] = date('Y-m-d H:i:s');
        $record['updated_at'] = $record['created_at'];
        $rows[] = $record;
        $this->persistDemoRows('posts', $rows);

        return $id;
    }

    public function update(int $id, array $data): bool
    {
        $existing = $this->findById($id);
        if (!$existing) {
            return false;
        }

        $record = $this->normalizePostData(array_merge($existing, $data));

        if ($this->usingDatabase()) {
            return $this->db->execute(
                'UPDATE posts
                 SET title = ?, slug = ?, subtitle = ?, excerpt = ?, content = ?, image = ?, category_id = ?, author_id = ?, status = ?, is_featured = ?, published_at = ?, meta_title = ?, meta_description = ?, keywords = ?, updated_at = NOW()
                 WHERE id = ?',
                [
                    $record['title'],
                    $record['slug'],
                    $record['subtitle'],
                    $record['excerpt'],
                    $record['content'],
                    $record['image'],
                    $record['category_id'],
                    $record['author_id'],
                    $record['status'],
                    $record['is_featured'],
                    $record['published_at'],
                    $record['meta_title'],
                    $record['meta_description'],
                    $record['keywords'],
                    $id,
                ]
            );
        }

        $rows = $this->demoRows('posts');
        foreach ($rows as &$row) {
            if ((int) ($row['id'] ?? 0) !== $id) {
                continue;
            }

            $record['id'] = $id;
            $record['views'] = (int) ($row['views'] ?? 0);
            $record['created_at'] = $row['created_at'] ?? date('Y-m-d H:i:s');
            $record['updated_at'] = date('Y-m-d H:i:s');
            $row = $record;
            $this->persistDemoRows('posts', $rows);
            return true;
        }

        return false;
    }

    public function delete(int $id): bool
    {
        if ($this->usingDatabase()) {
            return $this->db->execute('DELETE FROM posts WHERE id = ?', [$id]);
        }

        $rows = array_values(array_filter($this->demoRows('posts'), static fn (array $row): bool => (int) ($row['id'] ?? 0) !== $id));
        $this->persistDemoRows('posts', $rows);
        return true;
    }

    public function existsInCategory(int $categoryId): bool
    {
        if ($this->usingDatabase()) {
            return $this->db->first('SELECT id FROM posts WHERE category_id = ? LIMIT 1', [$categoryId]) !== null;
        }

        foreach ($this->demoRows('posts') as $post) {
            if ((int) ($post['category_id'] ?? 0) === $categoryId) {
                return true;
            }
        }

        return false;
    }

    public function incrementViews(int $id): void
    {
        if ($this->usingDatabase()) {
            $this->db->execute('UPDATE posts SET views = views + 1 WHERE id = ?', [$id]);
            return;
        }

        $rows = $this->demoRows('posts');
        foreach ($rows as &$row) {
            if ((int) ($row['id'] ?? 0) === $id) {
                $row['views'] = (int) ($row['views'] ?? 0) + 1;
                $this->persistDemoRows('posts', $rows);
                return;
            }
        }
    }

    public function stats(): array
    {
        $posts = $this->allForAdminPaginated(1, 50)['items'];
        return [
            'total_posts' => count($posts),
            'total_views' => array_sum(array_map(static fn (array $post): int => (int) ($post['views'] ?? 0), $posts)),
            'featured_posts' => count(array_filter($posts, static fn (array $post): bool => (bool) ($post['is_featured'] ?? false))),
        ];
    }

    private function normalizePostData(array $data): array
    {
        $title = trim((string) ($data['title'] ?? ''));
        $subtitle = trim((string) ($data['subtitle'] ?? ''));
        $excerpt = trim((string) ($data['excerpt'] ?? ''));
        $content = trim((string) ($data['content'] ?? ''));
        $status = in_array(($data['status'] ?? 'draft'), ['draft', 'published'], true) ? (string) $data['status'] : 'draft';
        $publishedAt = trim((string) ($data['published_at'] ?? ''));
        if ($status === 'published' && $publishedAt === '') {
            $publishedAt = date('Y-m-d H:i:s');
        }

        return [
            'title' => $title,
            'slug' => trim((string) ($data['slug'] ?? '')),
            'subtitle' => $subtitle,
            'excerpt' => $excerpt !== '' ? $excerpt : mb_substr(strip_tags($content), 0, 180),
            'content' => $content,
            'image' => trim((string) ($data['image'] ?? 'assets/images/feature-1.svg')),
            'category_id' => (int) ($data['category_id'] ?? 0),
            'author_id' => (int) ($data['author_id'] ?? 0),
            'views' => (int) ($data['views'] ?? 0),
            'status' => $status,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'published_at' => $publishedAt !== '' ? $publishedAt : null,
            'meta_title' => trim((string) ($data['meta_title'] ?? $title)),
            'meta_description' => trim((string) ($data['meta_description'] ?? ($excerpt !== '' ? $excerpt : mb_substr(strip_tags($content), 0, 180)))),
            'keywords' => trim((string) ($data['keywords'] ?? '')),
        ];
    }

    private function hydratePost(array $post): array
    {
        if (!isset($post['category_name']) || !isset($post['category_slug'])) {
            foreach ((new Category())->all() as $category) {
                if ((int) ($category['id'] ?? 0) === (int) ($post['category_id'] ?? 0)) {
                    $post['category_name'] = $category['name'];
                    $post['category_slug'] = $category['slug'];
                    break;
                }
            }
        }

        if (!isset($post['author_name'])) {
            foreach ((new User())->all() as $user) {
                if ((int) ($user['id'] ?? 0) === (int) ($post['author_id'] ?? 0)) {
                    $post['author_name'] = $user['name'];
                    break;
                }
            }
        }

        return $post;
    }
}
