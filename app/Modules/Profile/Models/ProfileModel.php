<?php

declare(strict_types=1);

namespace App\Modules\Profile\Models;

use App\Core\Database;
use PDO;

final class ProfileModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nama_lengkap, username, email, password_hash, role, last_login_at, created_at
             FROM users
             WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function isEmailTaken(string $email, int $ignoreUserId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(id) FROM users WHERE email = :email AND id != :id'
        );
        $stmt->execute([
            'email' => $email,
            'id' => $ignoreUserId,
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function updateProfile(int $id, string $namaLengkap, string $email): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users 
             SET nama_lengkap = :nama_lengkap, email = :email 
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'nama_lengkap' => $namaLengkap,
            'email' => $email,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]),
        ]);
    }
}