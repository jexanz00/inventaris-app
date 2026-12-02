<?php use App\Config\App; use App\Core\View; ?>

<!DOCTYPE html>

<html lang="id" class="h-full bg-slate-100">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?= View::escape($title ?? 'Login') ?> - <?= App::NAME ?></title>
        
        <link rel="stylesheet" href="<?= App::BASE_URL ?>/assets/css/app.css">
    </head>

    <body class="h-full flex items-center justify-center p-4 text-slate-800 antialiased">
        <?= $content ?>
    </body>
</html>