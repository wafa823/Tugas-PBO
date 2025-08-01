<?php

spl_autoload_register(function ($class) {
    // Base path dari folder app
    $base_dir = __DIR__ . '/../';

    // Coba cari di folders utama (models, controllers, core, helpers)
    $directories = [
        'core/',
        'controllers/',
        'models/',
        'models/interfaces/',
        'helpers/',
    ];

    foreach ($directories as $dir) {
        $file = $base_dir . $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    // Jika tidak ditemukan
    if (defined('DEBUG') && DEBUG) {
        echo "<p style='color:red;'>Autoloader: Class <strong>$class</strong> tidak ditemukan.</p>";
    }
});
