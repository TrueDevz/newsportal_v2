<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Settings</h1>
            <p class="text-secondary mb-0">Control site branding, homepage messaging, social links, and ad placements.</p>
        </div>
        <a href="<?= e(url()) ?>" class="btn btn-outline-primary">View site</a>
    </div>
</section>

<?php if (!empty($success)): ?><div class="alert alert-success rounded-4"><?= e($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>

<section class="admin-card p-4 p-lg-5">
    <form action="<?= e(url('admin/settings')) ?>" method="post" class="row g-4">
        <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
        <div class="col-md-6">
            <label class="form-label">Site name</label>
            <input type="text" name="site_name" class="form-control" value="<?= e($settingsForm['site_name'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Tagline</label>
            <input type="text" name="tagline" class="form-control" value="<?= e($settingsForm['tagline'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Meta description</label>
            <textarea name="meta_description" rows="3" class="form-control"><?= e($settingsForm['meta_description'] ?? '') ?></textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Breaking news lines</label>
            <textarea name="breaking_news" rows="5" class="form-control"><?= e($settingsForm['breaking_news'] ?? '') ?></textarea>
            <div class="form-text">Enter one headline per line.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Facebook URL</label>
            <input type="text" name="social_facebook" class="form-control" value="<?= e($settingsForm['social_facebook'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Twitter/X URL</label>
            <input type="text" name="social_twitter" class="form-control" value="<?= e($settingsForm['social_twitter'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Instagram URL</label>
            <input type="text" name="social_instagram" class="form-control" value="<?= e($settingsForm['social_instagram'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Header ad</label>
            <textarea name="ad_header" rows="4" class="form-control"><?= e($settingsForm['ad_header'] ?? '') ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Sidebar ad</label>
            <textarea name="ad_sidebar" rows="4" class="form-control"><?= e($settingsForm['ad_sidebar'] ?? '') ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Inline ad</label>
            <textarea name="ad_inline" rows="4" class="form-control"><?= e($settingsForm['ad_inline'] ?? '') ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save settings</button>
            <a href="<?= e(url('admin/dashboard')) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</section>
