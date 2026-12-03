<?php use App\Config\App; use App\Core\Auth; use App\Core\Csrf; use App\Core\View; ?>

<?php $currentUser = Auth::user(); ?>

<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
    <div class="flex items-center gap-4">
        <button id="openSidebar" class="lg:hidden text-slate-500 hover:text-slate-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <h1 class="text-lg font-semibold text-slate-800"><?= View::escape($title ?? 'Dashboard') ?></h1>
    </div>

    <div class="flex items-center gap-4">
        <a href="<?= App::BASE_URL ?>/profile" title="Pengaturan Profil" class="text-right hidden sm:block group">
            <p class="text-sm font-medium text-slate-800 group-hover:text-indigo-600 transition">
                <?= View::escape($currentUser['nama_lengkap'] ?? 'Guest') ?>
            </p>
            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded bg-indigo-50 text-indigo-700">
                <?= View::escape($currentUser['role'] ?? '') ?>
            </span>
        </a>
        <form action="<?= App::BASE_URL ?>/logout" method="POST">
            <?= Csrf::field() ?>
            <button type="submit" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                Keluar
            </button>
        </form>
    </div>
</header>