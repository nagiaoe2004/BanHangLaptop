<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RevenueService;

class RevenueController extends Controller
{
    public function __construct(private readonly RevenueService $revenueService)
    {
    }

    public function index()
    {
        return view('admin.revenue.index', [
            'topWeeklyProducts' => $this->revenueService->topWeeklyProducts(),
            'monthlyProfit' => $this->revenueService->monthlyProfit(),
        ]);
    }
}
