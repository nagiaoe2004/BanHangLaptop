<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Product;
use App\Models\StorefrontSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $storefront = StorefrontSetting::current();
        $allProducts = Product::where('is_active', true)
            ->with(['images' => fn ($q) => $q->orderByDesc('is_primary')])
            ->latest()
            ->get();

        $featuredProducts = $allProducts;
        $featuredCategory = null;
        if ($storefront->featured_category_id) {
            $featuredCategory = Category::query()
                ->with('children:id,parent_id')
                ->find($storefront->featured_category_id);

            if ($featuredCategory) {
                $categoryIds = [$featuredCategory->id, ...$featuredCategory->children->pluck('id')->all()];
                $featuredProducts = $allProducts->whereIn('category_id', $categoryIds)->values();
            }
        }

        $selectedPrice = $request->string('price')->toString();
        $priceTabs = $this->resolvePriceTabs($storefront->price_tabs);

        if ($selectedPrice !== '' && isset($priceTabs[$selectedPrice])) {
            $min = $priceTabs[$selectedPrice]['min'];
            $max = $priceTabs[$selectedPrice]['max'];
            $featuredProducts = $featuredProducts->filter(function (Product $product) use ($min, $max) {
                $price = $product->discount_price ?? $product->base_price;
                return ($min === null || $price >= $min) && ($max === null || $price < $max);
            })->values();
        }

        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([
                (object) ['title' => 'ASUS Vivobook S14/S16', 'subtitle' => 'Mỏng nhẹ, pin lâu, hiệu năng cao cho học tập và công việc.', 'image_path' => null, 'link_url' => null],
                (object) ['title' => 'Lenovo LOQ Gaming', 'subtitle' => 'Hiệu năng mạnh cho game và xử lý đồ họa.', 'image_path' => null, 'link_url' => null],
                (object) ['title' => 'Dell Inspiron Văn Phòng', 'subtitle' => 'Bền bỉ, ổn định cho sinh viên và dân công sở.', 'image_path' => null, 'link_url' => null],
            ]);
        }

        return view('front.home', [
            'flashSaleProducts' => $allProducts->whereNotNull('discount_price')->take(10)->values(),
            'officeProducts' => $featuredProducts->take(10)->values(),
            'categories' => Category::with('children')->whereNull('parent_id')->get(),
            'posts' => Post::where('is_published', true)->latest()->limit(4)->get(),
            'heroSlides' => $heroSlides,
            'storefront' => $storefront,
            'featuredCategory' => $featuredCategory,
            'featuredSectionTitle' => $storefront->featured_section_title ?: 'HỌC TẬP - VĂN PHÒNG',
            'priceTabs' => $priceTabs,
            'selectedPrice' => $selectedPrice,
        ]);
    }

    public function about()
    {
        return view('front.about');
    }

    /**
     * @param  array<int, mixed>|null  $storedTabs
     * @return array<string, array{label:string,min:?int,max:?int}>
     */
    private function resolvePriceTabs(?array $storedTabs): array
    {
        $fallback = [
            '5-10' => ['label' => '5TR-10TR', 'min' => 5000000, 'max' => 10000000],
            '10-20' => ['label' => '10TR-20TR', 'min' => 10000000, 'max' => 20000000],
            '20-30' => ['label' => '20TR-30TR', 'min' => 20000000, 'max' => 30000000],
            '30-40' => ['label' => '30TR-40TR', 'min' => 30000000, 'max' => 40000000],
            '40+' => ['label' => 'TRÊN 40TR', 'min' => 40000000, 'max' => null],
        ];

        if (empty($storedTabs)) {
            return $fallback;
        }

        $tabs = [];
        foreach ($storedTabs as $tab) {
            if (! is_array($tab)) {
                continue;
            }
            $key = (string) ($tab['key'] ?? '');
            $label = trim((string) ($tab['label'] ?? ''));

            if ($key === '' || $label === '') {
                continue;
            }

            $tabs[$key] = [
                'label' => strtoupper($label),
                'min' => isset($tab['min']) && $tab['min'] !== '' ? (int) $tab['min'] : null,
                'max' => isset($tab['max']) && $tab['max'] !== '' ? (int) $tab['max'] : null,
            ];
        }

        return $tabs ?: $fallback;
    }
}
