<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Moderate Comments</h1>
            <p class="text-secondary mb-0">Review pending feedback, approve useful discussion, and reject or delete unwanted entries.</p>
        </div>
        <a href="<?= e(url('admin/dashboard')) ?>" class="btn btn-outline-primary">Back to dashboard</a>
    </div>
</section>

<?php if (!empty($success)): ?><div class="alert alert-success rounded-4"><?= e($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>

<section class="admin-card p-4 p-lg-5">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Comment</th>
                    <th>User</th>
                    <th>Article</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($comments ?? []) as $comment): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold text-truncate" style="max-width: 340px;"><?= e($comment['comment']) ?></div>
                            <div class="small text-secondary">#<?= (int) $comment['id'] ?></div>
                        </td>
                        <td><?= e($comment['user_name'] ?? 'Reader') ?></td>
                        <td>
                            <?php if (!empty($comment['post_slug'])): ?>
                                <a href="<?= e(url('news/' . $comment['post_slug'])) ?>" target="_blank" rel="noreferrer"><?= e($comment['post_title'] ?? 'View article') ?></a>
                            <?php else: ?>
                                <span class="text-secondary">Unknown article</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $status = $comment['status'] ?? 'pending'; ?>
                            <span class="badge <?= $status === 'approved' ? 'text-bg-success' : ($status === 'rejected' ? 'text-bg-danger' : 'text-bg-warning') ?>"><?= e(ucfirst($status)) ?></span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                <form action="<?= e(url('admin/comments/' . $comment['id'] . '/approve')) ?>" method="post">
                                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Approve</button>
                                </form>
                                <form action="<?= e(url('admin/comments/' . $comment['id'] . '/reject')) ?>" method="post">
                                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Reject</button>
                                </form>
                                <form action="<?= e(url('admin/comments/' . $comment['id'] . '/delete')) ?>" method="post" onsubmit="return confirm('Delete this comment?');">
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
