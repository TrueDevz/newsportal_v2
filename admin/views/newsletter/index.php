<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Newsletter Subscribers</h1>
            <p class="text-secondary mb-0">Manage users who opted in to receive email updates.</p>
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
                    <th>Email</th>
                    <th>Status</th>
                    <th>Subscribed On</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($subscribers ?? []) as $subscriber): ?>
                    <tr>
                        <td><div class="fw-semibold"><?= e($subscriber['email']) ?></div></td>
                        <td><span class="badge text-bg-<?= $subscriber['status'] === 'active' ? 'success' : 'secondary' ?> text-uppercase"><?= e($subscriber['status']) ?></span></td>
                        <td><?= e(date('M d, Y', strtotime((string) $subscriber['created_at']))) ?></td>
                        <td class="text-end">
                            <form action="<?= e(url('admin/newsletter/delete')) ?>" method="post" class="d-inline-block" onsubmit="return confirm('Remove this subscriber?');">
                                <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= e($subscriber['id']) ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($subscribers)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">No subscribers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
