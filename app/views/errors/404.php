<section class="py-5">
    <div class="surface-card p-4 p-lg-5 text-center">
        <div class="display-2 fw-bold text-primary mb-3">404</div>
        <h1 class="display-6 fw-bold mb-3"><?= e($pageTitle ?? 'Page not found') ?></h1>
        <p class="text-secondary mb-4">The page you requested could not be located. It may have been moved, deleted, or the URL may be incorrect.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a class="btn btn-primary" href="<?= e(url()) ?>">Go to homepage</a>
            <a class="btn btn-outline-primary" href="<?= e(url('search')) ?>">Search articles</a>
        </div>
    </div>
</section>
