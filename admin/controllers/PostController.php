<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Core\Controller;
use Core\Session;

final class PostController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $page = max(1, (int) $this->input('page', 1));
        $result = (new Post())->allForAdminPaginated($page, 10);

        $this->render('posts/index', [
            'pageTitle' => 'Manage Posts',
            'adminUser' => Session::get('admin_user'),
            'posts' => $result['items'],
            'pagination' => $result['pagination'],
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function createForm(): void
    {
        $this->guard();
        $this->renderForm('Create Post');
    }

    public function create(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/posts');
        }

        $data = $this->postPayload();
        $errors = [];
        $data['image'] = $this->resolveImagePath($errors, (string) ($data['selected_image'] ?? ''), $data['title']);
        $errors = array_merge($errors, $this->validate($data));
        if ($errors !== []) {
            $this->renderForm('Create Post', $data, $errors);
            return;
        }

        (new Post())->create($data);
        Session::flash('success', 'Post created successfully.');
        $this->redirect('admin/posts');
    }

    public function editForm(string $id): void
    {
        $this->guard();
        $post = (new Post())->findById((int) $id);
        if (!$post) {
            Session::flash('error', 'Post not found.');
            $this->redirect('admin/posts');
        }

        $this->renderForm('Edit Post', $post, [], (int) $id);
    }

    public function update(string $id): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/posts');
        }

        $postId = (int) $id;
        $existing = (new Post())->findById($postId);
        if (!$existing) {
            Session::flash('error', 'Post not found.');
            $this->redirect('admin/posts');
        }

        $data = $this->postPayload();
        $errors = [];
        $fallbackImage = (string) ($data['selected_image'] ?? ($existing['image'] ?? ''));
        $data['image'] = $this->resolveImagePath($errors, $fallbackImage, $data['title'] !== '' ? $data['title'] : (string) ($existing['title'] ?? 'news-image'));
        $errors = array_merge($errors, $this->validate($data, $postId));
        if ($errors !== []) {
            $this->renderForm('Edit Post', array_merge($existing, $data), $errors, $postId);
            return;
        }

        (new Post())->update($postId, $data);
        Session::flash('success', 'Post updated successfully.');
        $this->redirect('admin/posts');
    }

    public function delete(string $id): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/posts');
        }

        (new Post())->delete((int) $id);
        Session::flash('success', 'Post deleted successfully.');
        $this->redirect('admin/posts');
    }

    private function renderForm(string $pageTitle, array $post = [], array $errors = [], ?int $postId = null): void
    {
        $users = array_values(array_filter((new User())->all(), static fn (array $user): bool => in_array($user['role'] ?? '', ['admin', 'editor', 'author'], true) && ($user['status'] ?? 'inactive') === 'active'));
        $mediaItems = (new Media())->paginated(1, 12);

        $this->render('posts/form', [
            'pageTitle' => $pageTitle,
            'adminUser' => Session::get('admin_user'),
            'post' => $post,
            'postId' => $postId,
            'errors' => $errors,
            'categories' => (new Category())->all(),
            'users' => $users,
            'mediaItems' => $mediaItems['items'],
        ], 'main', 'admin');
    }

    private function postPayload(): array
    {
        return [
            'title' => trim((string) $this->input('title')),
            'slug' => trim((string) $this->input('slug')),
            'subtitle' => trim((string) $this->input('subtitle')),
            'excerpt' => trim((string) $this->input('excerpt')),
            'content' => trim((string) $this->input('content')),
            'selected_image' => trim((string) $this->input('selected_image')),
            'category_id' => (int) $this->input('category_id', 0),
            'author_id' => (int) $this->input('author_id', 0),
            'status' => (string) $this->input('status', 'draft'),
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'published_at' => trim((string) $this->input('published_at')),
            'meta_title' => trim((string) $this->input('meta_title')),
            'meta_description' => trim((string) $this->input('meta_description')),
            'keywords' => trim((string) $this->input('keywords')),
        ];
    }

    private function validate(array &$data, ?int $ignoreId = null): array
    {
        $errors = [];
        $data['slug'] = $data['slug'] !== '' ? slugify($data['slug']) : slugify($data['title']);

        if ($data['title'] === '') {
            $errors['title'] = 'Title is required.';
        }

        if ($data['slug'] === '') {
            $errors['slug'] = 'Slug is required.';
        } elseif ((new Post())->slugExists($data['slug'], $ignoreId)) {
            $errors['slug'] = 'Slug must be unique.';
        }

        if ($data['content'] === '') {
            $errors['content'] = 'Content is required.';
        }

        if ($data['category_id'] <= 0 || !(new Category())->findById((int) $data['category_id'])) {
            $errors['category_id'] = 'Please select a valid category.';
        }

        $author = null;
        foreach ((new User())->all() as $user) {
            if ((int) ($user['id'] ?? 0) === (int) $data['author_id']) {
                $author = $user;
                break;
            }
        }
        if (!$author) {
            $errors['author_id'] = 'Please select a valid author.';
        }

        if (!in_array($data['status'], ['draft', 'published'], true)) {
            $errors['status'] = 'Invalid status.';
        }

        return $errors;
    }

    private function resolveImagePath(array &$errors, string $fallbackImage, string $title): string
    {
        $file = $_FILES['image_upload'] ?? null;
        if (!is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        if ((int) ($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errors['image_upload'] = 'Image upload failed. Please try again.';
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        if ((int) ($file['size'] ?? 0) > 5 * 1024 * 1024) {
            $errors['image_upload'] = 'Image must be 5MB or smaller.';
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        $originalName = (string) ($file['name'] ?? '');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $tmpName = (string) ($file['tmp_name'] ?? '');
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpName);
        $extensions = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif'],
            'image/webp' => ['webp'],
            'image/svg+xml' => ['svg'],
        ];

        if (!isset($extensions[$mime]) || !in_array($extension, $extensions[$mime], true)) {
            $errors['image_upload'] = 'Only JPG, PNG, GIF, WEBP, and SVG images are allowed.';
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        if ($mime === 'image/svg+xml') {
            $svg = file_get_contents($tmpName) ?: '';
            if (preg_match('/<script|onload=|onerror=|foreignObject/i', $svg)) {
                $errors['image_upload'] = 'SVG files with scripts or embedded HTML are not allowed.';
                return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
            }
        }

        $relativeDir = 'uploads/' . date('Y/m');
        $targetDir = base_path('public/' . $relativeDir);
        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            $errors['image_upload'] = 'Unable to prepare the upload directory.';
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        $filename = slugify($title !== '' ? $title : 'news-image') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $stored = move_uploaded_file($tmpName, $targetPath);
        if (!$stored && PHP_SAPI === 'cli-server') {
            $stored = copy($tmpName, $targetPath);
        }

        if (!$stored) {
            $errors['image_upload'] = 'Unable to save the uploaded image.';
            return $fallbackImage !== '' ? $fallbackImage : 'assets/images/feature-1.svg';
        }

        $relativePath = $relativeDir . '/' . $filename;
        (new Media())->register($relativePath, $mime);
        return $relativePath;
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
