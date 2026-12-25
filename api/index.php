<?php

$cachePath = '/tmp/cache';
$viewPath = '/tmp/views';

foreach ([$cachePath, $viewPath] as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0755, true);
    }
}

$environment = [
    'APP_CONFIG_CACHE' => $cachePath.'/config.php',
    'APP_EVENTS_CACHE' => $cachePath.'/events.php',
    'APP_PACKAGES_CACHE' => $cachePath.'/packages.php',
    'APP_ROUTES_CACHE' => $cachePath.'/routes-v7.php',
    'APP_SERVICES_CACHE' => $cachePath.'/services.php',
    'VIEW_COMPILED_PATH' => $viewPath,
];

foreach ($environment as $key => $value) {
    if (getenv($key) === false) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

require __DIR__.'/../public/index.php';
