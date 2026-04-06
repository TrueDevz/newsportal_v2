<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Comment;
use Core\Controller;
use Core\Session;

final class CommentController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $page = max(1, (int) $this->input('page', 1));
        $result = (new Comment())->allForAdminPaginated($page, 10);

        $this->render('comments/index', [
            'pageTitle' => 'Moderate Comments',
            'adminUser' => Session::get('admin_user'),
            'comments' => $result['items'],
            'pagination' => $result['pagination'],
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function approve(string $id): void
    {
        $this->updateStatus((int) $id, 'approved', 'Comment approved.');
    }

    public function reject(string $id): void
    {
        $this->updateStatus((int) $id, 'rejected', 'Comment rejected.');
    }

    public function delete(string $id): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/comments');
        }

        (new Comment())->delete((int) $id);
        Session::flash('success', 'Comment deleted.');
        $this->redirect('admin/comments');
    }

    private function updateStatus(int $id, string $status, string $message): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/comments');
        }

        (new Comment())->updateStatus($id, $status);
        Session::flash('success', $message);
        $this->redirect('admin/comments');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
