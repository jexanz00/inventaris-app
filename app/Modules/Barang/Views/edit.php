<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <?php if (!empty($error)): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= View::escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::BASE_URL ?>/barang/update/<?= (int) $barang['id'] ?>" method="POST" class="space-y-5">
        <?= Csrf::field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Barang *</label>
                <input type="text" name="kode_barang" required value="<?= View::escape($barang['kode_barang']) ?>"
                    class="w-full px-3.5 py-2 text-sm uppercase rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                <select name="kategori_id" required
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <?php foreach ($kategoris as $kat): ?>
                        <option value="<?= (int) $kat['id'] ?>" <?= (int) $barang['kategori_id'] === (int) $kat['id'] ? 'selected' : '' ?>>
                            <?= View::escape($kat['kode_kategori'] . ' - ' . $kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang *</label>
            <input type="text" name="nama_barang" required value="<?= View::escape($barang['nama_barang']) ?>"
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Saat Ini</label>
                <input type="text" disabled value="<?= (int) $barang['stok'] ?> (Ubah via Transaksi)"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Minimum *</label>
                <input type="number" name="stok_minimum" min="0" required value="<?= (int) $barang['stok_minimum'] ?>"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Satuan *</label>
                <input type="text" name="satuan" required value="<?= View::escape($barang['satuan']) ?>"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp) *</label>
                <input type="number" name="harga_satuan" min="0" step="100" required value="<?= (float) $barang['harga_satuan'] ?>"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Rak</label>
                <input type="text" name="lokasi_rak" value="<?= View::escape($barang['lokasi_rak'] ?? '') ?>"
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="<?= App::BASE_URL ?>/barang" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>