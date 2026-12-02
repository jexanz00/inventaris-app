<?php

declare(strict_types=1);

namespace App\Modules\Kategori\Models;

use App\Core\Database;
use PDO;

final class KategoriModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(string $search = ''): array
    {
        $sql = 'SELECT k.*, COUNT(b.id) AS total_barang
                FROM kategori k
                LEFT JOIN barang b ON b.kategori_id = k.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (k.kode_kategori LIKE :search_kode OR k.nama_kategori LIKE :search_nama)';
            $keyword = '%' . $search . '%';
            $params['search_kode'] = $keyword;
            $params['search_nama'] = $keyword;
        }

        $sql .= ' GROUP BY k.id ORDER BY k.nama_kategori ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kategori WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function isKodeExists(string $kodeKategori, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(id) FROM kategori WHERE kode_kategori = :kode';
        $params = ['kode' => $kodeKategori];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasBarang(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(id) FROM barang WHERE kategori_id = :id');
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kategori (kode_kategori, nama_kategori, deskripsi)
             VALUES (:kode_kategori, :nama_kategori, :deskripsi)'
        );

        return $stmt->execute([
            'kode_kategori' => $data['kode_kategori'],
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE kategori
             SET kode_kategori = :kode_kategori,
                 nama_kategori = :nama_kategori,
                 deskripsi = :deskripsi
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'kode_kategori' => $data['kode_kategori'],
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}