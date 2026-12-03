<?php

declare(strict_types=1);

namespace App\Core;

final class ErrorHandler
{
    public static function abort(int $code, string $title = '', string $message = ''): never
    {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        [$defaultTitle, $defaultMessage] = match ($code) {
            403 => [
                'Akses Ditolak',
                'Role akun Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini.'
            ],
            404 => [
                'Halaman Tidak Ditemukan',
                'URL yang Anda tuju tidak tersedia, telah dipindahkan, atau sudah dihapus.'
            ],
            419 => [
                'Sesi Formulir Kedaluwarsa',
                'Token keamanan tidak valid atau sesi telah habis. Silakan muat ulang halaman dan coba lagi.'
            ],
            default => [
                'Terjadi Kesalahan Sistem',
                'Permintaan tidak dapat diproses saat ini. Silakan coba beberapa saat lagi.'
            ],
        };

        $title = $title !== '' ? $title : $defaultTitle;
        $message = $message !== '' ? $message : $defaultMessage;

        http_response_code($code);
        require dirname(__DIR__, 2) . '/resources/views/errors/http.php';
        exit;
    }
}