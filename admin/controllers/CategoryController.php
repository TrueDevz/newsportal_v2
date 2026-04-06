<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Category;
use App\Models\Post;
use Core\Controller;
use Core\Session;

final class CategoryController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $page = max(1, (int) $this->input('page', 1));
        $result = (new Category())->paginated($page, 10);

        $this->render('categories/index', [
            'pageTitle' => 'Manage Categories',
            'adminUser' => Session::get('admin_user'),
            'categories' => $result['items'],
            'allCategories' => (new Category())->all(),
            'pagination' => $result['pagination'],
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function createForm(): void
    {
        $this->guard();
        $this->renderForm('Create Category');
    }

    public function create(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/categories');
        }

        $data = $this->payload();
        $errors = $this->validate($data);
        if ($errors !== []) {
            $this->renderForm('Create Category', $data, $errors);
            return;
        }

        (new Category())->create($data);
        Session::flash('success', 'Category created successfully.');
        $this->redirect('admin/categories');
    }

    public function editForm(string $id): void
    {
        $this->guard();
        $category = (new Category())->findById((int) $id);
        if (!$category) {
            Session::flash('error', 'Category not found.');
            $this->redirect('admin/categories');
        }

        $this->renderForm('Edit Category', $category, [], (int) $id);
    }

    public function update(string $id): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/categories');
        }

        $categoryId = (int) $id;
        $existing = (new Category())->findById($categoryId);
        if (!$existing) {
            Session::flash('error', 'Category not found.');
            $this->redirect('admin/categories');
        }

        $data = $this->payload();
        $errors = $this->validate($data, $categoryId);
        if ($errors !== []) {
            $this->renderForm('Edit Category', array_merge($existing, $data), $errors, $categoryId);
            return;
        }

        (new Category())->update($categoryId, $data);
        Session::flash('success', 'Category updated successfully.');
        $this->redirect('admin/categories');
    }

    public function delete(string $id): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/categories');
        }

        $categoryId = (int) $id;
        if ((new Post())->existsInCategory($categoryId)) {
            Session::flash('error', 'Cannot delete a category that still has posts.');
            $this->redirect('admin/categories');
        }

        (new Category())->delete($categoryId);
        Session::flash('success', 'Category deleted successfully.');
        $this->redirect('admin/categories');
    }

    private function renderForm(string $pageTitle, array $category = [], array $errors = [], ?int $categoryId = null): void
    {
        $categories = array_values(array_filter((new Category())->all(), static fn (array $item): bool => $categoryId === null || (int) $item['id'] !== $categoryId));

        $this->render('categories/form', [
            'pageTitle' => $pageTitle,
            'adminUser' => Session::get('admin_user'),
            'category' => $category,
            'categoryId' => $categoryId,
            'errors' => $errors,
            'categories' => $categories,
        ], 'main', 'admin');
    }

    private function payload(): array
    {
        return [
            'name' => trim((string) $this->input('name')),
            'slug' => trim((string) $this->input('slug')),
            'parent_id' => (int) $this->input('parent_id', 0),
        ];
    }

    private function validate(array &$data, ?int $ignoreId = null): array
    {
        $errors = [];
        $data['slug'] = $data['slug'] !== '' ? slugify($data['slug']) : slugify($data['name']);
        $data['parent_id'] = $data['parent_id'] > 0 ? $data['parent_id'] : null;

        if ($data['name'] === '') {
            $errors['name'] = 'Name is required.';
        }

        if ((new Category())->slugExists($data['slug'], $ignoreId)) {
            $errors['slug'] = 'Slug must be unique.';
        }

        if ($data['parent_id'] !== null && !(new Category())->findById((int) $data['parent_id'])) {
            $errors['parent_id'] = 'Please select a valid parent category.';
        }

        return $errors;
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
