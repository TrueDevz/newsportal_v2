<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use Core\Controller;

final class ApiController extends Controller
{
    public function posts(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $result = (new Post())->latestPaginated($page, 10);
        $this->json([
            'data' => array_map([$this, 'transformPost'], $result['items']),
            'pagination' => $result['pagination'],
        ]);
    }

    public function post(string $slug): void
    {
        $post = (new Post())->findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            $this->json(['message' => 'Post not found']);
            return;
        }

        $this->json(['data' => $this->transformPost($post)]);
    }

    public function categories(): void
    {
        $this->json(['data' => (new Category())->all()]);
    }

    private function transformPost(array $post): array
    {
        return [
            'id' => (int) $post['id'],
            'title' => $post['title'],
            'slug' => $post['slug'],
            'subtitle' => $post['subtitle'] ?? '',
            'excerpt' => $post['excerpt'] ?? '',
            'content' => $post['content'] ?? '',
            'image_url' => media_url($post['image'] ?? ''),
            'category' => [
                'name' => $post['category_name'] ?? '',
                'slug' => $post['category_slug'] ?? '',
            ],
            'author' => $post['author_name'] ?? '',
            'views' => (int) ($post['views'] ?? 0),
            'published_at' => $post['published_at'] ?? null,
            'url' => url('news/' . $post['slug']),
        ];
    }

    private function json(array $payload): void
    {
        header('Content-Type: application/json');
        echo json_encode($payload, JSON_THROW_ON_ERROR);
    }
}
