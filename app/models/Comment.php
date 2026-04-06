<?php

declare(strict_types=1);

namespace App\Models;

final class Comment extends Model
{
    public function approvedForPost(int $postId): array
    {
        if ($this->usingDatabase()) {
            return $this->db->select(
                'SELECT c.*, u.name AS user_name
                 FROM comments c
                 LEFT JOIN users u ON u.id = c.user_id
                 WHERE c.post_id = ? AND c.status = ?
                 ORDER BY c.id DESC',
                [$postId, 'approved']
            );
        }

        $comments = array_values(array_filter($this->demoRows('comments'), static fn (array $comment): bool => (int) ($comment['post_id'] ?? 0) === $postId && ($comment['status'] ?? 'pending') === 'approved'));
        usort($comments, static fn (array $a, array $b): int => ((int) ($b['id'] ?? 0) <=> (int) ($a['id'] ?? 0)));
        return array_map(fn (array $comment): array => $this->hydrateComment($comment), $comments);
    }

    public function createPending(array $data): int
    {
        if ($this->usingDatabase()) {
            $this->db->execute('INSERT INTO comments (post_id, user_id, comment, status, created_at) VALUES (?, ?, ?, ?, NOW())', [
                $data['post_id'],
                $data['user_id'],
                $data['comment'],
                'pending',
            ]);

            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('comments');
        $id = $this->nextDemoId('comments');
        $rows[] = [
            'id' => $id,
            'post_id' => (int) $data['post_id'],
            'user_id' => (int) $data['user_id'],
            'comment' => $data['comment'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->persistDemoRows('comments', $rows);

        return $id;
    }

    public function allForAdminPaginated(int $page = 1, int $perPage = 10): array
    {
        if ($this->usingDatabase()) {
            $totalItems = (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM comments')['aggregate'] ?? 0));
            $pagination = $this->paginationMeta($page, $perPage, $totalItems);
            $offset = ($pagination['current_page'] - 1) * $pagination['per_page'];

            return [
                'items' => $this->db->select(
                    'SELECT c.*, u.name AS user_name, p.title AS post_title, p.slug AS post_slug
                     FROM comments c
                     LEFT JOIN users u ON u.id = c.user_id
                     LEFT JOIN posts p ON p.id = c.post_id
                     ORDER BY c.id DESC
                     LIMIT ' . (int) $pagination['per_page'] . ' OFFSET ' . (int) $offset
                ),
                'pagination' => $pagination,
            ];
        }

        $comments = $this->demoRows('comments');
        usort($comments, static fn (array $a, array $b): int => ((int) ($b['id'] ?? 0) <=> (int) ($a['id'] ?? 0)));
        $paginated = $this->paginateCollection($comments, $page, $perPage);
        $paginated['items'] = array_map(fn (array $comment): array => $this->hydrateComment($comment), $paginated['items']);
        return $paginated;
    }

    public function pendingCount(): int
    {
        if ($this->usingDatabase()) {
            return (int) (($this->db->first('SELECT COUNT(*) AS aggregate FROM comments WHERE status = ?', ['pending'])['aggregate'] ?? 0));
        }

        return count(array_filter($this->demoRows('comments'), static fn (array $comment): bool => ($comment['status'] ?? 'pending') === 'pending'));
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return false;
        }

        if ($this->usingDatabase()) {
            return $this->db->execute('UPDATE comments SET status = ? WHERE id = ?', [$status, $id]);
        }

        $rows = $this->demoRows('comments');
        foreach ($rows as &$row) {
            if ((int) ($row['id'] ?? 0) !== $id) {
                continue;
            }

            $row['status'] = $status;
            $this->persistDemoRows('comments', $rows);
            return true;
        }

        return false;
    }

    public function delete(int $id): bool
    {
        if ($this->usingDatabase()) {
            return $this->db->execute('DELETE FROM comments WHERE id = ?', [$id]);
        }

        $rows = array_values(array_filter($this->demoRows('comments'), static fn (array $row): bool => (int) ($row['id'] ?? 0) !== $id));
        $this->persistDemoRows('comments', $rows);
        return true;
    }

    private function hydrateComment(array $comment): array
    {
        if (!isset($comment['user_name'])) {
            foreach ((new User())->all() as $user) {
                if ((int) ($user['id'] ?? 0) === (int) ($comment['user_id'] ?? 0)) {
                    $comment['user_name'] = $user['name'];
                    break;
                }
            }
        }

        if (!isset($comment['post_title']) || !isset($comment['post_slug'])) {
            $post = (new Post())->findById((int) ($comment['post_id'] ?? 0));
            if ($post) {
                $comment['post_title'] = $post['title'];
                $comment['post_slug'] = $post['slug'];
            }
        }

        return $comment;
    }
}
