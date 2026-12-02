<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <?php if (!empty($error)): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= View::escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::BASE_URL ?>/kategori/update/<?= (int) $kategori['id'] ?>" method="POST" class="space-y-5">
        <?= Csrf::field() ?>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kategori *</label>
            <input type="text" name="kode_kategori" required maxlength="20" value="<?= View::escape($kategori['kode_kategori']) ?>"
                class="w-full px-3.5 py-2 text-sm uppercase rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori *</label>
            <input type="text" name="nama_kategori" required maxlength="100" value="<?= View::escape($kategori['nama_kategori']) ?>"
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600"><?= View::escape($kategori['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="<?= App::BASE_URL ?>/kategori" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>