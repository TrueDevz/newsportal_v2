<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Media;
use Core\Controller;
use Core\Session;

final class MediaController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $page = max(1, (int) $this->input('page', 1));
        $result = (new Media())->paginated($page, 15);

        $this->render('media/index', [
            'pageTitle' => 'Media Library',
            'adminUser' => Session::get('admin_user'),
            'mediaItems' => $result['items'],
            'pagination' => $result['pagination'],
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function upload(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/media');
        }

        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Failed to upload file.');
            $this->redirect('admin/media');
        }

        $file = $_FILES['file'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'], true)) {
            Session::flash('error', 'Invalid file type.');
            $this->redirect('admin/media');
        }

        $uploadDir = __DIR__ . '/../../../public/assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid('media_', true) . '.' . $extension;
        $target = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $relativePath = 'assets/uploads/' . $filename;
            $type = mime_content_type($target) ?: 'application/octet-stream';

            $config = require __DIR__ . '/../../config/app.php';
            $db = new \Core\Database($config);
            if ($db->pdo()) {
                $db->execute('INSERT INTO media (file_path, type, created_at) VALUES (?, ?, NOW())', [$relativePath, $type]);
            }
            Session::flash('success', 'File uploaded successfully.');
        } else {
            Session::flash('error', 'Could not save the uploaded file.');
        }

        $this->redirect('admin/media');
    }

    public function delete(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/media');
        }

        $path = trim((string) $this->input('file_path'));
        if (!(new Media())->deleteByPath($path)) {
            Session::flash('error', 'This media file cannot be deleted.');
            $this->redirect('admin/media');
        }

        Session::flash('success', 'Media file deleted.');
        $this->redirect('admin/media');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
