<div class="row g-4">
    <div class="col-lg-8">
        <article class="article-card">
            <img src="<?= e(media_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="article-image">
            <div class="p-4 p-lg-5">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <a class="tag-link" href="<?= e(url('category/' . $post['category_slug'])) ?>"><?= e($post['category_name']) ?></a>
                    <span class="meta-row"><?= (int) ($post['views'] ?? 0) + 1 ?> views</span>
                    <?php if (!empty($siteUser)): ?>
                        <form action="<?= e(url('news/' . $post['slug'] . '/bookmark')) ?>" method="post" class="ms-auto">
                            <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Toggle Bookmark</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php if ($msg = \Core\Session::pull('news_msg')): ?><div class="alert alert-info py-2 rounded-3 small"><?= e($msg) ?></div><?php endif; ?>
                <h1 class="display-6 fw-bold mb-3"><?= e($post['title']) ?></h1>
                <p class="lead text-secondary mb-3"><?= e($post['subtitle']) ?></p>
                <div class="meta-row mb-4">By <?= e($post['author_name'] ?? 'Editorial Desk') ?> · <?= e(date('F d, Y \a\t H:i', strtotime((string) $post['published_at']))) ?></div>
                <div class="article-content"><?= $post['content'] ?></div>
            </div>
        </article>

        <?php if (config('app.comments_enabled')): ?>
            <section id="comments" class="article-card mt-4 p-4 p-lg-5">
                <div class="section-title">
                    <h2 class="h4 mb-0">Reader Comments</h2>
                    <span class="text-secondary"><?= count($comments ?? []) ?> approved</span>
                </div>

                <?php if (!empty($commentSuccess)): ?><div class="alert alert-success rounded-4"><?= e($commentSuccess) ?></div><?php endif; ?>
                <?php if (!empty($commentError)): ?><div class="alert alert-danger rounded-4"><?= e($commentError) ?></div><?php endif; ?>

                <form action="<?= e(url('news/' . $post['slug'] . '/comments')) ?>#comments" method="post" class="row g-3 mb-4">
                    <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                    <?php if (!empty($siteUser)): ?>
                        <div class="col-12">
                            <div class="alert alert-light border rounded-4 mb-0">Commenting as <strong><?= e($siteUser['name']) ?></strong> (<?= e($siteUser['email']) ?>)</div>
                        </div>
                    <?php else: ?>
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="<?= e($commentOld['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($commentOld['email'] ?? '') ?>" required>
                        </div>
                        <div class="col-12 small text-secondary">Have an account? <a href="<?= e(url('login')) ?>">Sign in</a> for faster commenting.</div>
                    <?php endif; ?>
                    <div class="col-12">
                        <label class="form-label">Comment</label>
                        <textarea name="comment" rows="4" class="form-control" required><?= e($commentOld['comment'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="small text-secondary">Comments are reviewed before appearing publicly.</span>
                        <button type="submit" class="btn btn-primary">Submit comment</button>
                    </div>
                </form>

                <?php if (($comments ?? []) !== []): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-item py-3">
                            <div class="fw-semibold mb-1"><?= e($comment['user_name'] ?? 'Reader') ?></div>
                            <p class="mb-0 text-secondary"><?= e($comment['comment']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-secondary">No approved comments yet. Be the first to join the discussion.</div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="sidebar-card p-4 mb-4">
            <h2 class="h4 mb-3">Share Story</h2>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary" target="_blank" rel="noreferrer" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(url('news/' . $post['slug'])) ?>">Facebook</a>
                <a class="btn btn-outline-dark" target="_blank" rel="noreferrer" href="https://twitter.com/intent/tweet?url=<?= urlencode(url('news/' . $post['slug'])) ?>&text=<?= urlencode($post['title']) ?>">X / Twitter</a>
                <a class="btn btn-outline-success" target="_blank" rel="noreferrer" href="https://wa.me/?text=<?= urlencode($post['title'] . ' ' . url('news/' . $post['slug'])) ?>">WhatsApp</a>
            </div>
        </div>

        <div class="sidebar-card p-4">
            <div class="section-title">
                <h2 class="h4 mb-0">Related News</h2>
            </div>
            <div class="d-grid gap-3">
                <?php foreach (($relatedPosts ?? []) as $related): ?>
                    <a href="<?= e(url('news/' . $related['slug'])) ?>" class="d-flex gap-3 text-reset align-items-start">
                        <img src="<?= e(media_url($related['image'])) ?>" alt="<?= e($related['title']) ?>" width="96" height="72" class="rounded-3 object-fit-cover flex-shrink-0">
                        <div>
                            <div class="small text-primary mb-1"><?= e($related['category_name']) ?></div>
                            <div class="fw-semibold"><?= e($related['title']) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
