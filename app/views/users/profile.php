<div class="row mb-5">
    <div class="col-lg-8 mx-auto text-center">
        <h1 class="display-6 fw-bold">My Profile</h1>
        <p class="text-secondary"><?= e($siteUser['name']) ?> &middot; <?= e($siteUser['email']) ?></p>
        <a href="<?= e(url('logout')) ?>" class="btn btn-outline-danger btn-sm mt-2">Log out</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <h2 class="h4 mb-4 border-bottom pb-2">Saved Articles</h2>
        <?php if (($bookmarks ?? []) !== []): ?>
            <div class="d-grid gap-4">
            <?php foreach ($bookmarks as $post): ?>
                <article class="d-flex gap-3 align-items-start surface-card p-3 rounded-4">
                    <img src="<?= e(media_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" width="120" height="90" class="rounded-3 object-fit-cover flex-shrink-0">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <h3 class="h6 mb-1"><a class="text-dark" href="<?= e(url('news/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
                            <form action="<?= e(url('news/' . $post['slug'] . '/bookmark')) ?>" method="post">
                                <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Remove bookmark">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17 3H7c-1.1 0-2 .9-2 2v16l7-3 7 3V5c0-1.1-.9-2-2-2z"/></svg>
                                </button>
                            </form>
                        </div>
                        <p class="text-secondary small mb-2 text-truncate" style="max-width: 400px;"><?= e($post['subtitle']) ?></p>
                        <div class="meta-row"><?= e(date('M d, Y', strtotime((string) $post['published_at']))) ?> &middot; <?= e($post['category_name']) ?></div>
                    </div>
                </article>
            <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 surface-card rounded-4">
                <p class="text-secondary mb-0">You haven't saved any articles yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
