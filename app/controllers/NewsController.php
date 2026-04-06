<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Core\Controller;
use Core\Session;

final class NewsController extends Controller
{
    public function show(string $slug): void
    {
        $postModel = new Post();
        $settingModel = new Setting();
        $post = $postModel->findBySlug($slug);

        if (!$post) {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Article Not Found']);
            return;
        }

        $postModel->incrementViews((int) $post['id']);
        $siteUser = Session::get('site_user');

        $this->render('news/show', [
            'pageTitle' => $post['meta_title'] ?? $post['title'],
            'metaDescription' => $post['meta_description'] ?? $post['excerpt'],
            'metaKeywords' => $post['keywords'] ?? '',
            'ogImage' => media_url($post['image'] ?? ''),
            'canonicalUrl' => url('news/' . $post['slug']),
            'post' => $post,
            'relatedPosts' => $postModel->related($post),
            'comments' => config('app.comments_enabled') ? (new Comment())->approvedForPost((int) $post['id']) : [],
            'commentSuccess' => Session::pull('comment_success'),
            'commentError' => Session::pull('comment_error'),
            'commentOld' => Session::pull('comment_old', []),
            'siteUser' => $siteUser,
            'categories' => (new Category())->all(),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
        ]);
    }

    public function comment(string $slug): void
    {
        if (!config('app.comments_enabled')) {
            Session::flash('comment_error', 'Comments are currently disabled.');
            $this->redirect('news/' . $slug . '#comments');
        }

        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('comment_error', 'Invalid security token. Please try again.');
            $this->redirect('news/' . $slug . '#comments');
        }

        $post = (new Post())->findBySlug($slug);
        if (!$post) {
            Session::flash('comment_error', 'Article not found.');
            $this->redirect('news/' . $slug . '#comments');
        }

        $siteUser = Session::get('site_user');
        $name = trim((string) ($siteUser['name'] ?? $this->input('name')));
        $email = trim((string) ($siteUser['email'] ?? $this->input('email')));
        $commentText = trim((string) $this->input('comment'));
        Session::flash('comment_old', ['name' => $name, 'email' => $email, 'comment' => $commentText]);

        if ($name === '' || mb_strlen($name) < 2) {
            Session::flash('comment_error', 'Please enter your name.');
            $this->redirect('news/' . $slug . '#comments');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('comment_error', 'Please enter a valid email address.');
            $this->redirect('news/' . $slug . '#comments');
        }
        if ($commentText === '' || mb_strlen($commentText) < 5) {
            Session::flash('comment_error', 'Please enter a longer comment.');
            $this->redirect('news/' . $slug . '#comments');
        }

        $userId = $siteUser['id'] ?? (new User())->createCommentUser($name, $email);
        (new Comment())->createPending([
            'post_id' => (int) $post['id'],
            'user_id' => (int) $userId,
            'comment' => $commentText,
        ]);

        Session::flash('comment_old', []);
        Session::flash('comment_success', 'Thanks! Your comment has been submitted for moderation.');
        $this->redirect('news/' . $slug . '#comments');
    }
}
