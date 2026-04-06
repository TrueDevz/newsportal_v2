<?php $uri = $_SERVER['REQUEST_URI'] ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin Panel') ?> · <?= e(config('app.name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="admin-shell container-fluid">
    <div class="row g-0">
        <aside class="col-lg-2 admin-sidebar p-4">
            <a href="<?= e(url('admin/dashboard')) ?>" class="h4 fw-bold text-white mb-4 d-inline-block"><?= e(config('app.name')) ?></a>
            <?php if (!empty($adminUser)): ?>
                <div class="small text-uppercase text-secondary-emphasis mb-2">Signed in as</div>
                <div class="fw-semibold mb-4"><?= e($adminUser['name']) ?></div>
                <nav class="d-grid gap-2">
                    <a class="<?= str_contains($uri, '/dashboard') ? 'active' : '' ?>" href="<?= e(url('admin/dashboard')) ?>">Dashboard</a>
                    <a class="<?= str_contains($uri, '/posts') ? 'active' : '' ?>" href="<?= e(url('admin/posts')) ?>">Posts</a>
                    <a class="<?= str_contains($uri, '/categories') ? 'active' : '' ?>" href="<?= e(url('admin/categories')) ?>">Categories</a>
                    <a class="<?= str_contains($uri, '/comments') ? 'active' : '' ?>" href="<?= e(url('admin/comments')) ?>">Comments</a>
                    <a class="<?= str_contains($uri, '/media') ? 'active' : '' ?>" href="<?= e(url('admin/media')) ?>">Media</a>
                    <a class="<?= str_contains($uri, '/users') ? 'active' : '' ?>" href="<?= e(url('admin/users')) ?>">Users</a>
                    <a class="<?= str_contains($uri, '/newsletter') ? 'active' : '' ?>" href="<?= e(url('admin/newsletter')) ?>">Newsletter</a>
                    <a class="<?= str_contains($uri, '/settings') ? 'active' : '' ?>" href="<?= e(url('admin/settings')) ?>">Settings</a>
                    <a href="<?= e(url()) ?>">View Site</a>
                    <a href="<?= e(url('admin/logout')) ?>">Logout</a>
                </nav>
            <?php else: ?>
                <p class="mb-0 text-light">Admin access</p>
            <?php endif; ?>
        </aside>
        <main class="col-lg-10 p-4 p-lg-5">
            <?= $content ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset_url('assets/js/editor.js')) ?>"></script>
</body>
</html>
