<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Core\Controller;
use Core\Session;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->guard();

        $postModel = new Post();
        $stats = $postModel->stats();
        $stats['total_categories'] = count((new Category())->all());
        $stats['total_users'] = count((new User())->all());
        $stats['pending_comments'] = (new Comment())->pendingCount();

        $this->render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'adminUser' => Session::get('admin_user'),
            'stats' => $stats,
            'recentPosts' => $postModel->latest(5),
        ], 'main', 'admin');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
