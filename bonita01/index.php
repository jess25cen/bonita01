<?php
/**
 * Bonita Shop - Punto de Entrada Principal (Front Controller MVC)
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Autoloader PSR-4 ligero para el espacio de nombres App\
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

use App\Core\Router;

$router = new Router();
$router->dispatch();
