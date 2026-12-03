<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\App;

final class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Session::set('auth_user', [
            'id' => (int) $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'username' => $user['username'],
            'role' => $user['role'],
        ]);
    }

    public static function check(): bool
    {
        return Session::has('auth_user');
    }

    public static function user(): ?array
    {
        return Session::get('auth_user');
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function hasRole(string ...$roles): bool
    {
        $currentRole = self::role();
        return $currentRole !== null && in_array($currentRole, $roles, true);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . App::BASE_URL . '/login');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireAuth();
        if (!self::hasRole(...$roles)) {
           ErrorHandler::abort(403);
        }
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}