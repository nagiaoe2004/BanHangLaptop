<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function paginateForAdmin(int $perPage = 12): LengthAwarePaginator
    {
        return Product::with(['category', 'supplier'])->latest()->paginate($perPage);
    }

    public function paginateForStorefront(int $perPage = 12): LengthAwarePaginator
    {
        return Product::with('images')
            ->where('is_active', true)
            ->latest()
            ->paginate($perPage);
    }
}
