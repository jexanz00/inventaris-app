<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $moduleView, array $data = [], string $layout = 'main'): void
    {
        View::render($moduleView, $data, $layout);
    }

    protected function json(array $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_THROW_ON_ERROR);
        exit;
    }
}