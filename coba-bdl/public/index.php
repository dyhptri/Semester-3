<?php

use App\Core\Router;

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

// Buat object router
$router = new Router();

// Load routes
require_once __DIR__ . '/../routes/web.php';

// Jalankan router
$router->dispatch();
