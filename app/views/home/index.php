<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <?php if (($featuredPosts ?? []) !== []): $lead = $featuredPosts[0]; ?>
            <article class="hero-card position-relative h-100">
                <img src="<?= e(media_url($lead['image'])) ?>" alt="<?= e($lead['title']) ?>" class="story-image">
                <div class="hero-overlay position-absolute bottom-0 start-0 end-0 p-4 p-lg-5">
                    <div class="mb-2">
                        <a class="tag-link" href="<?= e(url('category/' . $lead['category_slug'])) ?>"><?= e($lead['category_name']) ?></a>
                    </div>
                    <h1 class="display-6 fw-bold mb-3"><?= e($lead['title']) ?></h1>
                    <p class="lead mb-3"><?= e($lead['subtitle']) ?></p>
                    <div class="meta-row text-light mb-3">By <?= e($lead['author_name'] ?? 'Editorial Desk') ?> · <?= e(date('M d, Y', strtotime((string) $lead['published_at']))) ?> · <?= (int) ($lead['views'] ?? 0) ?> views</div>
                    <a class="btn btn-light btn-lg" href="<?= e(url('news/' . $lead['slug'])) ?>">Read full story</a>
                </div>
            </article>
        <?php endif; ?>
    </div>
    <div class="col-lg-4">
        <div class="sidebar-card p-4 h-100">
            <div class="section-title">
                <h2 class="h4 mb-0">Trending Now</h2>
            </div>
            <div class="d-grid gap-3">
                <?php foreach (($trendingPosts ?? []) as $item): ?>
                    <a href="<?= e(url('news/' . $item['slug'])) ?>" class="d-flex gap-3 align-items-start text-reset">
                        <img src="<?= e(media_url($item['image'])) ?>" alt="<?= e($item['title']) ?>" width="96" height="72" class="rounded-3 object-fit-cover flex-shrink-0">
                        <div>
                            <div class="small text-primary mb-1"><?= e($item['category_name']) ?></div>
                            <div class="fw-semibold"><?= e($item['title']) ?></div>
                            <div class="meta-row mt-1"><?= (int) ($item['views'] ?? 0) ?> views</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php if (($ads['sidebar']['code'] ?? null) || isset($ads[1]['code'])): ?>
                <div class="alert alert-primary mt-4 mb-0 border-0 rounded-4"><?= e($ads['sidebar']['code'] ?? $ads[1]['code']) ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="mb-5">
    <div class="section-title">
        <h2 class="h3 mb-0">Latest News</h2>
        <span class="text-secondary">Fresh reporting across the newsroom</span>
    </div>
    <div class="row g-4">
        <?php foreach (($latestPosts ?? []) as $post): ?>
            <div class="col-md-6 col-xl-3">
                <article class="story-card h-100">
                    <img src="<?= e(media_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="story-image">
                    <div class="p-3 p-lg-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <a class="tag-link" href="<?= e(url('category/' . $post['category_slug'])) ?>"><?= e($post['category_name']) ?></a>
                            <?php if (!empty($post['is_featured'])): ?><span class="badge text-bg-warning">Featured</span><?php endif; ?>
                        </div>
                        <h3 class="h5"><a href="<?= e(url('news/' . $post['slug'])) ?>" class="text-dark"><?= e($post['title']) ?></a></h3>
                        <p class="text-secondary mb-3"><?= e($post['excerpt']) ?></p>
                        <div class="meta-row">By <?= e($post['author_name'] ?? 'Editorial Desk') ?> · <?= e(date('M d, Y', strtotime((string) $post['published_at']))) ?></div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?= render_pagination($latestPagination ?? []) ?>
</section>

<section class="mb-5">
    <div class="section-title">
        <h2 class="h3 mb-0">Category Highlights</h2>
        <span class="text-secondary">Top stories by section</span>
    </div>
    <div class="row g-4">
        <?php foreach (($sections ?? []) as $section): ?>
            <div class="col-lg-6">
                <div class="category-panel p-4 h-100">
                    <div class="section-title">
                        <h3 class="h4 mb-0"><?= e($section['category']['name']) ?></h3>
                        <a href="<?= e(url('category/' . $section['category']['slug'])) ?>">View all</a>
                    </div>
                    <div class="d-grid gap-3">
                        <?php foreach ($section['posts'] as $sectionPost): ?>
                            <article class="d-flex gap-3 align-items-start">
                                <img src="<?= e(media_url($sectionPost['image'])) ?>" alt="<?= e($sectionPost['title']) ?>" width="110" height="82" class="rounded-3 object-fit-cover flex-shrink-0">
                                <div>
                                    <h4 class="h6 mb-1"><a class="text-dark" href="<?= e(url('news/' . $sectionPost['slug'])) ?>"><?= e($sectionPost['title']) ?></a></h4>
                                    <p class="text-secondary small mb-1"><?= e($sectionPost['excerpt']) ?></p>
                                    <div class="meta-row"><?= e(date('M d, Y', strtotime((string) $sectionPost['published_at']))) ?></div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
