<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function category(Request $request, Category $category): View
    {
        $category->load(['children', 'parent']);
        $categoryIds = collect([$category->id])->merge($category->children->pluck('id'));

        $products = Product::query()
            ->with(['images' => fn ($q) => $q->orderByDesc('is_primary')])
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('front.category.show', compact('category', 'products'));
    }

    public function product(Product $product): View
    {
        if (! $product->is_active) {
            abort(404);
        }

        $product->load([
            'category',
            'supplier',
            'images' => fn ($q) => $q->orderByDesc('is_primary'),
        ]);

        $relatedProducts = Product::query()
            ->with(['images' => fn ($q) => $q->orderByDesc('is_primary')])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->latest()
            ->limit(4)
            ->get();

        return view('front.product.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->with(['images' => fn ($q2) => $q2->orderByDesc('is_primary')])
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('slug', 'like', '%'.$q.'%')
                        ->orWhere('description', 'like', '%'.$q.'%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('front.search', compact('products', 'q'));
    }
}
