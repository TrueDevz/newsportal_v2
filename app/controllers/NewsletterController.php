<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Database;
use Core\Session;

final class NewsletterController extends Controller
{
    public function subscribe(): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('newsletter_msg', 'Invalid request.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        $email = trim((string) $this->input('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('newsletter_msg', 'Invalid email address.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        
        if ($db->pdo()) {
            $existing = $db->first('SELECT id FROM subscribers WHERE email = ?', [$email]);
            if (!$existing) {
                $db->execute('INSERT INTO subscribers (email, status, created_at) VALUES (?, ?, NOW())', [$email, 'active']);
            }
        }
        
        Session::flash('newsletter_msg', 'Subscribed successfully!');
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}
