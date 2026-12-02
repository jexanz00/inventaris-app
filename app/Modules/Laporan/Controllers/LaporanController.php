<?php

declare(strict_types=1);

namespace App\Modules\Laporan\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Modules\Laporan\Models\LaporanModel;

final class LaporanController extends Controller
{
    private LaporanModel $model;

    public function __construct()
    {
        Auth::requireRole('superadmin', 'admin');
        $this->model = new LaporanModel();
    }

    public function index(): void
    {
        [$startDate, $endDate, $tipe] = $this->resolveFilter();

        $this->view('Laporan/index', [
            'title' => 'Laporan Inventaris & Mutasi',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedTipe' => $tipe,
            'summary' => $this->model->getSummaryMutasi($startDate, $endDate),
            'mutasiList' => $this->model->getMutasiStok($startDate, $endDate, $tipe),
        ]);
    }

    public function exportMutasiCsv(): never
    {
        [$startDate, $endDate, $tipe] = $this->resolveFilter();
        $rows = $this->model->getMutasiStok($startDate, $endDate, $tipe);

        $filename = sprintf('laporan_mutasi_stok_%s_sd_%s.csv', $startDate, $endDate);
        $this->streamCsv($filename, [
            'Kode Transaksi',
            'Tanggal & Waktu',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Jenis Mutasi',
            'Jumlah',
            'Satuan',
            'Stok Sebelum',
            'Stok Sesudah',
            'Operator',
            'Keterangan',
        ], array_map(static fn(array $r): array => [
            $r['kode_transaksi'],
            $r['tanggal_transaksi'],
            $r['kode_barang'],
            $r['nama_barang'],
            $r['nama_kategori'],
            strtoupper($r['tipe']),
            $r['jumlah'],
            $r['satuan'],
            $r['stok_sebelum'],
            $r['stok_sesudah'],
            $r['operator'],
            $r['keterangan'] ?? '-',
        ], $rows));
    }

    public function exportStokOpnameCsv(): never
    {
        $rows = $this->model->getPosisiStokSaatIni();

        $filename = sprintf('laporan_posisi_stok_%s.csv', date('Y-m-d'));
        $this->streamCsv($filename, [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Lokasi Rak',
            'Stok Fisik',
            'Stok Minimum',
            'Satuan',
            'Harga Satuan (Rp)',
            'Total Valuasi (Rp)',
            'Status Stok',
        ], array_map(static fn(array $r): array => [
            $r['kode_barang'],
            $r['nama_barang'],
            $r['nama_kategori'],
            $r['lokasi_rak'] ?? '-',
            $r['stok'],
            $r['stok_minimum'],
            $r['satuan'],
            number_format((float) $r['harga_satuan'], 2, '.', ''),
            number_format((float) $r['total_nilai'], 2, '.', ''),
            (int) $r['stok'] <= (int) $r['stok_minimum'] ? 'MENIPIS' : 'AMAN',
        ], $rows));
    }

    private function resolveFilter(): array
    {
        $defaultStart = date('Y-m-01');
        $defaultEnd = date('Y-m-d');

        $startDate = trim((string) ($_GET['start'] ?? $defaultStart));
        $endDate = trim((string) ($_GET['end'] ?? $defaultEnd));
        $tipe = trim((string) ($_GET['tipe'] ?? ''));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = $defaultStart;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = $defaultEnd;
        }
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        return [$startDate, $endDate, $tipe];
    }

   private function streamCsv(string $filename, array $headers, array $dataRows): never
    {
        // Bersihkan output buffer jika ada spasi/warning yang sempat tercetak
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'wb');

        // 1. UTF-8 BOM + instruksi separator titik koma agar Excel otomatis memisah kolom
        fwrite($output, "\xEF\xBB\xBF");
        fwrite($output, "sep=;\r\n");

        // 2. Sertakan parameter escape: "" secara eksplisit untuk standar PHP 8.4 / 8.5
        fputcsv($output, $headers, separator: ';', enclosure: '"', escape: '');

        foreach ($dataRows as $row) {
            fputcsv($output, $row, separator: ';', enclosure: '"', escape: '');
        }

        fclose($output);
        exit;
    }

    public function printMutasi(): void
    {
        [$startDate, $endDate, $tipe] = $this->resolveFilter();

        $this->view('Laporan/print_mutasi', [
            'title' => "Laporan Mutasi Stok ({$startDate} s/d {$endDate})",
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedTipe' => $tipe,
            'summary' => $this->model->getSummaryMutasi($startDate, $endDate),
            'mutasiList' => $this->model->getMutasiStok($startDate, $endDate, $tipe),
        ], 'print');
    }   
}