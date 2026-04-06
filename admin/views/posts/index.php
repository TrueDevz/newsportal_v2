<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Manage Posts</h1>
            <p class="text-secondary mb-0">Create, update, and remove newsroom stories.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(url('admin/categories')) ?>" class="btn btn-outline-primary">Manage categories</a>
            <a href="<?= e(url('admin/posts/create')) ?>" class="btn btn-primary">Create post</a>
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
                    <th>Story</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Published</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($posts ?? []) as $post): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($post['title']) ?></div>
                            <div class="small text-secondary"><?= e($post['slug']) ?></div>
                        </td>
                        <td><?= e($post['category_name'] ?? 'Uncategorized') ?></td>
                        <td><?= e($post['author_name'] ?? '—') ?></td>
                        <td><span class="badge <?= ($post['status'] ?? 'draft') === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(ucfirst($post['status'] ?? 'draft')) ?></span></td>
                        <td><?= number_format((int) ($post['views'] ?? 0)) ?></td>
                        <td>
                            <?php if (!empty($post['published_at'])): ?>
                                <?= e(date('M d, Y', strtotime((string) $post['published_at']))) ?>
                            <?php else: ?>
                                <span class="text-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                <?php if (($post['status'] ?? 'draft') === 'published'): ?>
                                    <a href="<?= e(url('news/' . $post['slug'])) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                <?php endif; ?>
                                <a href="<?= e(url('admin/posts/' . $post['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="<?= e(url('admin/posts/' . $post['id'] . '/delete')) ?>" method="post" onsubmit="return confirm('Delete this post?');">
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
