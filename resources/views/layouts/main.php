<?php use App\Config\App; use App\Core\View; ?>

<!DOCTYPE html>

<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= View::escape($title ?? 'Dashboard') ?> - <?= App::NAME ?></title>

    <link rel="stylesheet" href="<?= App::BASE_URL ?>/assets/css/app.css">
</head>

<body class="h-full flex overflow-hidden text-slate-800 antialiased">
    <!-- Sidebar -->
    <?php require __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top Navbar -->
        <?php require __DIR__ . '/partials/navbar.php'; ?>

        <!-- Dynamic Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="max-w-7xl mx-auto">
                <?= $content ?>
            </div>
        </main>

        <!-- Footer -->
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </div>

    <script src="<?= App::BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>