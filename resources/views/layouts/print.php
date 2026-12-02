<?php use App\Config\App; use App\Core\View; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::escape($title ?? 'Cetak Dokumen') ?> - <?= App::NAME ?></title>
    <link rel="stylesheet" href="<?= App::BASE_URL ?>/assets/css/app.css">
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200 text-slate-900 antialiased min-h-screen py-6 px-4">

    <!-- Floating Action Bar (Otomatis hilang saat diprint) -->
    <div class="no-print max-w-4xl mx-auto mb-4 flex items-center justify-between bg-slate-900 text-white px-5 py-3 rounded-xl shadow-md">
        <span class="text-sm font-medium">Pratinjau Dokumen Siap Cetak</span>
        <div class="flex items-center gap-2.5">
            <button onclick="window.close()" class="px-3.5 py-1.5 text-xs font-medium bg-slate-700 hover:bg-slate-600 rounded-lg transition cursor-pointer">
                Tutup Tab
            </button>
            <button onclick="window.print()" class="px-4 py-1.5 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 rounded-lg transition cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Lembar Kertas A4 -->
    <div class="print-container max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-xl shadow-sm border border-slate-300">
        <?= $content ?>
    </div>

</body>
</html>