<?php

namespace App\Services;

use App\Models\RevenueStat;
use Illuminate\Support\Collection;

class RevenueService
{
    public function topWeeklyProducts(): Collection
    {
        return RevenueStat::with('product')
            ->where('stat_date', '>=', now()->subDays(7)->toDateString())
            ->orderByDesc('sold_quantity')
            ->limit(5)
            ->get();
    }

    public function monthlyProfit(): Collection
    {
        return RevenueStat::query()
            ->selectRaw('DATE_FORMAT(stat_date, "%Y-%m") as month_key, SUM(profit_amount) as total_profit')
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get();
    }
}
