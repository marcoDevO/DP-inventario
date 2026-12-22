<?php
declare(strict_types=1);

require __DIR__ . '/../config/Database.php';
require __DIR__ . '/../models/Product.php';
require __DIR__ . '/../models/ProductInput.php';
require __DIR__ . '/../models/ProductRepository.php';
require __DIR__ . '/../controllers/ProductController.php';

header('Content-Type: text/html; charset=UTF-8');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');

try {
    if (!session_start([
        'use_strict_mode' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ])) {
        throw new RuntimeException('No se pudo iniciar la sesión.');
    }

    $controller = new ProductController(new ProductRepository(Database::fromEnvironment()->connect()));
    $controller->dispatch($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
} catch (Throwable $error) {
    error_log($error->getMessage());
    ProductController::error(500, 'Inventario no disponible', 'Comprueba que la base de datos local esté en ejecución e inténtalo de nuevo.');
}
