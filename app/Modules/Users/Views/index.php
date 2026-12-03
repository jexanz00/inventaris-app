<?php use App\Config\App; use App\Core\Auth; use App\Core\Csrf; use App\Core\View; ?>

<?php if (!empty($success)): ?>
    <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
        <?= View::escape($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800">
        <?= View::escape($error) ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Toolbar Pencarian & Tambah -->
    <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form action="<?= App::BASE_URL ?>/users" method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
            <input type="text" name="q" value="<?= View::escape($search) ?>"
                placeholder="Cari nama, username, atau email..."
                class="w-full sm:w-64 px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">

            <select name="role" onchange="this.form.submit()"
                class="px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                <option value="">Semua Role</option>
                <option value="superadmin" <?= $selectedRole === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= $selectedRole === 'user' ? 'selected' : '' ?>>User (Staff)</option>
            </select>

            <button type="submit" class="px-4 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                Filter
            </button>
            <?php if ($search !== '' || $selectedRole !== ''): ?>
                <a href="<?= App::BASE_URL ?>/users" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 text-center">
                    Reset
                </a>
            <?php endif; ?>
        </form>

       <div class="flex items-center gap-2.5 shrink-0">
            <form action="<?= App::BASE_URL ?>/users/backup-sql" method="POST"
                onsubmit="return confirm('Unduh seluruh backup database SQL sekarang?');">
                <?= Csrf::field() ?>
                <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition cursor-pointer">
                    Backup SQL
                </button>
            </form>

            <a href="<?= App::BASE_URL ?>/users/create"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                + Tambah Pengguna
            </a>
        </div>
    </div>

    <!-- Tabel Daftar Pengguna -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Nama & Email</th>
                    <th class="py-3.5 px-4">Username</th>
                    <th class="py-3.5 px-4 text-center">Role</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4">Login Terakhir</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">Tidak ada data pengguna ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <?php
                        $isSelf = (int) $u['id'] === Auth::id();
                        $isActive = (int) $u['is_active'] === 1;
                        $roleBadge = match ($u['role']) {
                            'superadmin' => 'bg-purple-100 text-purple-800',
                            'admin' => 'bg-indigo-100 text-indigo-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-900">
                                    <?= View::escape($u['nama_lengkap']) ?>
                                    <?php if ($isSelf): ?>
                                        <span class="ml-1.5 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-slate-200 text-slate-700">Anda</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-slate-500"><?= View::escape($u['email']) ?></div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-700">
                                <?= View::escape($u['username']) ?>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold uppercase <?= $roleBadge ?>">
                                    <?= View::escape($u['role']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                <?= $u['last_login_at'] ? date('d M Y, H:i', strtotime($u['last_login_at'])) : 'Belum pernah' ?>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?= App::BASE_URL ?>/users/edit/<?= (int) $u['id'] ?>"
                                        class="px-2.5 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded hover:bg-indigo-100 transition">
                                        Edit
                                    </a>
                                    <?php if (!$isSelf): ?>
                                        <form action="<?= App::BASE_URL ?>/users/toggle-status/<?= (int) $u['id'] ?>" method="POST"
                                            onsubmit="return confirm('<?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?> akun <?= View::escape($u['username']) ?>?');">
                                            <?= Csrf::field() ?>
                                            <button type="submit"
                                                class="px-2.5 py-1 text-xs font-medium rounded transition cursor-pointer <?= $isActive ? 'text-amber-700 bg-amber-50 hover:bg-amber-100' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100' ?>">
                                                <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>