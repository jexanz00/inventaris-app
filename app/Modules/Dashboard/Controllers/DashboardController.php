<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Controllers;

use App\Core\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->view('Dashboard/index', [
            'title' => 'Ringkasan Inventaris',
            'stats' => [
                'total_barang' => 142,
                'stok_menipis' => 8,
                'transaksi_hari_ini' => 24,
            ]
        ]);
    }
}