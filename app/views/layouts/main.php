<?php
$siteName = $settings['site_name'] ?? config('app.name');
$tagline = $settings['tagline'] ?? 'Modern journalism, clearly presented.';
$metaDescription = $metaDescription ?? ($settings['meta_description'] ?? $tagline);
$metaKeywords = $metaKeywords ?? '';
$breakingNews = $settings['breaking_news'] ?? [];
$socialLinks = $settings['social_links'] ?? [];
$navCategories = $categories ?? [];
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canonicalUrl = $canonicalUrl ?? ($requestPath === '/' ? url() : url(ltrim($requestPath, '/')));
$ogImage = $ogImage ?? asset_url('assets/images/feature-1.svg');
$siteUser = \Core\Session::get('site_user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? $siteName) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <?php if ($metaKeywords !== ''): ?><meta name="keywords" content="<?= e($metaKeywords) ?>"><?php endif; ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($pageTitle ?? $siteName) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle ?? $siteName) ?>">
    <meta name="twitter:description" content="<?= e($metaDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
    <div class="site-topbar py-2">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span><?= e($tagline) ?></span>
            <div class="d-flex gap-3 align-items-center flex-wrap">
                <a href="<?= e(url()) ?>">Home</a>
                <a href="<?= e(url('search')) ?>">Search</a>
                <?php if ($siteUser): ?>
                    <a href="<?= e(url('profile')) ?>" class="text-decoration-none fw-semibold">Hello, <?= e($siteUser['name']) ?></a>
                    <a href="<?= e(url('logout')) ?>" class="text-danger">Logout</a>
                <?php else: ?>
                    <a href="<?= e(url('login')) ?>">Sign In</a>
                    <a href="<?= e(url('register')) ?>">Register</a>
                <?php endif; ?>
                <a href="<?= e(url('admin')) ?>">Admin</a>
            </div>
        </div>
    </div>

    <header class="glass-header sticky-top" style="z-index: 1030;">
        <div class="container py-3">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <a class="h2 fw-bold text-dark d-inline-block mb-1" href="<?= e(url()) ?>"><?= e($siteName) ?></a>
                    <div class="text-secondary"><?= e($tagline) ?></div>
                </div>
                <form action="<?= e(url('search')) ?>" method="get" class="d-flex gap-2 position-relative" role="search" data-live-search data-suggest-url="<?= e(url('api/search')) ?>">
                    <div class="flex-grow-1 position-relative">
                        <input type="search" name="q" class="form-control" placeholder="Search news..." value="<?= e($query ?? '') ?>" autocomplete="off">
                        <div class="search-suggestions d-none position-absolute start-0 end-0 mt-2 bg-white border rounded-4 shadow-sm overflow-hidden" data-search-results></div>
                    </div>
                    <button class="btn btn-primary px-4" type="submit">Search</button>
                </form>
            </div>
            <?php if ($navCategories !== []): ?>
                <nav class="d-flex flex-wrap gap-2 mt-3">
                    <?php foreach ($navCategories as $navCategory): ?>
                        <a class="tag-link" href="<?= e(url('category/' . $navCategory['slug'])) ?>"><?= e($navCategory['name']) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <main class="py-4 py-lg-5">
        <div class="container">
            <?php if ($breakingNews !== []): ?>
                <div class="breaking-strip mb-4">
                    <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center">
                        <strong class="text-uppercase small">Breaking</strong>
                        <div class="ticker">
                            <?php foreach (array_merge($breakingNews, $breakingNews) as $headline): ?>
                                <span><?= e($headline) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

    <footer class="footer-dark py-5 mt-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-6">
                    <h5 class="text-white mb-2"><?= e($siteName) ?></h5>
                    <p class="mb-0"><?= e($settings['meta_description'] ?? $tagline) ?></p>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white">Navigate</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="<?= e(url()) ?>">Homepage</a></li>
                        <li><a href="<?= e(url('about')) ?>">About Us</a></li>
                        <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
                        <li><a href="<?= e(url('search')) ?>">Search</a></li>
                        <li><a href="<?= e(url('rss.xml')) ?>">RSS Feed</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white">Social</h6>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($socialLinks as $network => $link): ?>
                            <li><a href="<?= e((string) $link) ?>"><?= e(ucfirst((string) $network)) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white">Newsletter</h6>
                    <p class="text-white-50 small mb-3">Get the latest news right to your inbox.</p>
                    <form action="<?= e(url('subscribe')) ?>" method="post" class="d-flex w-100">
                        <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                        <input type="email" name="email" class="form-control rounded-end-0 border-end-0 bg-transparent text-white border-secondary placeholder-white" placeholder="Email address" required>
                        <button type="submit" class="btn btn-primary rounded-start-0 border-0">Subscribe</button>
                    </form>
                    <?php if ($newsletterMsg = \Core\Session::pull('newsletter_msg')): ?>
                        <div class="mt-2 text-primary small fw-bold"><?= e($newsletterMsg) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('assets/js/search-suggest.js')) ?>"></script>
</body>
</html>
