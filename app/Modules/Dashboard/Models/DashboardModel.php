<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Models;

use App\Core\Database;
use PDO;

final class DashboardModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getSummaryStats(): array
    {
        $stmtBarang = $this->db->query(
            'SELECT 
                COUNT(id) AS total_jenis_barang,
                COALESCE(SUM(stok), 0) AS total_unit_stok,
                COALESCE(SUM(stok * harga_satuan), 0) AS total_nilai_aset,
                COALESCE(SUM(CASE WHEN stok <= stok_minimum THEN 1 ELSE 0 END), 0) AS stok_menipis
             FROM barang'
        );
        $barangStats = $stmtBarang->fetch() ?: [];

        $stmtTrx = $this->db->query(
            'SELECT 
                COUNT(id) AS transaksi_hari_ini,
                COALESCE(SUM(CASE WHEN tipe = "masuk" THEN jumlah ELSE 0 END), 0) AS unit_masuk_hari_ini,
                COALESCE(SUM(CASE WHEN tipe = "keluar" THEN jumlah ELSE 0 END), 0) AS unit_keluar_hari_ini
             FROM transaksi_stok
             WHERE DATE(tanggal_transaksi) = CURDATE()'
        );
        $trxStats = $stmtTrx->fetch() ?: [];

        return [
            'total_jenis_barang' => (int) ($barangStats['total_jenis_barang'] ?? 0),
            'total_unit_stok' => (int) ($barangStats['total_unit_stok'] ?? 0),
            'total_nilai_aset' => (float) ($barangStats['total_nilai_aset'] ?? 0),
            'stok_menipis' => (int) ($barangStats['stok_menipis'] ?? 0),
            'transaksi_hari_ini' => (int) ($trxStats['transaksi_hari_ini'] ?? 0),
            'unit_masuk_hari_ini' => (int) ($trxStats['unit_masuk_hari_ini'] ?? 0),
            'unit_keluar_hari_ini' => (int) ($trxStats['unit_keluar_hari_ini'] ?? 0),
        ];
    }

    public function getLowStockItems(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.id, b.kode_barang, b.nama_barang, b.stok, b.stok_minimum, b.satuan, b.lokasi_rak, k.nama_kategori
             FROM barang b
             INNER JOIN kategori k ON b.kategori_id = k.id
             WHERE b.stok <= b.stok_minimum
             ORDER BY (b.stok - b.stok_minimum) ASC, b.stok ASC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getRecentTransactions(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.kode_transaksi, t.tipe, t.jumlah, t.tanggal_transaksi, b.nama_barang, b.satuan, u.nama_lengkap AS operator
             FROM transaksi_stok t
             INNER JOIN barang b ON t.barang_id = b.id
             INNER JOIN users u ON t.user_id = u.id
             ORDER BY t.tanggal_transaksi DESC, t.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getMonthlyTrend(int $months = 6): array
    {
        $months = max(1, min(12, $months));
        $startDate = date('Y-m-01', strtotime('-' . ($months - 1) . ' months'));

        $stmt = $this->db->prepare(
            'SELECT 
                DATE_FORMAT(tanggal_transaksi, "%Y-%m") AS periode,
                COALESCE(SUM(CASE WHEN tipe = "masuk" THEN jumlah ELSE 0 END), 0) AS total_masuk,
                COALESCE(SUM(CASE WHEN tipe = "keluar" THEN jumlah ELSE 0 END), 0) AS total_keluar
             FROM transaksi_stok
             WHERE tanggal_transaksi >= :start_date
             GROUP BY DATE_FORMAT(tanggal_transaksi, "%Y-%m")
             ORDER BY periode ASC'
        );
        $stmt->execute(['start_date' => $startDate . ' 00:00:00']);
        $rows = $stmt->fetchAll();

        $indexed = [];
        foreach ($rows as $row) {
            $indexed[$row['periode']] = [
                'masuk' => (int) $row['total_masuk'],
                'keluar' => (int) $row['total_keluar'],
            ];
        }

        $namaBulan = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];

        $labels = [];
        $dataMasuk = [];
        $dataKeluar = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $timestamp = strtotime("-{$i} months");
            $ym = date('Y-m', $timestamp);
            $m = date('m', $timestamp);
            $y = date('Y', $timestamp);

            $labels[] = $namaBulan[$m] . ' ' . $y;
            $dataMasuk[] = $indexed[$ym]['masuk'] ?? 0;
            $dataKeluar[] = $indexed[$ym]['keluar'] ?? 0;
        }

        return [
            'labels' => $labels,
            'masuk' => $dataMasuk,
            'keluar' => $dataKeluar,
        ];
    }
}