<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Session;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Session::get('admin_user')) {
            $this->redirect('admin/dashboard');
        }

        $this->render('auth/login', [
            'pageTitle' => 'Admin Login',
            'error' => Session::pull('error'),
            'demoCredentials' => [
                'email' => config('app.admin_email'),
                'password' => config('app.admin_password'),
            ],
        ], 'main', 'admin');
    }

    public function login(): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token. Please try again.');
            $this->redirect('admin');
        }

        $user = (new User())->authenticate((string) $this->input('email'), (string) $this->input('password'));

        if (!$user || !in_array($user['role'], ['admin', 'editor'], true)) {
            Session::flash('error', 'Incorrect login credentials.');
            $this->redirect('admin');
        }

        Session::regenerate();
        Session::put('admin_user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        $this->redirect('admin/dashboard');
    }

    public function logout(): void
    {
        Session::forget('admin_user');
        $this->redirect('admin');
    }
}
