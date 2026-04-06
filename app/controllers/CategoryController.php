<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Core\Controller;

final class CategoryController extends Controller
{
    public function show(string $slug): void
    {
        $category = (new Category())->findBySlug($slug);
        if (!$category) {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Category Not Found']);
            return;
        }

        $settingModel = new Setting();
        $page = max(1, (int) $this->input('page', 1));
        $postResult = (new Post())->byCategoryPaginated($slug, $page, 12);

        $this->render('category/show', [
            'pageTitle' => $category['name'] . ' News',
            'category' => $category,
            'posts' => $postResult['items'],
            'pagination' => $postResult['pagination'],
            'categories' => (new Category())->all(),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
        ]);
    }
}
