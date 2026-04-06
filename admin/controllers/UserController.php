<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Session;

final class UserController extends Controller
{
    public function index(): void
    {
        $this->guard();
        
        $users = (new User())->all();

        $this->render('users/index', [
            'pageTitle' => 'Manage Users',
            'adminUser' => Session::get('admin_user'),
            'users' => $users,
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function updateStatus(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/users');
        }

        $id = (int) $this->input('id');
        $status = (string) $this->input('status');
        
        if (in_array($status, ['active', 'inactive'], true)) {
            $config = require __DIR__ . '/../../config/app.php';
            $db = new \Core\Database($config);
            if ($db->pdo()) {
                $db->execute('UPDATE users SET status = ? WHERE id = ?', [$status, $id]);
            }
            Session::flash('success', 'User status updated successfully.');
        }

        $this->redirect('admin/users');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
