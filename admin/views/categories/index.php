<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Manage Categories</h1>
            <p class="text-secondary mb-0">Organize sections and nested category structures for the newsroom.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(url('admin/posts')) ?>" class="btn btn-outline-primary">Manage posts</a>
            <a href="<?= e(url('admin/categories/create')) ?>" class="btn btn-primary">Create category</a>
        </div>
    </div>
</section>

<?php if (!empty($success)): ?><div class="alert alert-success rounded-4"><?= e($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>

<section class="admin-card p-4 p-lg-5">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Parent</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($categories ?? []) as $category): ?>
                    <?php
                    $parentName = '—';
                    foreach (($allCategories ?? []) as $candidate) {
                        if ((int) ($candidate['id'] ?? 0) === (int) ($category['parent_id'] ?? 0)) {
                            $parentName = $candidate['name'];
                            break;
                        }
                    }
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= e($category['name']) ?></td>
                        <td><?= e($category['slug']) ?></td>
                        <td><?= e($parentName) ?></td>
                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= e(url('category/' . $category['slug'])) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="<?= e(url('admin/categories/' . $category['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="<?= e(url('admin/categories/' . $category['id'] . '/delete')) ?>" method="post" onsubmit="return confirm('Delete this category?');">
                                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= render_pagination($pagination ?? []) ?>
</section>
