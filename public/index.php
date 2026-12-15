<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Session.php';
$config = require __DIR__ . '/../config/config.php';

// Autoload simples das controllers/models/views
spl_autoload_register(function (string $class) {
    foreach (['Controllers', 'Models'] as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";
        if (file_exists($file)) { require_once $file; return; }
    }
});

$router = new Router();
require_once __DIR__ . '/../routes.php';


// Pega a rota da query string (XAMPP/.htaccess) ou da URL real (Vercel/Caddy)
$uri = $_GET['url'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
// Remove a barra inicial e o subdiretório /cuidar-me/public se existir
$uri = ltrim($uri, '/');
$basePath = parse_url($config['base_url'], PHP_URL_PATH);
if ($basePath && strpos($uri, ltrim($basePath, '/')) === 0) {
    $uri = substr($uri, strlen(ltrim($basePath, '/')));
    $uri = ltrim($uri, '/');
}
$router->dispatch('/' . $uri);