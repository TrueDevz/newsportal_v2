<?php

declare(strict_types=1);

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\FeedController;
use App\Controllers\HomeController;
use App\Controllers\NewsController;
use App\Controllers\UserController;
use App\Controllers\PageController;
use App\Controllers\NewsletterController;
use App\Controllers\SearchController;
use App\Controllers\SeoController;

$router = $app->router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/news/{slug}', [NewsController::class, 'show']);
$router->post('/news/{slug}/bookmark', [UserController::class, 'toggleBookmark']);
$router->post('/news/{slug}/comments', [NewsController::class, 'comment']);
$router->get('/profile', [UserController::class, 'profile']);
$router->get('/category/{slug}', [CategoryController::class, 'show']);
$router->get('/about', [PageController::class, 'about']);
$router->get('/contact', [PageController::class, 'contact']);
$router->post('/contact/submit', [PageController::class, 'submitContact']);
$router->post('/subscribe', [NewsletterController::class, 'subscribe']);
$router->get('/search', [SearchController::class, 'index']);
$router->get('/api/search', [SearchController::class, 'suggest']);
$router->get('/api/posts', [ApiController::class, 'posts']);
$router->get('/api/posts/{slug}', [ApiController::class, 'post']);
$router->get('/api/categories', [ApiController::class, 'categories']);
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/robots.txt', [SeoController::class, 'robots']);
$router->get('/rss.xml', [FeedController::class, 'rss']);
