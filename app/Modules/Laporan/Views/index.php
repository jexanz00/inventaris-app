<?php use App\Config\App; use App\Core\View; ?>

<?php
$exportMutasiQuery = http_build_query([
    'start' => $startDate,
    'end' => $endDate,
    'tipe' => $selectedTipe,
]);
?>

<!-- Filter Rentang Tanggal & Tombol Ekspor -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <form action="<?= App::BASE_URL ?>/laporan" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 flex-1">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="start" value="<?= View::escape($startDate) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="end" value="<?= View::escape($endDate) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Jenis Mutasi</label>
                <select name="tipe"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <option value="">Semua Mutasi</option>
                    <option value="masuk" <?= $selectedTipe === 'masuk' ? 'selected' : '' ?>>Stok Masuk</option>
                    <option value="keluar" <?= $selectedTipe === 'keluar' ? 'selected' : '' ?>>Stok Keluar</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="w-full px-4 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                    Tampilkan Data
                </button>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0 pt-2 xl:pt-0">
            <a href="<?= App::BASE_URL ?>/laporan/export-mutasi?<?= $exportMutasiQuery ?>"
                class="inline-flex items-center px-4 py-2 text-sm font-medium bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                Ekspor Mutasi (CSV)
            </a>
            <a href="<?= App::BASE_URL ?>/laporan/export-stok"
                class="inline-flex items-center px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Ekspor Posisi Stok (CSV)
            </a>
            <a href="<?= App::BASE_URL ?>/laporan/print-mutasi?<?= $exportMutasiQuery ?>" target="_blank"
                class="inline-flex items-center px-4 py-2 text-sm font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition">
                Cetak Laporan
            </a>
        </div>
    </div>
</div>

<!-- Kartu Ringkasan Periode -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Frekuensi Transaksi</p>
        <p class="text-2xl font-bold text-slate-900 mt-1"><?= number_format((int) $summary['total_transaksi'], 0, ',', '.') ?> <span class="text-sm font-normal text-slate-500">Transaksi</span></p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Unit Masuk</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">+<?= number_format((int) $summary['total_masuk'], 0, ',', '.') ?> <span class="text-sm font-normal text-slate-500">Unit</span></p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Unit Keluar</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">-<?= number_format((int) $summary['total_keluar'], 0, ',', '.') ?> <span class="text-sm font-normal text-slate-500">Unit</span></p>
    </div>
</div>

<!-- Tabel Pratinjau Laporan -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-sm font-semibold text-slate-900">
            Pratinjau Mutasi Periode <?= date('d M Y', strtotime($startDate)) ?> &ndash; <?= date('d M Y', strtotime($endDate)) ?>
        </h2>
        <span class="text-xs text-slate-500"><?= count($mutasiList) ?> baris data</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Kode Transaksi</th>
                    <th class="py-3 px-4">Barang</th>
                    <th class="py-3 px-4 text-center">Jenis</th>
                    <th class="py-3 px-4 text-right">Jumlah</th>
                    <th class="py-3 px-4 text-center">Saldo (Awal &rarr; Akhir)</th>
                    <th class="py-3 px-4">Operator</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($mutasiList)): ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500">Tidak ada transaksi pada rentang tanggal yang dipilih.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mutasiList as $row): ?>
                        <?php $isMasuk = $row['tipe'] === 'masuk'; ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                <?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])) ?>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-800">
                                <?= View::escape($row['kode_transaksi']) ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-900"><?= View::escape($row['nama_barang']) ?></div>
                                <div class="text-xs text-slate-500"><?= View::escape($row['kode_barang']) ?> &bull; <?= View::escape($row['nama_kategori']) ?></div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold <?= $isMasuk ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                                    <?= $isMasuk ? 'MASUK' : 'KELUAR' ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-semibold <?= $isMasuk ? 'text-emerald-600' : 'text-amber-600' ?>">
                                <?= $isMasuk ? '+' : '-' ?><?= (int) $row['jumlah'] ?> <?= View::escape($row['satuan']) ?>
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-xs text-slate-600">
                                <?= (int) $row['stok_sebelum'] ?> &rarr; <span class="font-bold text-slate-900"><?= (int) $row['stok_sesudah'] ?></span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <?= View::escape($row['operator']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>