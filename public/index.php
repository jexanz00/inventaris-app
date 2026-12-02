<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;
use App\Modules\Dashboard\Controllers\DashboardController;

$router = new Router();

// Definisi Route
$router->get('/', [DashboardController::class, 'index']);

// Eksekusi Request
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);