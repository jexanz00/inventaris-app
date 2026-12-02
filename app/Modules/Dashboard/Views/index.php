<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total Jenis Barang</p>
        <p class="text-3xl font-bold text-slate-800 mt-2"><?= $stats['total_barang'] ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Stok Menipis</p>
        <p class="text-3xl font-bold text-amber-600 mt-2"><?= $stats['stok_menipis'] ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Transaksi Hari Ini</p>
        <p class="text-3xl font-bold text-indigo-600 mt-2"><?= $stats['transaksi_hari_ini'] ?></p>
    </div>
</div>

<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
    <h2 class="text-base font-semibold text-slate-800 mb-2">Sistem Siap Digunakan</h2>
    <p class="text-sm text-slate-600">Arsitektur Modular MVC telah terpasang. Silakan lanjutkan dengan pembuatan skema database dan modul CRUD.</p>
</div>