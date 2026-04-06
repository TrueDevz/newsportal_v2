<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Setting;
use Core\Controller;
use Core\Database;
use Core\Session;

final class PageController extends Controller
{
    public function about(): void
    {
        $this->render('pages/about', [
            'pageTitle' => 'About Us',
            'categories' => (new Category())->all(),
            'settings' => (new Setting())->all(),
            'siteUser' => Session::get('site_user'),
        ]);
    }

    public function contact(): void
    {
        $this->render('pages/contact', [
            'pageTitle' => 'Contact Us',
            'categories' => (new Category())->all(),
            'settings' => (new Setting())->all(),
            'siteUser' => Session::get('site_user'),
            'success' => Session::pull('contact_success'),
            'error' => Session::pull('contact_error'),
        ]);
    }

    public function submitContact(): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('contact_error', 'Invalid security token.');
            $this->redirect('contact');
        }

        $name = trim((string) $this->input('name'));
        $email = trim((string) $this->input('email'));
        $message = trim((string) $this->input('message'));

        if ($name === '' || $email === '' || $message === '') {
            Session::flash('contact_error', 'All fields are required.');
            $this->redirect('contact');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('contact_error', 'Please enter a valid email address.');
            $this->redirect('contact');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $db = new Database($config);
        
        if ($db->pdo()) {
            $db->execute('INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())', [$name, $email, $message]);
        }
        
        Session::flash('contact_success', 'Thank you! Your message has been received.');
        $this->redirect('contact');
    }
}
