<?php

declare(strict_types=1);

namespace App\Modules\Barang\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Modules\Barang\Models\BarangModel;

final class BarangController extends Controller
{
    private BarangModel $model;

    public function __construct()
    {
        Auth::requireAuth();
        $this->model = new BarangModel();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $kategoriId = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int) $_GET['kategori'] : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $totalItems = $this->model->countAll($search, $kategoriId);
        $paginator = new \App\Core\Paginator($totalItems, 15, $page);

        $this->view('Barang/index', [
            'title' => 'Data Master Barang',
            'items' => $this->model->getAll($search, $kategoriId, $paginator->perPage, $paginator->offset),
            'kategoris' => $this->model->getAllKategori(),
            'paginator' => $paginator,
            'search' => $search,
            'selectedKategori' => $kategoriId,
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }

    public function create(): void
    {
        Auth::requireRole('superadmin', 'admin');

        $kategoris = $this->model->getAllKategori();
        if (empty($kategoris)) {
            Session::flash('error', 'Data kategori masih kosong. Tambahkan minimal 1 kategori sebelum menambah barang.');
            $this->redirect('/barang');
        }

        $this->view('Barang/create', [
            'title' => 'Tambah Barang Baru',
            'kategoris' => $kategoris,
            'error' => Session::flash('error'),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole('superadmin', 'admin');
        $this->verifyCsrf();

        $data = $this->validateInput($_POST, isCreate: true);
        if ($data === null) {
            $this->redirect('/barang/create');
        }

        if ($this->model->isKodeExists($data['kode_barang'])) {
            Session::flash('error', "Kode barang '{$data['kode_barang']}' sudah digunakan.");
            $this->redirect('/barang/create');
        }

        $data['created_by'] = Auth::id();
        $this->model->create($data);

        Session::flash('success', 'Data barang berhasil ditambahkan.');
        $this->redirect('/barang');
    }

    public function edit(string $id): void
    {
        Auth::requireRole('superadmin', 'admin');

        $barang = $this->model->findById((int) $id);
        if ($barang === null) {
            Session::flash('error', 'Data barang tidak ditemukan.');
            $this->redirect('/barang');
        }

        $this->view('Barang/edit', [
            'title' => 'Edit Data Barang',
            'barang' => $barang,
            'kategoris' => $this->model->getAllKategori(),
            'error' => Session::flash('error'),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole('superadmin', 'admin');
        $this->verifyCsrf();

        $barangId = (int) $id;
        if ($this->model->findById($barangId) === null) {
            Session::flash('error', 'Data barang tidak ditemukan.');
            $this->redirect('/barang');
        }

        $data = $this->validateInput($_POST, isCreate: false);
        if ($data === null) {
            $this->redirect("/barang/edit/{$barangId}");
        }

        if ($this->model->isKodeExists($data['kode_barang'], $barangId)) {
            Session::flash('error', "Kode barang '{$data['kode_barang']}' sudah digunakan barang lain.");
            $this->redirect("/barang/edit/{$barangId}");
        }

        $this->model->update($barangId, $data);

        Session::flash('success', 'Data barang berhasil diperbarui.');
        $this->redirect('/barang');
    }

    public function delete(string $id): void
    {
        Auth::requireRole('superadmin', 'admin');
        $this->verifyCsrf();

        $barangId = (int) $id;
        if ($this->model->findById($barangId) === null) {
            Session::flash('error', 'Data barang tidak ditemukan.');
            $this->redirect('/barang');
        }

        if ($this->model->hasTransaksi($barangId)) {
            Session::flash('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi stok.');
            $this->redirect('/barang');
        }

        $this->model->delete($barangId);

        Session::flash('success', 'Data barang berhasil dihapus.');
        $this->redirect('/barang');
    }

    private function validateInput(array $input, bool $isCreate): ?array
    {
        $kategoriId = (int) ($input['kategori_id'] ?? 0);
        $kodeBarang = strtoupper(trim((string) ($input['kode_barang'] ?? '')));
        $namaBarang = trim((string) ($input['nama_barang'] ?? ''));
        $satuan = trim((string) ($input['satuan'] ?? ''));
        $stok = (int) ($input['stok'] ?? 0);
        $stokMinimum = (int) ($input['stok_minimum'] ?? 0);
        $hargaSatuan = (float) ($input['harga_satuan'] ?? 0);
        $lokasiRak = trim((string) ($input['lokasi_rak'] ?? ''));

        if ($kategoriId <= 0 || $kodeBarang === '' || $namaBarang === '' || $satuan === '') {
            Session::flash('error', 'Kategori, Kode Barang, Nama Barang, dan Satuan wajib diisi.');
            return null;
        }

        if (($isCreate && $stok < 0) || $stokMinimum < 0 || $hargaSatuan < 0) {
            Session::flash('error', 'Nilai stok dan harga tidak boleh negatif.');
            return null;
        }

        return [
            'kategori_id' => $kategoriId,
            'kode_barang' => $kodeBarang,
            'nama_barang' => $namaBarang,
            'satuan' => $satuan,
            'stok' => $stok,
            'stok_minimum' => $stokMinimum,
            'harga_satuan' => $hargaSatuan,
            'lokasi_rak' => $lokasiRak !== '' ? $lokasiRak : null,
        ];
    }
}