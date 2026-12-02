<?php use App\Config\App; use App\Core\Auth; use App\Core\View; ?>

<!-- Kop Dokumen -->
<div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-start">
    <div>
        <h1 class="text-xl font-bold uppercase tracking-wide text-slate-900"><?= App::NAME ?></h1>
        <p class="text-xs text-slate-600 mt-0.5">Sistem Manajemen Inventaris & Logistik Gudang</p>
    </div>
    <div class="text-right">
        <h2 class="text-base font-bold uppercase text-slate-900">Laporan Mutasi Stok</h2>
        <p class="text-xs text-slate-600 mt-0.5">
            Periode: <span class="font-semibold"><?= date('d/m/Y', strtotime($startDate)) ?></span> s/d <span class="font-semibold"><?= date('d/m/Y', strtotime($endDate)) ?></span>
        </p>
        <?php if ($selectedTipe !== ''): ?>
            <p class="text-xs text-slate-600">Filter Jenis: <span class="uppercase font-semibold"><?= View::escape($selectedTipe) ?></span></p>
        <?php endif; ?>
    </div>
</div>

<!-- Ringkasan Angka -->
<div class="grid grid-cols-3 gap-4 mb-6 text-xs">
    <div class="border border-slate-300 rounded p-3">
        <span class="text-slate-500 block">Total Transaksi</span>
        <span class="text-base font-bold text-slate-900"><?= number_format((int) $summary['total_transaksi'], 0, ',', '.') ?> Mutasi</span>
    </div>
    <div class="border border-slate-300 rounded p-3">
        <span class="text-slate-500 block">Total Barang Masuk</span>
        <span class="text-base font-bold text-slate-900">+<?= number_format((int) $summary['total_masuk'], 0, ',', '.') ?> Unit</span>
    </div>
    <div class="border border-slate-300 rounded p-3">
        <span class="text-slate-500 block">Total Barang Keluar</span>
        <span class="text-base font-bold text-slate-900">-<?= number_format((int) $summary['total_keluar'], 0, ',', '.') ?> Unit</span>
    </div>
</div>

<!-- Tabel Data Cetak -->
<table class="w-full text-left border-collapse border border-slate-400 text-xs mb-8">
    <thead>
        <tr class="bg-slate-100 border-b border-slate-400 font-bold text-slate-800 uppercase">
            <th class="border border-slate-400 py-2 px-2.5">No</th>
            <th class="border border-slate-400 py-2 px-2.5">Tanggal</th>
            <th class="border border-slate-400 py-2 px-2.5">Kode Transaksi</th>
            <th class="border border-slate-400 py-2 px-2.5">Kode & Nama Barang</th>
            <th class="border border-slate-400 py-2 px-2.5 text-center">Jenis</th>
            <th class="border border-slate-400 py-2 px-2.5 text-right">Jumlah</th>
            <th class="border border-slate-400 py-2 px-2.5 text-center">Saldo</th>
            <th class="border border-slate-400 py-2 px-2.5">Operator</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($mutasiList)): ?>
            <tr>
                <td colspan="8" class="border border-slate-400 py-6 text-center text-slate-500">Tidak ada data transaksi pada periode ini.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($mutasiList as $index => $row): ?>
                <tr>
                    <td class="border border-slate-400 py-1.5 px-2.5 text-center"><?= $index + 1 ?></td>
                    <td class="border border-slate-400 py-1.5 px-2.5 whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td class="border border-slate-400 py-1.5 px-2.5 font-mono"><?= View::escape($row['kode_transaksi']) ?></td>
                    <td class="border border-slate-400 py-1.5 px-2.5">
                        <span class="font-semibold"><?= View::escape($row['kode_barang']) ?></span> - <?= View::escape($row['nama_barang']) ?>
                    </td>
                    <td class="border border-slate-400 py-1.5 px-2.5 text-center uppercase font-semibold"><?= View::escape($row['tipe']) ?></td>
                    <td class="border border-slate-400 py-1.5 px-2.5 text-right font-semibold">
                        <?= $row['tipe'] === 'masuk' ? '+' : '-' ?><?= (int) $row['jumlah'] ?> <?= View::escape($row['satuan']) ?>
                    </td>
                    <td class="border border-slate-400 py-1.5 px-2.5 text-center font-mono">
                        <?= (int) $row['stok_sebelum'] ?> &rarr; <?= (int) $row['stok_sesudah'] ?>
                    </td>
                    <td class="border border-slate-400 py-1.5 px-2.5"><?= View::escape($row['operator']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Blok Tanda Tangan Pengesahan -->
<div class="grid grid-cols-2 gap-8 text-xs mt-10 pt-4">
    <div>
        <p class="text-slate-600">Dicetak pada: <?= date('d/m/Y H:i') ?> WIB</p>
        <p class="text-slate-600">Oleh: <?= View::escape(Auth::user()['nama_lengkap'] ?? 'Administrator') ?></p>
    </div>
    <div class="text-center">
        <p class="text-slate-700 mb-16">Mengetahui, Kepala Gudang / Admin</p>
        <p class="font-bold underline text-slate-900">( ................................................ )</p>
    </div>
</div>