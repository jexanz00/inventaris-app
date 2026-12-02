<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\App;

abstract class Controller
{
    protected function view(string $moduleView, array $data = [], string $layout = 'main'): void
    {
        View::render($moduleView, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . App::BASE_URL . $path);
        exit;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['_token'] ?? null;
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            http_response_code(419);
            exit('419 - Sesi kedaluwarsa atau token keamanan tidak valid.');
        }
    }

    protected function json(array $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_THROW_ON_ERROR);
        exit;
    }
}