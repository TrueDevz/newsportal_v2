<div class="login-shell d-flex align-items-center justify-content-center p-4 rounded-4">
    <div class="login-card w-100">
        <div class="surface-card p-4 p-lg-5">
            <div class="mb-4">
                <div class="text-uppercase text-primary small fw-semibold mb-2">Admin Panel</div>
                <h1 class="h2 fw-bold mb-2">Sign in</h1>
                <p class="text-secondary mb-0">Use your administrator or editor credentials to access the dashboard.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger rounded-4"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="<?= e(url('admin/login')) ?>" method="post" class="d-grid gap-3">
                <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" class="form-control form-control-lg" required value="<?= e($demoCredentials['email'] ?? '') ?>">
                </div>
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" class="form-control form-control-lg" required value="<?= e($demoCredentials['password'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Log in</button>
            </form>

            <div class="alert alert-light border rounded-4 mt-4 mb-0">
                <div class="fw-semibold mb-1">Demo access</div>
                <div>Email: <code><?= e($demoCredentials['email'] ?? '') ?></code></div>
                <div>Password: <code><?= e($demoCredentials['password'] ?? '') ?></code></div>
            </div>
        </div>
    </div>
</div>
