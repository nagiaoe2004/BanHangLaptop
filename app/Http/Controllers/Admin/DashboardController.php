<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $revenueByMonth = Invoice::query()
            ->selectRaw('DATE_FORMAT(COALESCE(ordered_at, created_at), "%Y-%m") as month_key')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalInvoices' => Invoice::count(),
            'totalRevenue' => Invoice::sum('total_amount'),
            'revenueChartLabels' => $revenueByMonth->pluck('month_key')->values(),
            'revenueChartValues' => $revenueByMonth->pluck('revenue')->map(fn ($value) => (float) $value)->values(),
        ]);
    }
}
