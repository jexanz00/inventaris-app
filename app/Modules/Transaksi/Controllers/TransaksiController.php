<?php

declare(strict_types=1);

namespace App\Modules\Transaksi\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Modules\Transaksi\Models\TransaksiModel;
use RuntimeException;
use Throwable;

final class TransaksiController extends Controller
{
    private TransaksiModel $model;

    public function __construct()
    {
        Auth::requireAuth();
        $this->model = new TransaksiModel();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $tipe = trim((string) ($_GET['tipe'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $totalItems = $this->model->countAll($search, $tipe);
        $paginator = new \App\Core\Paginator($totalItems, 15, $page);

        $this->view('Transaksi/index', [
            'title' => 'Riwayat Transaksi Stok',
            'items' => $this->model->getAll($search, $tipe, $paginator->perPage, $paginator->offset),
            'paginator' => $paginator,
            'search' => $search,
            'selectedTipe' => $tipe,
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }

    public function create(): void
    {
        $barangs = $this->model->getAllBarang();
        if (empty($barangs)) {
            Session::flash('error', 'Data master barang masih kosong. Tambahkan barang terlebih dahulu.');
            $this->redirect('/transaksi');
        }

        $defaultTipe = in_array($_GET['tipe'] ?? '', ['masuk', 'keluar'], true)
            ? $_GET['tipe']
            : 'masuk';

        $this->view('Transaksi/create', [
            'title' => 'Catat Transaksi Stok',
            'barangs' => $barangs,
            'defaultTipe' => $defaultTipe,
            'error' => Session::flash('error'),
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $barangId = (int) ($_POST['barang_id'] ?? 0);
        $tipe = trim((string) ($_POST['tipe'] ?? ''));
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $tanggalInput = trim((string) ($_POST['tanggal_transaksi'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan'] ?? ''));

        if ($barangId <= 0 || !in_array($tipe, ['masuk', 'keluar'], true) || $jumlah <= 0) {
            Session::flash('error', 'Barang, jenis transaksi, dan jumlah (minimal 1) wajib diisi dengan benar.');
            $this->redirect('/transaksi/create');
        }

        $tanggalTransaksi = $tanggalInput !== ''
            ? date('Y-m-d H:i:s', strtotime($tanggalInput))
            : date('Y-m-d H:i:s');

        try {
            $this->model->recordTransaction([
                'kode_transaksi' => $this->model->generateKodeTransaksi($tipe),
                'barang_id' => $barangId,
                'user_id' => Auth::id(),
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan !== '' ? $keterangan : null,
                'tanggal_transaksi' => $tanggalTransaksi,
            ]);

            Session::flash('success', 'Transaksi stok berhasil dicatat dan saldo barang telah diperbarui.');
            $this->redirect('/transaksi');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('/transaksi/create?tipe=' . $tipe);
        } catch (Throwable $e) {
            Session::flash('error', 'Terjadi kesalahan sistem saat memproses transaksi stok.');
            $this->redirect('/transaksi/create');
        }
    }

    public function printBukti(string $id): void
    {
        $transaksi = $this->model->findById((int) $id);
        if ($transaksi === null) {
            Session::flash('error', 'Data transaksi tidak ditemukan.');
            $this->redirect('/transaksi');
        }

        $this->view('Transaksi/print_bukti', [
            'title' => 'Bukti Transaksi ' . $transaksi['kode_transaksi'],
            'trx' => $transaksi,
        ], 'print');
    }
}