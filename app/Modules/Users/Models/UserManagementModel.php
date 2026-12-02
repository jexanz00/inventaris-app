<?php

declare(strict_types=1);

namespace App\Modules\Users\Models;

use App\Core\Database;
use PDO;

final class UserManagementModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(string $search = '', string $role = ''): array
    {
        $sql = 'SELECT id, nama_lengkap, username, email, role, is_active, last_login_at, created_at
                FROM users
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (nama_lengkap LIKE :search_nama OR username LIKE :search_user OR email LIKE :search_email)';
            $keyword = '%' . $search . '%';
            $params['search_nama'] = $keyword;
            $params['search_user'] = $keyword;
            $params['search_email'] = $keyword;
        }

        if (in_array($role, ['superadmin', 'admin', 'user'], true)) {
            $sql .= ' AND role = :role';
            $params['role'] = $role;
        }

        $sql .= ' ORDER BY FIELD(role, "superadmin", "admin", "user"), nama_lengkap ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nama_lengkap, username, email, role, is_active, last_login_at, created_at
             FROM users
             WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function isCredentialTaken(string $username, string $email, ?int $ignoreId = null): ?string
    {
        $sqlUser = 'SELECT COUNT(id) FROM users WHERE username = :username' . ($ignoreId !== null ? ' AND id != :id' : '');
        $stmtUser = $this->db->prepare($sqlUser);
        $paramsUser = ['username' => $username];
        if ($ignoreId !== null) {
            $paramsUser['id'] = $ignoreId;
        }
        $stmtUser->execute($paramsUser);
        if ((int) $stmtUser->fetchColumn() > 0) {
            return "Username '{$username}' sudah terdaftar.";
        }

        $sqlEmail = 'SELECT COUNT(id) FROM users WHERE email = :email' . ($ignoreId !== null ? ' AND id != :id' : '');
        $stmtEmail = $this->db->prepare($sqlEmail);
        $paramsEmail = ['email' => $email];
        if ($ignoreId !== null) {
            $paramsEmail['id'] = $ignoreId;
        }
        $stmtEmail->execute($paramsEmail);
        if ((int) $stmtEmail->fetchColumn() > 0) {
            return "Email '{$email}' sudah terdaftar.";
        }

        return null;
    }

    public function countActiveSuperadmins(): int
    {
        $stmt = $this->db->query(
            'SELECT COUNT(id) FROM users WHERE role = "superadmin" AND is_active = 1'
        );
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (nama_lengkap, username, email, password_hash, role, is_active)
             VALUES (:nama_lengkap, :username, :email, :password_hash, :role, :is_active)'
        );

        return $stmt->execute([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
            'role' => $data['role'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare(
                'UPDATE users
                 SET nama_lengkap = :nama_lengkap,
                     username = :username,
                     email = :email,
                     password_hash = :password_hash,
                     role = :role,
                     is_active = :is_active
                 WHERE id = :id'
            );

            return $stmt->execute([
                'id' => $id,
                'nama_lengkap' => $data['nama_lengkap'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
                'role' => $data['role'],
                'is_active' => $data['is_active'],
            ]);
        }

        $stmt = $this->db->prepare(
            'UPDATE users
             SET nama_lengkap = :nama_lengkap,
                 username = :username,
                 email = :email,
                 role = :role,
                 is_active = :is_active
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function toggleStatus(int $id, int $newStatus): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = :status WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'status' => $newStatus,
        ]);
    }
}