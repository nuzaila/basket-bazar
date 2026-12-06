<?php

declare(strict_types=1);

/**
 * Basket Bazaar REST API Front Controller
 * - Uses CodeIgniter 4 framework when vendor/autoload.php is present (via composer install).
 * - Falls back seamlessly to Standalone PHP 8+ PDO REST Router when running directly under XAMPP PHP.
 */

$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header("Access-Control-Allow-Origin: {$origin}");
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

define('ROOTPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);

$composerAutoload = ROOTPATH . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

if (file_exists($composerAutoload)) {
    require $composerAutoload;
    if (class_exists(\CodeIgniter\Boot::class)) {
        require APPPATH . 'Config' . DIRECTORY_SEPARATOR . 'Paths.php';
        $paths = new \Config\Paths();
        exit(\CodeIgniter\Boot::bootWeb($paths));
    }
}

require_once APPPATH . 'Libraries' . DIRECTORY_SEPARATOR . 'TokenAuth.php';
require_once APPPATH . 'Standalone' . DIRECTORY_SEPARATOR . 'Router.php';

$router = new \App\Standalone\Router();
$router->dispatch();
