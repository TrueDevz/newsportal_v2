<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use Core\Controller;
use Core\Database;
use Core\Session;

final class UserController extends Controller
{
    public function profile(): void
    {
        $siteUser = Session::get('site_user');
        if (!$siteUser) {
            $this->redirect('login');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        $bookmarks = [];
        if ($db->pdo()) {
            $bookmarkedPostIds = $db->select('SELECT post_id FROM bookmarks WHERE user_id = ? ORDER BY created_at DESC LIMIT 50', [$siteUser['id']]);
            $postModel = new Post();
            foreach ($bookmarkedPostIds as $row) {
                $post = $postModel->findById((int) $row['post_id']);
                if ($post) {
                    $bookmarks[] = $post;
                }
            }
        }

        $this->render('users/profile', [
            'pageTitle' => 'My Profile',
            'siteUser' => $siteUser,
            'bookmarks' => $bookmarks,
            'categories' => (new Category())->all(),
            'success' => Session::pull('profile_success'),
            'error' => Session::pull('profile_error'),
        ]);
    }

    public function toggleBookmark(string $slug): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            $this->redirect('news/' . $slug);
        }

        $siteUser = Session::get('site_user');
        if (!$siteUser) {
            $this->redirect('login');
        }

        $post = (new Post())->findBySlug($slug);
        if (!$post) {
            $this->redirect('/');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        
        if ($db->pdo()) {
            $existing = $db->first('SELECT id FROM bookmarks WHERE user_id = ? AND post_id = ?', [$siteUser['id'], $post['id']]);
            if ($existing) {
                $db->execute('DELETE FROM bookmarks WHERE id = ?', [$existing['id']]);
                Session::flash('news_msg', 'Removed from bookmarks.');
            } else {
                $db->execute('INSERT INTO bookmarks (user_id, post_id, created_at) VALUES (?, ?, NOW())', [$siteUser['id'], $post['id']]);
                Session::flash('news_msg', 'Added to bookmarks.');
            }
        }

        $this->redirect('news/' . $slug);
    }
}
