<section class="py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="surface-card p-4 p-lg-5">
                <h1 class="display-6 fw-bold mb-2">Create account</h1>
                <p class="text-secondary mb-4">Register to save your identity for comments and future reader features.</p>
                <?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>
                <form action="<?= e(url('register')) ?>" method="post" class="row g-3">
                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                    <div class="col-md-6">
                        <label class="form-label">Full name</label>
                        <input type="text" name="name" class="form-control form-control-lg" value="<?= e($old['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" value="<?= e($old['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-lg">Create account</button>
                    </div>
                </form>
                <div class="mt-4 text-secondary">Already have an account? <a href="<?= e(url('login')) ?>">Sign in</a></div>
            </div>
        </div>
    </div>
</section>
