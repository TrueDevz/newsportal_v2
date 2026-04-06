<section class="mb-4">
    <div class="surface-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
            <div>
                <div class="text-uppercase text-primary small fw-semibold mb-2">Category</div>
                <h1 class="display-6 fw-bold mb-2"><?= e($category['name']) ?></h1>
                <p class="text-secondary mb-0">Latest reporting and analysis from the <?= e($category['name']) ?> desk.</p>
            </div>
            <a href="<?= e(url()) ?>" class="btn btn-outline-primary">Back to homepage</a>
        </div>
    </div>
</section>

<div class="row g-4">
    <?php if (($posts ?? []) === []): ?>
        <div class="col-12"><div class="empty-state surface-card">No published stories found in this category yet.</div></div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-xl-4">
                <article class="story-card h-100">
                    <img src="<?= e(media_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="category-image">
                    <div class="p-4">
                        <div class="meta-row mb-2"><?= e(date('M d, Y', strtotime((string) $post['published_at']))) ?> · <?= (int) ($post['views'] ?? 0) ?> views</div>
                        <h2 class="h5"><a href="<?= e(url('news/' . $post['slug'])) ?>" class="text-dark"><?= e($post['title']) ?></a></h2>
                        <p class="text-secondary mb-3"><?= e($post['excerpt']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-secondary">By <?= e($post['author_name'] ?? 'Editorial Desk') ?></span>
                            <a href="<?= e(url('news/' . $post['slug'])) ?>" class="btn btn-sm btn-primary">Read</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= render_pagination($pagination ?? []) ?>
