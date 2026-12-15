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
require_once __DIR__ . '/../config/config.php';

// Autoload simples das controllers/models/views
spl_autoload_register(function (string $class) {
    foreach (['Controllers', 'Models'] as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";
        if (file_exists($file)) { require_once $file; return; }
    }
});

$router = new Router();
require_once __DIR__ . '/../routes.php';
$router->dispatch($_GET['url'] ?? '/');