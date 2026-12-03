<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-3xl space-y-6">
    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800">
            <p class="font-semibold"><?= View::escape($error) ?></p>
            <?php if (!empty($importErrors)): ?>
                <ul class="mt-2 list-disc list-inside space-y-1 text-xs text-red-700 font-mono">
                    <?php foreach ($importErrors as $errLine): ?>
                        <li><?= View::escape($errLine) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Kartu Panduan & Unduh Template -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-200">
            <div>
                <h2 class="text-base font-semibold text-slate-900">1. Siapkan File CSV Sesuai Template</h2>
                <p class="text-xs text-slate-500 mt-0.5">Mendukung pemisah titik koma (;) bawaan Excel Indonesia maupun koma (,).</p>
            </div>
            <a href="<?= App::BASE_URL ?>/barang/import/template"
                class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shrink-0">
                Unduh Template CSV
            </a>
        </div>

        <div class="mt-4">
            <p class="text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Referensi Kode Kategori Aktif:</p>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($kategoris as $kat): ?>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs bg-slate-100 text-slate-700 border border-slate-200">
                        <strong class="font-mono text-indigo-700 mr-1.5"><?= View::escape($kat['kode_kategori']) ?></strong>
                        (<?= View::escape($kat['nama_kategori']) ?>)
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Form Unggah File CSV -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-1">2. Unggah File CSV Barang</h2>
        <p class="text-xs text-slate-500 mb-5">Validasi bersifat atomik: jika ada 1 baris bermasalah, seluruh proses dibatalkan agar tidak terjadi data ganda.</p>

        <form action="<?= App::BASE_URL ?>/barang/import" method="POST" enctype="multipart/form-data" class="space-y-5">
            <?= Csrf::field() ?>

            <div>
                <label for="csv_file" class="block text-sm font-medium text-slate-700 mb-2">Pilih File (.csv, Maks. 2 MB) *</label>
                <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" required
                    class="block w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-300 rounded-lg cursor-pointer">
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="<?= App::BASE_URL ?>/barang" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                    Kembali
                </a>
                <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                    Mulai Impor Data
                </button>
            </div>
        </form>
    </div>
</div>