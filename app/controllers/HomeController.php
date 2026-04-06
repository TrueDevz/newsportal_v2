<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Core\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $postModel = new Post();
        $categoryModel = new Category();
        $settingModel = new Setting();
        $page = max(1, (int) $this->input('page', 1));

        $latest = $postModel->latestPaginated($page, 8);
        $categories = $categoryModel->all();
        $sections = [];

        foreach ($categories as $category) {
            $posts = $postModel->byCategory($category['slug'], 3);
            if ($posts !== []) {
                $sections[] = ['category' => $category, 'posts' => $posts];
            }
        }

        $this->render('home/index', [
            'pageTitle' => config('app.name'),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
            'featuredPosts' => $postModel->featured(),
            'latestPosts' => $latest['items'],
            'latestPagination' => $latest['pagination'],
            'trendingPosts' => $postModel->trending(),
            'categories' => $categories,
            'sections' => $sections,
        ]);
    }
}
