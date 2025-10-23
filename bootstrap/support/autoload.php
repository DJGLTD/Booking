<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $length = strlen($prefix);
    if (strncmp($prefix, $class, $length) !== 0) {
        return;
    }

    $relativeClass = substr($class, $length);
    $baseDir = dirname(__DIR__, 2) . '/app/';
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
