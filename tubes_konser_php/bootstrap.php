<?php

declare(strict_types=1);

// Pakai autoloader Composer bila sudah `composer install`
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    return;
}

// Cadangan: autoloader PSR-4 sederhana (tanpa Composer): App\ => app/, Tests\ => tests/
spl_autoload_register(function (string $class): void {
    $map = ['App\\' => __DIR__ . '/app/', 'Tests\\' => __DIR__ . '/tests/'];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    }
});
