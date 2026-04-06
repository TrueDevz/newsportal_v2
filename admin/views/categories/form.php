<?php
$isEditing = !empty($categoryId);
$action = $isEditing ? url('admin/categories/' . $categoryId . '/edit') : url('admin/categories/create');
?>
<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2"><?= e($pageTitle) ?></h1>
            <p class="text-secondary mb-0">Create or update editorial categories and optional parent relationships.</p>
        </div>
        <a href="<?= e(url('admin/categories')) ?>" class="btn btn-outline-primary">Back to categories</a>
    </div>
</section>

<section class="admin-card p-4 p-lg-5">
    <form action="<?= e($action) ?>" method="post" class="row g-4">
        <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">

        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control<?= !empty($errors['name']) ? ' is-invalid' : '' ?>" value="<?= e($category['name'] ?? '') ?>" required>
            <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control<?= !empty($errors['slug']) ? ' is-invalid' : '' ?>" value="<?= e($category['slug'] ?? '') ?>" placeholder="auto-generated-from-name">
            <?php if (!empty($errors['slug'])): ?><div class="invalid-feedback"><?= e($errors['slug']) ?></div><?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label">Parent category</label>
            <select name="parent_id" class="form-select<?= !empty($errors['parent_id']) ? ' is-invalid' : '' ?>">
                <option value="0">No parent</option>
                <?php foreach (($categories ?? []) as $item): ?>
                    <option value="<?= (int) $item['id'] ?>" <?= (int) ($category['parent_id'] ?? 0) === (int) $item['id'] ? 'selected' : '' ?>><?= e($item['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['parent_id'])): ?><div class="invalid-feedback"><?= e($errors['parent_id']) ?></div><?php endif; ?>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $isEditing ? 'Save changes' : 'Create category' ?></button>
            <a href="<?= e(url('admin/categories')) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</section>
