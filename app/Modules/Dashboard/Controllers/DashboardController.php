<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Modules\Dashboard\Models\DashboardModel;

final class DashboardController extends Controller
{
    private DashboardModel $model;

    public function __construct()
    {
        Auth::requireAuth();
        $this->model = new DashboardModel();
    }

   public function index(): void
    {
        $this->view('Dashboard/index', [
            'title' => 'Ringkasan Inventaris',
            'stats' => $this->model->getSummaryStats(),
            'monthlyTrend' => $this->model->getMonthlyTrend(6),
            'lowStockItems' => $this->model->getLowStockItems(10),
            'recentTransactions' => $this->model->getRecentTransactions(5),
        ]);
    }
}