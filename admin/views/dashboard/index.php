<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Dashboard</h1>
            <p class="text-secondary mb-0">Overview of editorial activity, traffic, moderation, and publishing status.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(url('admin/comments')) ?>" class="btn btn-outline-primary">Moderate comments</a>
            <a href="<?= e(url('admin/posts')) ?>" class="btn btn-primary">Manage posts</a>
        </div>
    </div>
</section>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Total Posts</div><div class="display-6 fw-bold"><?= (int) ($stats['total_posts'] ?? 0) ?></div></div></div>
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Total Views</div><div class="display-6 fw-bold"><?= number_format((int) ($stats['total_views'] ?? 0)) ?></div></div></div>
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Featured</div><div class="display-6 fw-bold"><?= (int) ($stats['featured_posts'] ?? 0) ?></div></div></div>
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Categories</div><div class="display-6 fw-bold"><?= (int) ($stats['total_categories'] ?? 0) ?></div></div></div>
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Users</div><div class="display-6 fw-bold"><?= (int) ($stats['total_users'] ?? 0) ?></div></div></div>
    <div class="col-md-6 col-xl-2"><div class="stat-tile"><div class="text-secondary small text-uppercase mb-2">Pending Comments</div><div class="display-6 fw-bold"><?= (int) ($stats['pending_comments'] ?? 0) ?></div></div></div>
</div>

<section class="admin-card p-4 p-lg-5">
    <div class="section-title">
        <h2 class="h4 mb-0">Recent Posts</h2>
        <span class="text-secondary">Latest published content</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Views</th>
                    <th>Published</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($recentPosts ?? []) as $post): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($post['title']) ?></div>
                            <div class="small text-secondary"><?= e($post['slug']) ?></div>
                        </td>
                        <td><?= e($post['category_name'] ?? 'Uncategorized') ?></td>
                        <td><?= e($post['author_name'] ?? 'Editorial Desk') ?></td>
                        <td><?= number_format((int) ($post['views'] ?? 0)) ?></td>
                        <td><?= e(date('M d, Y', strtotime((string) $post['published_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
