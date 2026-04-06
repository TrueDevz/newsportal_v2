<section class="mb-4">
    <div class="surface-card p-4 p-lg-5">
        <h1 class="display-6 fw-bold mb-2">Search the newsroom</h1>
        <p class="text-secondary mb-0">Find stories by title, subtitle, or article content.</p>
    </div>
</section>

<section class="search-card p-4 p-lg-5">
    <form action="<?= e(url('search')) ?>" method="get" class="row g-3 align-items-end mb-4">
        <div class="col-lg-10">
            <label for="search-query" class="form-label">Search query</label>
            <input id="search-query" type="search" name="q" class="form-control form-control-lg" value="<?= e($query ?? '') ?>" placeholder="Search for politics, AI, sports...">
        </div>
        <div class="col-lg-2 d-grid">
            <button class="btn btn-primary btn-lg" type="submit">Search</button>
        </div>
    </form>

    <?php if (($query ?? '') === ''): ?>
        <div class="empty-state">Start typing a keyword to search published stories.</div>
    <?php elseif (($results ?? []) === []): ?>
        <div class="empty-state">No published stories matched <strong><?= e($query) ?></strong>.</div>
    <?php else: ?>
        <div class="section-title">
            <h2 class="h4 mb-0">Results for “<?= e($query) ?>”</h2>
            <span class="text-secondary"><?= count($results) ?> article(s)</span>
        </div>
        <div class="d-grid gap-4">
            <?php foreach ($results as $result): ?>
                <article class="d-flex flex-column flex-md-row gap-4 align-items-start border-top pt-4">
                    <img src="<?= e(media_url($result['image'])) ?>" alt="<?= e($result['title']) ?>" width="240" height="150" class="rounded-4 object-fit-cover flex-shrink-0">
                    <div>
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                            <a class="tag-link" href="<?= e(url('category/' . $result['category_slug'])) ?>"><?= e($result['category_name']) ?></a>
                            <span class="meta-row"><?= e(date('M d, Y', strtotime((string) $result['published_at']))) ?></span>
                        </div>
                        <h3 class="h4"><a href="<?= e(url('news/' . $result['slug'])) ?>" class="text-dark"><?= e($result['title']) ?></a></h3>
                        <p class="text-secondary mb-3"><?= e($result['excerpt']) ?></p>
                        <a href="<?= e(url('news/' . $result['slug'])) ?>" class="btn btn-outline-primary">Open article</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
