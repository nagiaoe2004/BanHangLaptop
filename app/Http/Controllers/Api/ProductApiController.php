<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::with(['category', 'images'])->where('is_active', true)->latest()->paginate(10);

        return response()->json($products);
    }
}
