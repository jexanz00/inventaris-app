<?php

declare(strict_types=1);

namespace App\Modules\Profile\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Modules\Profile\Models\ProfileModel;

final class ProfileController extends Controller
{
    private ProfileModel $model;

    public function __construct()
    {
        Auth::requireAuth();
        $this->model = new ProfileModel();
    }

    public function index(): void
    {
        $user = $this->model->findById((int) Auth::id());
        if ($user === null) {
            Auth::logout();
            $this->redirect('/login');
        }

        $this->view('Profile/index', [
            'title' => 'Pengaturan Profil Akun',
            'user' => $user,
            'successProfile' => Session::flash('success_profile'),
            'errorProfile' => Session::flash('error_profile'),
            'successPassword' => Session::flash('success_password'),
            'errorPassword' => Session::flash('error_password'),
        ]);
    }

    public function updateProfile(): void
    {
        $this->verifyCsrf();

        $userId = (int) Auth::id();
        $namaLengkap = trim((string) ($_POST['nama_lengkap'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));

        if ($namaLengkap === '' || $email === '') {
            Session::flash('error_profile', 'Nama lengkap dan alamat email wajib diisi.');
            $this->redirect('/profile');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error_profile', 'Format alamat email tidak valid.');
            $this->redirect('/profile');
        }

        if ($this->model->isEmailTaken($email, $userId)) {
            Session::flash('error_profile', "Email '{$email}' sudah digunakan oleh akun lain.");
            $this->redirect('/profile');
        }

        $this->model->updateProfile($userId, $namaLengkap, $email);

        // Sinkronisasi langsung nama baru ke Session aktif (untuk tampilan Navbar)
        $sessionUser = Auth::user();
        if ($sessionUser !== null) {
            $sessionUser['nama_lengkap'] = $namaLengkap;
            Session::set('auth_user', $sessionUser);
        }

        Session::flash('success_profile', 'Informasi profil berhasil diperbarui.');
        $this->redirect('/profile');
    }

    public function updatePassword(): void
    {
        $this->verifyCsrf();

        $userId = (int) Auth::id();
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            Session::flash('error_password', 'Seluruh kolom kata sandi wajib diisi.');
            $this->redirect('/profile');
        }

        if (strlen($newPassword) < 8) {
            Session::flash('error_password', 'Kata sandi baru minimal harus 8 karakter.');
            $this->redirect('/profile');
        }

        if (!hash_equals($newPassword, $confirmPassword)) {
            Session::flash('error_password', 'Konfirmasi kata sandi baru tidak cocok.');
            $this->redirect('/profile');
        }

        $user = $this->model->findById($userId);
        if ($user === null || !password_verify($currentPassword, $user['password_hash'])) {
            Session::flash('error_password', 'Kata sandi saat ini tidak sesuai.');
            $this->redirect('/profile');
        }

        if (password_verify($newPassword, $user['password_hash'])) {
            Session::flash('error_password', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
            $this->redirect('/profile');
        }

        $this->model->updatePassword($userId, $newPassword);
        session_regenerate_id(true);

        Session::flash('success_password', 'Kata sandi Anda berhasil diperbarui.');
        $this->redirect('/profile');
    }
}