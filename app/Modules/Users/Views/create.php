<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <?php if (!empty($error)): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= View::escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::BASE_URL ?>/users/store" method="POST" class="space-y-5">
        <?= Csrf::field() ?>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="nama_lengkap" required maxlength="100" placeholder="Contoh: Budi Santoso"
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username *</label>
                <input type="text" name="username" required maxlength="50" placeholder="budi.santoso"
                    class="w-full px-3.5 py-2 text-sm lowercase rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Email *</label>
                <input type="email" name="email" required maxlength="100" placeholder="budi@inventaris.local"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Role Hak Akses *</label>
                <select name="role" required
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <option value="user" selected>User (Staff Gudang)</option>
                    <option value="admin">Admin (Kelola Master & Laporan)</option>
                    <option value="superadmin">Superadmin (Akses Penuh)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password Awal *</label>
                <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div class="flex items-center gap-2.5 pt-1">
            <input type="checkbox" id="is_active" name="is_active" value="1" checked
                class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-600">
            <label for="is_active" class="text-sm text-slate-700">Akun langsung aktif dan dapat login</label>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="<?= App::BASE_URL ?>/users" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Simpan Pengguna
            </button>
        </div>
    </form>
</div>