<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Core\Controller;

final class SearchController extends Controller
{
    public function index(): void
    {
        $query = trim((string) $this->input('q', ''));
        $results = $query === '' ? [] : (new Post())->search($query, 12);
        $settingModel = new Setting();

        $this->render('search/index', [
            'pageTitle' => $query === '' ? 'Search' : 'Search: ' . $query,
            'query' => $query,
            'results' => $results,
            'categories' => (new Category())->all(),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
        ]);
    }

    public function suggest(): void
    {
        $query = trim((string) $this->input('q', ''));
        $results = array_map(static fn (array $post): array => [
            'title' => $post['title'],
            'url' => url('news/' . $post['slug']),
        ], (new Post())->search($query, 5));

        header('Content-Type: application/json');
        echo json_encode(['results' => $results], JSON_THROW_ON_ERROR);
    }
}
