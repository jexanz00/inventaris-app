<?php use App\Config\App; use App\Core\Auth; ?>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-300 transform -translate-x-full transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col">
    <div class="flex items-center justify-between h-16 px-6 bg-slate-950 text-white font-bold text-lg tracking-wider">
        <span><?= App::NAME ?></span>
        <button id="closeSidebar" class="lg:hidden text-slate-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <a href="<?= App::BASE_URL ?>/" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
            Dashboard
        </a>
        <a href="<?= App::BASE_URL ?>/barang" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
            Data Barang
        </a>

        <?php if (Auth::hasRole('superadmin', 'admin')): ?>
        <a href="<?= App::BASE_URL ?>/kategori" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
            Kategori
        </a>
        <a href="<?= App::BASE_URL ?>/laporan" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
            Laporan & Ekspor
        </a>
        <?php endif; ?>

        <a href="<?= App::BASE_URL ?>/transaksi" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
            Stok Masuk / Keluar
        </a>

        <?php if (Auth::hasRole('superadmin')): ?>
        <div class="pt-4 mt-4 border-t border-slate-800">
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Administrasi</p>
            <a href="<?= App::BASE_URL ?>/users" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg hover:bg-slate-800 hover:text-white transition">
                Manajemen Pengguna
            </a>
        </div>
        <?php endif; ?>
    </nav>
</aside>