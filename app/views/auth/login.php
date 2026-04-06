<section class="py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="surface-card p-4 p-lg-5">
                <h1 class="display-6 fw-bold mb-2">Sign in</h1>
                <p class="text-secondary mb-4">Sign in to comment faster and manage your discussion activity.</p>
                <?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>
                <form action="<?= e(url('login')) ?>" method="post" class="d-grid gap-3">
                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" value="<?= e($old['email'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Sign in</button>
                </form>
                <div class="mt-4 text-secondary">Need an account? <a href="<?= e(url('register')) ?>">Create one</a></div>
            </div>
        </div>
    </div>
</section>
