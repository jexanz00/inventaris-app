<?php use App\Config\App; use App\Core\Auth; use App\Core\View; ?>

<!DOCTYPE html>
    <html lang="id" class="h-full bg-slate-50">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= (int) $code ?> - <?= View::escape($title) ?> | <?= App::NAME ?></title>
        <link rel="stylesheet" href="<?= App::BASE_URL ?>/assets/css/app.css">
    </head>

    <body class="h-full flex items-center justify-center p-6 text-slate-800 antialiased">
        <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-2xl mb-5">
                <?= (int) $code ?>
            </div>

            <h1 class="text-xl font-bold text-slate-900"><?= View::escape($title) ?></h1>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                <?= View::escape($message) ?>
            </p>

            <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button onclick="history.back()"
                    class="w-full sm:w-auto px-4 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer">
                    &larr; Kembali
                </button>
                <a href="<?= App::BASE_URL ?><?= Auth::check() ? '/' : '/login' ?>"
                    class="w-full sm:w-auto px-5 py-2.5 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition">
                    <?= Auth::check() ? 'Ke Dashboard' : 'Halaman Login' ?>
                </a>
            </div>
        </div>
    </body>
</html>