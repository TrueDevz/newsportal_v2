<?php

declare(strict_types=1);

namespace Admin\Controllers;

use Core\Controller;
use Core\Database;
use Core\Session;

final class NewsletterController extends Controller
{
    public function index(): void
    {
        $this->guard();
        
        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        $subscribers = [];
        if ($db->pdo()) {
            $subscribers = $db->select('SELECT * FROM subscribers ORDER BY created_at DESC LIMIT 500');
        }

        $this->render('newsletter/index', [
            'pageTitle' => 'Newsletter Subscribers',
            'adminUser' => Session::get('admin_user'),
            'subscribers' => $subscribers,
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function delete(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/newsletter');
        }

        $id = (int) $this->input('id');
        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        if ($db->pdo()) {
            $db->execute('DELETE FROM subscribers WHERE id = ?', [$id]);
            Session::flash('success', 'Subscriber removed successfully.');
        }

        $this->redirect('admin/newsletter');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
