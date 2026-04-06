<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Manage Users</h1>
            <p class="text-secondary mb-0">View registered users, editors, and authors.</p>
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
                    <th>Username / Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($users ?? []) as $user): ?>
                    <tr>
                        <td><div class="fw-semibold"><?= e($user['name']) ?></div></td>
                        <td><?= e($user['email']) ?></td>
                        <td><span class="badge text-bg-secondary text-uppercase"><?= e($user['role']) ?></span></td>
                        <td>
                            <?php if (($user['status'] ?? 'active') === 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ((int)$adminUser['id'] !== (int)$user['id']): ?>
                                <form action="<?= e(url('admin/users/status')) ?>" method="post" class="d-inline-block">
                                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= e($user['id']) ?>">
                                    <input type="hidden" name="status" value="<?= ($user['status'] ?? 'active') === 'active' ? 'inactive' : 'active' ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Toggle Status</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
