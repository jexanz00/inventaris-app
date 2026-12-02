<?php

declare(strict_types=1);

namespace App\Modules\Laporan\Models;

use App\Core\Database;
use PDO;

final class LaporanModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getMutasiStok(string $startDate, string $endDate, string $tipe = ''): array
    {
        $sql = 'SELECT t.kode_transaksi, t.tanggal_transaksi, t.tipe, t.jumlah, 
                       t.stok_sebelum, t.stok_sesudah, t.keterangan,
                       b.kode_barang, b.nama_barang, b.satuan, b.harga_satuan,
                       k.nama_kategori,
                       u.nama_lengkap AS operator
                FROM transaksi_stok t
                INNER JOIN barang b ON t.barang_id = b.id
                INNER JOIN kategori k ON b.kategori_id = k.id
                INNER JOIN users u ON t.user_id = u.id
                WHERE DATE(t.tanggal_transaksi) BETWEEN :start_date AND :end_date';
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        if (in_array($tipe, ['masuk', 'keluar'], true)) {
            $sql .= ' AND t.tipe = :tipe';
            $params['tipe'] = $tipe;
        }

        $sql .= ' ORDER BY t.tanggal_transaksi ASC, t.id ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getSummaryMutasi(string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare(
            'SELECT 
                COUNT(id) AS total_transaksi,
                COALESCE(SUM(CASE WHEN tipe = "masuk" THEN jumlah ELSE 0 END), 0) AS total_masuk,
                COALESCE(SUM(CASE WHEN tipe = "keluar" THEN jumlah ELSE 0 END), 0) AS total_keluar
             FROM transaksi_stok
             WHERE DATE(tanggal_transaksi) BETWEEN :start_date AND :end_date'
        );
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return $stmt->fetch() ?: [
            'total_transaksi' => 0,
            'total_masuk' => 0,
            'total_keluar' => 0,
        ];
    }

    public function getPosisiStokSaatIni(): array
    {
        $stmt = $this->db->query(
            'SELECT b.kode_barang, b.nama_barang, k.nama_kategori, b.lokasi_rak,
                    b.stok, b.stok_minimum, b.satuan, b.harga_satuan,
                    (b.stok * b.harga_satuan) AS total_nilai
             FROM barang b
             INNER JOIN kategori k ON b.kategori_id = k.id
             ORDER BY k.nama_kategori ASC, b.nama_barang ASC'
        );

        return $stmt->fetchAll();
    }
}