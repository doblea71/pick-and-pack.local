<?php
// autoload.php
spl_autoload_register(function ($class) {
    // Convertir el namespace a una ruta de archivo
    $class = str_replace('\\', '/', $class);
    $file = '../vendor/phpoffice/phpspreadsheet/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

