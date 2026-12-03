<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <div class="mb-5 p-3.5 rounded-lg bg-indigo-50 border border-indigo-200 text-xs text-indigo-800 leading-relaxed">
        <strong>Panduan Stock Opname:</strong> Masukkan jumlah fisik aktual yang ditemukan di rak gudang. Sistem akan menghitung selisih secara otomatis dan mencatat penyesuaian dengan kode transaksi <span class="font-mono font-semibold">OPN-...</span>.
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= View::escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::BASE_URL ?>/transaksi/opname/store" method="POST" class="space-y-5">
        <?= Csrf::field() ?>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Barang *</label>
            <select id="barangSelect" name="barang_id" required
                class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                <option value="" data-stok="" data-satuan="">-- Pilih Barang yang Diopname --</option>
                <?php foreach ($barangs as $brg): ?>
                    <option value="<?= (int) $brg['id'] ?>"
                        data-stok="<?= (int) $brg['stok'] ?>"
                        data-satuan="<?= View::escape($brg['satuan']) ?>">
                        <?= View::escape($brg['kode_barang'] . ' - ' . $brg['nama_barang']) ?> (Stok Sistem: <?= (int) $brg['stok'] ?> <?= View::escape($brg['satuan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <span class="block text-xs font-semibold text-slate-500 uppercase">Stok Sistem</span>
                <p id="displayStokSistem" class="text-lg font-bold text-slate-700 mt-1">-</p>
            </div>

            <div>
                <label for="stokFisikInput" class="block text-xs font-semibold text-slate-700 uppercase">Stok Fisik Aktual *</label>
                <input type="number" id="stokFisikInput" name="stok_fisik" min="0" required placeholder="0"
                    class="mt-1 w-full px-3 py-1.5 text-sm font-semibold rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>

            <div>
                <span class="block text-xs font-semibold text-slate-500 uppercase">Selisih (Variance)</span>
                <p id="displaySelisih" class="text-lg font-bold text-slate-400 mt-1">-</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Penyebab Selisih *</label>
            <select name="kategori_selisih" required
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                <option value="hitung_ulang">Selisih Hitung Ulang (Audit Fisik)</option>
                <option value="barang_rusak">Barang Rusak / Cacat Gudang</option>
                <option value="kedaluwarsa">Barang Kedaluwarsa (Expired)</option>
                <option value="hilang">Barang Hilang / Tidak Ditemukan</option>
                <option value="lainnya">Penyesuaian Lainnya</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Audit / Berita Acara</label>
            <textarea name="alasan" rows="3" placeholder="Contoh: Hasil audit stok bulanan Rak B-01, ditemukan 2 unit kemasan penyok."
                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="<?= App::BASE_URL ?>/transaksi" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Simpan Penyesuaian
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const barangSelect = document.getElementById('barangSelect');
    const stokFisikInput = document.getElementById('stokFisikInput');
    const displaySistem = document.getElementById('displayStokSistem');
    const displaySelisih = document.getElementById('displaySelisih');

    function updateVariance() {
        const selected = barangSelect.options[barangSelect.selectedIndex];
        const stokSistemRaw = selected ? selected.getAttribute('data-stok') : '';
        const satuan = selected ? selected.getAttribute('data-satuan') : '';

        if (stokSistemRaw === '' || stokSistemRaw === null) {
            displaySistem.textContent = '-';
            displaySelisih.textContent = '-';
            displaySelisih.className = 'text-lg font-bold text-slate-400 mt-1';
            return;
        }

        const stokSistem = parseInt(stokSistemRaw, 10);
        displaySistem.textContent = `${stokSistem} ${satuan}`;

        if (stokFisikInput.value === '') {
            displaySelisih.textContent = '-';
            displaySelisih.className = 'text-lg font-bold text-slate-400 mt-1';
            return;
        }

        const stokFisik = parseInt(stokFisikInput.value, 10);
        const diff = stokFisik - stokSistem;

        if (diff > 0) {
            displaySelisih.textContent = `+${diff} ${satuan}`;
            displaySelisih.className = 'text-lg font-bold text-emerald-600 mt-1';
        } else if (diff < 0) {
            displaySelisih.textContent = `${diff} ${satuan}`;
            displaySelisih.className = 'text-lg font-bold text-red-600 mt-1';
        } else {
            displaySelisih.textContent = `0 ${satuan} (Sesuai)`;
            displaySelisih.className = 'text-lg font-bold text-slate-600 mt-1';
        }
    }

    barangSelect.addEventListener('change', updateVariance);
    stokFisikInput.addEventListener('input', updateVariance);
});
</script>