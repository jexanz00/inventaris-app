<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-4xl space-y-6">
    <!-- Bagian 1: Informasi Dasar Profil -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Informasi Akun</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui identitas tampilan dan alamat email kontak Anda.</p>
        </div>

        <div class="p-6">
            <?php if (!empty($successProfile)): ?>
                <div class="mb-5 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                    <?= View::escape($successProfile) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorProfile)): ?>
                <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                    <?= View::escape($errorProfile) ?>
                </div>
            <?php endif; ?>

            <form action="<?= App::BASE_URL ?>/profile/update" method="POST" class="space-y-5">
                <?= Csrf::field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                        <input type="text" disabled value="<?= View::escape($user['username']) ?>"
                            class="w-full px-3.5 py-2 text-sm font-mono rounded-lg border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Role Hak Akses</label>
                        <input type="text" disabled value="<?= strtoupper(View::escape($user['role'])) ?>"
                            class="w-full px-3.5 py-2 text-sm font-semibold rounded-lg border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" required maxlength="100" value="<?= View::escape($user['nama_lengkap']) ?>"
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Email *</label>
                        <input type="email" name="email" required maxlength="100" value="<?= View::escape($user['email']) ?>"
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-between text-xs text-slate-500">
                    <span>Terdaftar sejak: <?= date('d M Y', strtotime($user['created_at'])) ?></span>
                    <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian 2: Keamanan & Ubah Password -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Ubah Kata Sandi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pastikan menggunakan kombinasi minimal 8 karakter untuk menjaga keamanan akun.</p>
        </div>

        <div class="p-6">
            <?php if (!empty($successPassword)): ?>
                <div class="mb-5 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                    <?= View::escape($successPassword) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorPassword)): ?>
                <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                    <?= View::escape($errorPassword) ?>
                </div>
            <?php endif; ?>

            <form action="<?= App::BASE_URL ?>/profile/password" method="POST" class="space-y-5">
                <?= Csrf::field() ?>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Saat Ini *</label>
                    <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama Anda"
                        class="w-full sm:w-1/2 px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Baru *</label>
                        <input type="password" name="new_password" required minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi Baru *</label>
                        <input type="password" name="confirm_password" required minlength="8" placeholder="Ulangi kata sandi baru"
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-5 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>