<?php

declare(strict_types=1);

use Admin\Controllers\AuthController;
use Admin\Controllers\CategoryController;
use Admin\Controllers\CommentController;
use Admin\Controllers\DashboardController;
use Admin\Controllers\MediaController;
use Admin\Controllers\NewsletterController;
use Admin\Controllers\PostController;
use Admin\Controllers\UserController;
use Admin\Controllers\SettingController;

$router = $app->router();
$router->get('/', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/posts', [PostController::class, 'index']);
$router->get('/posts/create', [PostController::class, 'createForm']);
$router->post('/posts/create', [PostController::class, 'create']);
$router->get('/posts/{id}/edit', [PostController::class, 'editForm']);
$router->post('/posts/{id}/edit', [PostController::class, 'update']);
$router->post('/posts/{id}/delete', [PostController::class, 'delete']);

$router->get('/categories', [CategoryController::class, 'index']);
$router->get('/categories/create', [CategoryController::class, 'createForm']);
$router->post('/categories/create', [CategoryController::class, 'create']);
$router->get('/categories/{id}/edit', [CategoryController::class, 'editForm']);
$router->post('/categories/{id}/edit', [CategoryController::class, 'update']);
$router->post('/categories/{id}/delete', [CategoryController::class, 'delete']);

$router->get('/comments', [CommentController::class, 'index']);
$router->post('/comments/{id}/approve', [CommentController::class, 'approve']);
$router->post('/comments/{id}/reject', [CommentController::class, 'reject']);
$router->post('/comments/{id}/delete', [CommentController::class, 'delete']);

$router->get('/media', [MediaController::class, 'index']);
$router->post('/media/upload', [MediaController::class, 'upload']);
$router->post('/media/delete', [MediaController::class, 'delete']);

$router->get('/settings', [SettingController::class, 'index']);
$router->post('/settings', [SettingController::class, 'update']);

$router->get('/users', [UserController::class, 'index']);
$router->post('/users/status', [UserController::class, 'updateStatus']);

$router->get('/newsletter', [NewsletterController::class, 'index']);
$router->post('/newsletter/delete', [NewsletterController::class, 'delete']);
