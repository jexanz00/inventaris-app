<?php use App\Config\App; use App\Core\View; ?>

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
    <!-- Toolbar Filter & Tombol Mutasi -->
    <div class="p-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form action="<?= App::BASE_URL ?>/transaksi" method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
            <input type="text" name="q" value="<?= View::escape($search) ?>"
                placeholder="Cari kode transaksi atau barang..."
                class="w-full sm:w-64 px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">

            <select name="tipe" onchange="this.form.submit()"
                class="px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                <option value="">Semua Jenis</option>
                <option value="masuk" <?= $selectedTipe === 'masuk' ? 'selected' : '' ?>>Stok Masuk</option>
                <option value="keluar" <?= $selectedTipe === 'keluar' ? 'selected' : '' ?>>Stok Keluar</option>
            </select>

            <button type="submit" class="px-4 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                Filter
            </button>
            <?php if ($search !== '' || $selectedTipe !== ''): ?>
                <a href="<?= App::BASE_URL ?>/transaksi" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 text-center">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="<?= App::BASE_URL ?>/transaksi/create?tipe=masuk"
                class="inline-flex items-center px-3.5 py-2 text-sm font-medium bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                + Stok Masuk
            </a>
            <a href="<?= App::BASE_URL ?>/transaksi/create?tipe=keluar"
                class="inline-flex items-center px-3.5 py-2 text-sm font-medium bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
                - Stok Keluar
            </a>
            <?php if (\App\Core\Auth::hasRole('superadmin', 'admin')): ?>
                <a href="<?= App::BASE_URL ?>/transaksi/opname"
                    class="inline-flex items-center px-3.5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Stock Opname
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabel Audit Trail Transaksi -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Waktu & Kode</th>
                    <th class="py-3.5 px-4">Barang</th>
                    <th class="py-3.5 px-4 text-center">Jenis</th>
                    <th class="py-3.5 px-4 text-right">Jumlah</th>
                    <th class="py-3.5 px-4 text-center">Mutasi Saldo</th>
                    <th class="py-3.5 px-4">Keterangan</th>
                    <th class="py-3.5 px-4">Operator</th>
                    <th class="py-3.5 px-4 text-center">Bukti</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500">Belum ada riwayat transaksi stok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <?php $isMasuk = $item['tipe'] === 'masuk'; ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-mono text-xs font-semibold text-slate-800">
                                    <?= View::escape($item['kode_transaksi']) ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <?= date('d M Y, H:i', strtotime($item['tanggal_transaksi'])) ?>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-900"><?= View::escape($item['nama_barang']) ?></div>
                                <div class="text-xs font-mono text-slate-500"><?= View::escape($item['kode_barang']) ?></div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $isMasuk ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                                    <?= $isMasuk ? 'MASUK' : 'KELUAR' ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold <?= $isMasuk ? 'text-emerald-600' : 'text-amber-600' ?>">
                                <?= $isMasuk ? '+' : '-' ?><?= (int) $item['jumlah'] ?> <?= View::escape($item['satuan']) ?>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-600">
                                <?= (int) $item['stok_sebelum'] ?> &rarr; <span class="font-bold text-slate-900"><?= (int) $item['stok_sesudah'] ?></span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                                <?= View::escape($item['keterangan'] ?? '-') ?>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <?= View::escape($item['operator']) ?>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="<?= App::BASE_URL ?>/transaksi/print/<?= (int) $item['id'] ?>" target="_blank"
                                    class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-slate-700 bg-slate-100 rounded hover:bg-slate-200 transition">
                                    Cetak
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= $paginator->render(['q' => $search, 'tipe' => $selectedTipe]) ?>
</div>