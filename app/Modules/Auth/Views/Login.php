<?php use App\Config\App; use App\Core\Csrf; use App\Core\View; ?>

<div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight"><?= App::NAME ?></h1>
        <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola inventaris gudang</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= View::escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::BASE_URL ?>/login" method="POST" class="space-y-5">
        <?= Csrf::field() ?>

        <div>
            <label for="identifier" class="block text-sm font-medium text-slate-700 mb-1">Username atau Email</label>
            <input type="text" id="identifier" name="identifier" required autofocus
                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600"
                placeholder="superadmin / admin / staff">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" id="password" name="password" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600"
                placeholder="••••••••">
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg transition cursor-pointer">
            Masuk ke Sistem
        </button>
    </form>
</div>