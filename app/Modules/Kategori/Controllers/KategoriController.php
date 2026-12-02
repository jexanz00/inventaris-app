<?php

declare(strict_types=1);

namespace App\Modules\Kategori\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Modules\Kategori\Models\KategoriModel;

final class KategoriController extends Controller
{
    private KategoriModel $model;

    public function __construct()
    {
        Auth::requireRole('superadmin', 'admin');
        $this->model = new KategoriModel();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));

        $this->view('Kategori/index', [
            'title' => 'Master Kategori Barang',
            'items' => $this->model->getAll($search),
            'search' => $search,
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }

    public function create(): void
    {
        $this->view('Kategori/create', [
            'title' => 'Tambah Kategori Baru',
            'error' => Session::flash('error'),
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $data = $this->validateInput($_POST);
        if ($data === null) {
            $this->redirect('/kategori/create');
        }

        if ($this->model->isKodeExists($data['kode_kategori'])) {
            Session::flash('error', "Kode kategori '{$data['kode_kategori']}' sudah digunakan.");
            $this->redirect('/kategori/create');
        }

        $this->model->create($data);

        Session::flash('success', 'Kategori barang berhasil ditambahkan.');
        $this->redirect('/kategori');
    }

    public function edit(string $id): void
    {
        $kategori = $this->model->findById((int) $id);
        if ($kategori === null) {
            Session::flash('error', 'Data kategori tidak ditemukan.');
            $this->redirect('/kategori');
        }

        $this->view('Kategori/edit', [
            'title' => 'Edit Kategori Barang',
            'kategori' => $kategori,
            'error' => Session::flash('error'),
        ]);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();

        $kategoriId = (int) $id;
        if ($this->model->findById($kategoriId) === null) {
            Session::flash('error', 'Data kategori tidak ditemukan.');
            $this->redirect('/kategori');
        }

        $data = $this->validateInput($_POST);
        if ($data === null) {
            $this->redirect("/kategori/edit/{$kategoriId}");
        }

        if ($this->model->isKodeExists($data['kode_kategori'], $kategoriId)) {
            Session::flash('error', "Kode kategori '{$data['kode_kategori']}' sudah digunakan kategori lain.");
            $this->redirect("/kategori/edit/{$kategoriId}");
        }

        $this->model->update($kategoriId, $data);

        Session::flash('success', 'Kategori barang berhasil diperbarui.');
        $this->redirect('/kategori');
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();

        $kategoriId = (int) $id;
        if ($this->model->findById($kategoriId) === null) {
            Session::flash('error', 'Data kategori tidak ditemukan.');
            $this->redirect('/kategori');
        }

        if ($this->model->hasBarang($kategoriId)) {
            Session::flash('error', 'Kategori tidak dapat dihapus karena masih memiliki data barang terkait.');
            $this->redirect('/kategori');
        }

        $this->model->delete($kategoriId);

        Session::flash('success', 'Kategori barang berhasil dihapus.');
        $this->redirect('/kategori');
    }

    private function validateInput(array $input): ?array
    {
        $kodeKategori = strtoupper(trim((string) ($input['kode_kategori'] ?? '')));
        $namaKategori = trim((string) ($input['nama_kategori'] ?? ''));
        $deskripsi = trim((string) ($input['deskripsi'] ?? ''));

        if ($kodeKategori === '' || $namaKategori === '') {
            Session::flash('error', 'Kode Kategori dan Nama Kategori wajib diisi.');
            return null;
        }

        if (strlen($kodeKategori) > 20) {
            Session::flash('error', 'Kode Kategori maksimal 20 karakter.');
            return null;
        }

        return [
            'kode_kategori' => $kodeKategori,
            'nama_kategori' => $namaKategori,
            'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
        ];
    }
}