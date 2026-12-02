<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $moduleView, array $data = [], string $layout = 'main'): void
    {
        // Format $moduleView: 'Dashboard/index' -> app/Modules/Dashboard/Views/index.php
        [$module, $view] = explode('/', $moduleView, 2);
        $viewPath = dirname(__DIR__) . "/Modules/{$module}/Views/{$view}.php";
        $layoutPath = dirname(__DIR__, 2) . "/resources/views/layouts/{$layout}.php";

        if (!file_exists($viewPath)) {
            throw new RuntimeException("View tidak ditemukan: {$viewPath}");
        }

        if (!file_exists($layoutPath)) {
            throw new RuntimeException("Layout tidak ditemukan: {$layoutPath}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require $layoutPath;
    }

    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}