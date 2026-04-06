<?php

declare(strict_types=1);

/** @var \Core\Application $app */
$app = require __DIR__ . '/../bootstrap/app.php';
require __DIR__ . '/../routes/admin.php';
$app->run('/admin');
