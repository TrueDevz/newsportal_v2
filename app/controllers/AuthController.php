<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Core\Controller;
use Core\Session;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Session::get('site_user')) {
            $this->redirect('');
        }

        $settingModel = new Setting();
        $this->render('auth/login', [
            'pageTitle' => 'Sign In',
            'categories' => (new Category())->all(),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
            'error' => Session::pull('auth_error'),
            'old' => Session::pull('auth_old', []),
        ]);
    }

    public function registerForm(): void
    {
        if (Session::get('site_user')) {
            $this->redirect('');
        }

        $settingModel = new Setting();
        $this->render('auth/register', [
            'pageTitle' => 'Create Account',
            'categories' => (new Category())->all(),
            'settings' => $settingModel->all(),
            'ads' => $settingModel->ads(),
            'error' => Session::pull('auth_error'),
            'old' => Session::pull('auth_old', []),
        ]);
    }

    public function login(): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('auth_error', 'Invalid security token.');
            $this->redirect('login');
        }

        $email = trim((string) $this->input('email'));
        $password = (string) $this->input('password');
        Session::flash('auth_old', ['email' => $email]);

        $user = (new User())->authenticate($email, $password);
        if (!$user) {
            Session::flash('auth_error', 'Incorrect login credentials.');
            $this->redirect('login');
        }

        Session::regenerate();
        Session::put('site_user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);
        Session::flash('auth_old', []);
        $this->redirect('');
    }

    public function register(): void
    {
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('auth_error', 'Invalid security token.');
            $this->redirect('register');
        }

        $name = trim((string) $this->input('name'));
        $email = trim((string) $this->input('email'));
        $password = (string) $this->input('password');
        $confirm = (string) $this->input('password_confirmation');
        Session::flash('auth_old', ['name' => $name, 'email' => $email]);

        if ($name === '' || mb_strlen($name) < 2) {
            Session::flash('auth_error', 'Please enter your full name.');
            $this->redirect('register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('auth_error', 'Please enter a valid email address.');
            $this->redirect('register');
        }
        if ((new User())->findByEmail($email)) {
            Session::flash('auth_error', 'An account with that email already exists.');
            $this->redirect('register');
        }
        if (mb_strlen($password) < 6) {
            Session::flash('auth_error', 'Password must be at least 6 characters.');
            $this->redirect('register');
        }
        if ($password !== $confirm) {
            Session::flash('auth_error', 'Passwords do not match.');
            $this->redirect('register');
        }

        $id = (new User())->register($name, $email, $password);
        Session::regenerate();
        Session::put('site_user', [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'role' => 'author',
        ]);
        Session::flash('auth_old', []);
        $this->redirect('');
    }

    public function logout(): void
    {
        Session::forget('site_user');
        $this->redirect('');
    }
}
