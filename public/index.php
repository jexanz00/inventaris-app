<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;
use App\Core\Session;
use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Dashboard\Controllers\DashboardController;
use App\Modules\Barang\Controllers\BarangController;

Session::start();

$router = new Router();

// Routes Autentikasi
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->post('/logout', [AuthController::class, 'logout']);

// Routes Terproteksi
$router->get('/', [DashboardController::class, 'index']);

// Routes Modul Barang
$router->get('/barang', [BarangController::class, 'index']);
$router->get('/barang/create', [BarangController::class, 'create']);
$router->post('/barang/store', [BarangController::class, 'store']);
$router->get('/barang/edit/{id}', [BarangController::class, 'edit']);
$router->post('/barang/update/{id}', [BarangController::class, 'update']);
$router->post('/barang/delete/{id}', [BarangController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);