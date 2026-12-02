<?php use App\Config\App; use App\Core\View; ?>
<?php $isMasuk = $trx['tipe'] === 'masuk'; ?>

<!-- Header Dokumen Bukti -->
<div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-start">
    <div>
        <h1 class="text-xl font-bold uppercase tracking-wide text-slate-900"><?= App::NAME ?></h1>
        <p class="text-xs text-slate-600 mt-0.5">Dokumen Resmi Mutasi Inventaris Gudang</p>
    </div>
    <div class="text-right">
        <span class="inline-block px-3 py-1 border-2 border-slate-900 font-bold text-xs uppercase tracking-wider">
            <?= $isMasuk ? 'Bukti Penerimaan Barang' : 'Bukti Pengeluaran Barang' ?>
        </span>
        <p class="font-mono text-sm font-bold text-slate-900 mt-2"><?= View::escape($trx['kode_transaksi']) ?></p>
    </div>
</div>

<!-- Informasi Meta Transaksi -->
<div class="grid grid-cols-2 gap-4 text-xs mb-6 bg-slate-50 p-4 rounded border border-slate-300">
    <div class="space-y-1.5">
        <p><span class="text-slate-500 inline-block w-32">Tanggal Transaksi</span>: <span class="font-semibold"><?= date('d F Y, H:i', strtotime($trx['tanggal_transaksi'])) ?> WIB</span></p>
        <p><span class="text-slate-500 inline-block w-32">Jenis Mutasi</span>: <span class="font-bold uppercase"><?= $isMasuk ? 'Stok Masuk (IN)' : 'Stok Keluar (OUT)' ?></span></p>
        <p><span class="text-slate-500 inline-block w-32">Petugas Input</span>: <span class="font-semibold"><?= View::escape($trx['operator']) ?></span></p>
    </div>
    <div class="space-y-1.5">
        <p><span class="text-slate-500 inline-block w-32">Kategori Barang</span>: <span class="font-semibold"><?= View::escape($trx['nama_kategori']) ?></span></p>
        <p><span class="text-slate-500 inline-block w-32">Lokasi Penyimpanan</span>: <span class="font-semibold"><?= View::escape($trx['lokasi_rak'] ?? '-') ?></span></p>
        <p><span class="text-slate-500 inline-block w-32">Waktu Cetak</span>: <span><?= date('d/m/Y H:i') ?></span></p>
    </div>
</div>

<!-- Rincian Barang -->
<table class="w-full text-left border-collapse border border-slate-400 text-xs mb-6">
    <thead>
        <tr class="bg-slate-100 border-b border-slate-400 font-bold text-slate-800 uppercase">
            <th class="border border-slate-400 py-2.5 px-3">Kode Barang</th>
            <th class="border border-slate-400 py-2.5 px-3">Nama Barang</th>
            <th class="border border-slate-400 py-2.5 px-3 text-center">Stok Awal</th>
            <th class="border border-slate-400 py-2.5 px-3 text-center">Jumlah Mutasi</th>
            <th class="border border-slate-400 py-2.5 px-3 text-center">Stok Akhir</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="border border-slate-400 py-3 px-3 font-mono font-semibold"><?= View::escape($trx['kode_barang']) ?></td>
            <td class="border border-slate-400 py-3 px-3 font-medium"><?= View::escape($trx['nama_barang']) ?></td>
            <td class="border border-slate-400 py-3 px-3 text-center"><?= (int) $trx['stok_sebelum'] ?> <?= View::escape($trx['satuan']) ?></td>
            <td class="border border-slate-400 py-3 px-3 text-center font-bold text-sm">
                <?= $isMasuk ? '+' : '-' ?><?= (int) $trx['jumlah'] ?> <?= View::escape($trx['satuan']) ?>
            </td>
            <td class="border border-slate-400 py-3 px-3 text-center font-semibold"><?= (int) $trx['stok_sesudah'] ?> <?= View::escape($trx['satuan']) ?></td>
        </tr>
    </tbody>
</table>

<!-- Keterangan -->
<div class="border border-slate-300 rounded p-3 text-xs mb-10">
    <span class="font-bold text-slate-700 block mb-1">Keterangan / Referensi Dokumen:</span>
    <p class="text-slate-800"><?= View::escape($trx['keterangan'] ?? 'Tidak ada catatan tambahan.') ?></p>
</div>

<!-- Kolom Tanda Tangan Serah Terima -->
<div class="grid grid-cols-3 gap-6 text-xs text-center pt-4">
    <div>
        <p class="text-slate-700 mb-16"><?= $isMasuk ? 'Diserahkan Oleh (Supplier),' : 'Diminta / Diterima Oleh,' ?></p>
        <p class="font-bold underline text-slate-900">( .................................... )</p>
    </div>
    <div>
        <p class="text-slate-700 mb-16">Petugas Gudang,</p>
        <p class="font-bold underline text-slate-900"><?= View::escape($trx['operator']) ?></p>
    </div>
    <div>
        <p class="text-slate-700 mb-16">Mengetahui, Supervisor</p>
        <p class="font-bold underline text-slate-900">( .................................... )</p>
    </div>
</div>