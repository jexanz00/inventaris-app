<?php use App\Config\App; use App\Core\View; ?>

<!-- Kartu Statistik Utama -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jenis Barang</p>
        <p class="text-2xl font-bold text-slate-900 mt-2"><?= number_format($stats['total_jenis_barang'], 0, ',', '.') ?> <span class="text-sm font-normal text-slate-500">SKU</span></p>
        <p class="text-xs text-slate-500 mt-1">Total fisik: <?= number_format($stats['total_unit_stok'], 0, ',', '.') ?> unit</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Estimasi Nilai Aset</p>
        <p class="text-2xl font-bold text-slate-900 mt-2">Rp <?= number_format($stats['total_nilai_aset'], 0, ',', '.') ?></p>
        <p class="text-xs text-slate-500 mt-1">Akumulasi stok &times; harga satuan</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Perlu Restock</p>
        <p class="text-2xl font-bold <?= $stats['stok_menipis'] > 0 ? 'text-amber-600' : 'text-emerald-600' ?> mt-2">
            <?= $stats['stok_menipis'] ?> <span class="text-sm font-normal text-slate-500">Item</span>
        </p>
        <p class="text-xs text-slate-500 mt-1">Stok &le; batas minimum</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Transaksi Hari Ini</p>
        <p class="text-2xl font-bold text-indigo-600 mt-2"><?= $stats['transaksi_hari_ini'] ?> <span class="text-sm font-normal text-slate-500">Mutasi</span></p>
        <p class="text-xs text-slate-500 mt-1">
            <span class="text-emerald-600 font-medium">+<?= $stats['unit_masuk_hari_ini'] ?> masuk</span> &bull;
            <span class="text-amber-600 font-medium">-<?= $stats['unit_keluar_hari_ini'] ?> keluar</span>
        </p>
    </div>
</div>

<!-- Grafik Tren Pergerakan Stok 6 Bulan Terakhir -->
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
        <div>
            <h2 class="text-sm font-semibold text-slate-900">Tren Pergerakan Stok (6 Bulan Terakhir)</h2>
            <p class="text-xs text-slate-500">Perbandingan volume unit masuk dan unit keluar per bulan</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium">
            <span class="inline-flex items-center gap-1.5 text-slate-700">
                <span class="w-3 h-3 rounded-sm bg-emerald-500 inline-block"></span> Stok Masuk
            </span>
            <span class="inline-flex items-center gap-1.5 text-slate-700">
                <span class="w-3 h-3 rounded-sm bg-amber-500 inline-block"></span> Stok Keluar
            </span>
        </div>
    </div>

    <div class="relative h-64 w-full">
        <canvas id="stockTrendChart"></canvas>
    </div>
</div>

<!-- Grid Konten Bawah -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Tabel Peringatan Stok Menipis (2 Kolom) -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Peringatan Stok Menipis / Habis</h2>
                <p class="text-xs text-slate-500">Diurutkan berdasarkan tingkat defisit stok tertinggi</p>
            </div>
            <a href="<?= App::BASE_URL ?>/barang" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">
                Semua Barang &rarr;
            </a>
        </div>

        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4">Barang</th>
                        <th class="py-3 px-4">Lokasi</th>
                        <th class="py-3 px-4 text-right">Sisa / Min</th>
                        <th class="py-3 px-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($lowStockItems)): ?>
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500">Seluruh stok barang berada di atas batas minimum.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($lowStockItems as $item): ?>
                            <?php $isEmpty = (int) $item['stok'] === 0; ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3 px-4">
                                    <div class="font-medium text-slate-900"><?= View::escape($item['nama_barang']) ?></div>
                                    <div class="text-xs text-slate-500">
                                        <span class="font-mono"><?= View::escape($item['kode_barang']) ?></span> &bull; <?= View::escape($item['nama_kategori']) ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    <?= View::escape($item['lokasi_rak'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $isEmpty ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' ?>">
                                        <?= (int) $item['stok'] ?> / <?= (int) $item['stok_minimum'] ?> <?= View::escape($item['satuan']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <a href="<?= App::BASE_URL ?>/transaksi/create?tipe=masuk"
                                        class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 rounded hover:bg-emerald-100 transition">
                                        + Restock
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Aktivitas Transaksi Terbaru (1 Kolom) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-slate-900">Mutasi Terakhir</h2>
            <a href="<?= App::BASE_URL ?>/transaksi" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">
                Riwayat &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-200 flex-1">
            <?php if (empty($recentTransactions)): ?>
                <div class="py-8 px-4 text-center text-sm text-slate-500">Belum ada aktivitas transaksi.</div>
            <?php else: ?>
                <?php foreach ($recentTransactions as $trx): ?>
                    <?php $isMasuk = $trx['tipe'] === 'masuk'; ?>
                    <div class="p-4 hover:bg-slate-50 transition flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate"><?= View::escape($trx['nama_barang']) ?></p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                <?= View::escape($trx['operator']) ?> &bull; <?= date('d M, H:i', strtotime($trx['tanggal_transaksi'])) ?>
                            </p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded <?= $isMasuk ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                            <?= $isMasuk ? '+' : '-' ?><?= (int) $trx['jumlah'] ?> <?= View::escape($trx['satuan']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('stockTrendChart');
    if (!ctx) return;

    const trendData = <?= json_encode($monthlyTrend, JSON_THROW_ON_ERROR) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: trendData.labels,
            datasets: [
                {
                    label: 'Stok Masuk (Unit)',
                    data: trendData.masuk,
                    backgroundColor: '#10b981',
                    borderRadius: 6,
                    maxBarThickness: 32
                },
                {
                    label: 'Stok Keluar (Unit)',
                    data: trendData.keluar,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                    maxBarThickness: 32
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: { size: 12 }
                    }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: {
                        color: '#f1f5f9'
                    },
                    ticks: {
                        precision: 0,
                        color: '#64748b',
                        font: { size: 12 }
                    }
                }
            }
        }
    });
});
</script>