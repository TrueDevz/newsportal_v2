<div class="row justify-content-center">
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-4">Contact Us</h1>
        <p class="text-secondary mb-4">Have a news tip, suggestion, or question? Send us a message using the form below, and our editorial team will get back to you.</p>

        <?php if (!empty($success)): ?><div class="alert alert-success rounded-4 border-0"><?= e($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-danger rounded-4 border-0"><?= e($error) ?></div><?php endif; ?>

        <div class="surface-card p-4 p-lg-5">
            <form action="<?= e(url('contact/submit')) ?>" method="post">
                <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                
                <div class="mb-3">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Your Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Message</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2">Send Message</button>
            </form>
        </div>
    </div>
</div>
