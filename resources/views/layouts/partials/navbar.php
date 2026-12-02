<?php use App\Core\View; ?>
<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
    <div class="flex items-center gap-4">
        <button id="openSidebar" class="lg:hidden text-slate-500 hover:text-slate-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <h1 class="text-lg font-semibold text-slate-800"><?= View::escape($title ?? 'Dashboard') ?></h1>
    </div>

    <div class="flex items-center gap-4">
        <span class="text-sm text-slate-600">Administrator</span>
        <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold text-sm">
            A
        </div>
    </div>
</header>