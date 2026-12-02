<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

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
        <form action="<?= App::BASE_URL ?>/kategori" method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
            <input type="text" name="q" value="<?= View::escape($search) ?>"
                placeholder="Cari kode atau nama kategori..."
                class="w-full sm:w-72 px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">

            <button type="submit" class="px-4 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                Cari
            </button>
            <?php if ($search !== ''): ?>
                <a href="<?= App::BASE_URL ?>/kategori" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 text-center">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <a href="<?= App::BASE_URL ?>/kategori/create"
            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shrink-0">
            + Tambah Kategori
        </a>
    </div>

    <!-- Tabel Kategori -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Kode</th>
                    <th class="py-3.5 px-4">Nama Kategori</th>
                    <th class="py-3.5 px-4">Deskripsi</th>
                    <th class="py-3.5 px-4 text-center">Jumlah Item</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500">Belum ada data kategori ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-slate-700">
                                <?= View::escape($item['kode_kategori']) ?>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-900">
                                <?= View::escape($item['nama_kategori']) ?>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-md truncate">
                                <?= View::escape($item['deskripsi'] ?? '-') ?>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                                    <?= (int) $item['total_barang'] ?> Barang
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?= App::BASE_URL ?>/kategori/edit/<?= (int) $item['id'] ?>"
                                        class="px-2.5 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded hover:bg-indigo-100 transition">
                                        Edit
                                    </a>
                                    <form action="<?= App::BASE_URL ?>/kategori/delete/<?= (int) $item['id'] ?>" method="POST"
                                        onsubmit="return confirm('Hapus kategori <?= View::escape($item['nama_kategori']) ?>?');">
                                        <?= Csrf::field() ?>
                                        <button type="submit"
                                            class="px-2.5 py-1 text-xs font-medium text-red-600 bg-red-50 rounded hover:bg-red-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>