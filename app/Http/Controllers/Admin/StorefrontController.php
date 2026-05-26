<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\StorefrontSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function edit(): View
    {
        $setting = StorefrontSetting::current();
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.storefront.edit', compact('setting', 'slides', 'categories'));
    }

    public function updateLayout(Request $request): RedirectResponse
    {
        $request->validate([
            'homepage_banner' => ['nullable', 'image', 'max:5120'],
            'hero_side_image' => ['nullable', 'image', 'max:5120'],
            'featured_section_title' => ['nullable', 'string', 'max:255'],
            'featured_category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'tab_label' => ['nullable', 'array'],
            'tab_label.*' => ['nullable', 'string', 'max:30'],
            'tab_min' => ['nullable', 'array'],
            'tab_min.*' => ['nullable', 'integer', 'min:0'],
            'tab_max' => ['nullable', 'array'],
            'tab_max.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $setting = StorefrontSetting::current();

        if ($request->hasFile('homepage_banner')) {
            if ($setting->homepage_banner_path) {
                Storage::disk('public')->delete($setting->homepage_banner_path);
            }
            $setting->homepage_banner_path = $request->file('homepage_banner')->store('uploads/storefront', 'public');
        }

        if ($request->hasFile('hero_side_image')) {
            if ($setting->hero_side_image_path) {
                Storage::disk('public')->delete($setting->hero_side_image_path);
            }
            $setting->hero_side_image_path = $request->file('hero_side_image')->store('uploads/storefront', 'public');
        }

        if ($request->hasAny(['featured_section_title', 'featured_category_id']) || is_array($request->input('tab_label'))) {
            $setting->featured_section_title = $request->input('featured_section_title') ?: 'HỌC TẬP - VĂN PHÒNG';
            $setting->featured_category_id = $request->input('featured_category_id') ?: null;
            $setting->price_tabs = $this->buildPriceTabs($request);
        }

        $setting->save();

        return redirect()->route('admin.storefront.edit')->with('success', 'Đã cập nhật cấu hình trang chủ.');
    }

    public function clearAsset(Request $request): RedirectResponse
    {
        $field = $request->validate(['field' => ['required', 'in:homepage_banner,hero_side_image']])['field'];
        $setting = StorefrontSetting::current();

        if ($field === 'homepage_banner' && $setting->homepage_banner_path) {
            Storage::disk('public')->delete($setting->homepage_banner_path);
            $setting->homepage_banner_path = null;
        }
        if ($field === 'hero_side_image' && $setting->hero_side_image_path) {
            Storage::disk('public')->delete($setting->hero_side_image_path);
            $setting->hero_side_image_path = null;
        }
        $setting->save();

        return redirect()->route('admin.storefront.edit')->with('success', 'Đã gỡ ảnh.');
    }

    public function storeSlide(Request $request): RedirectResponse
    {
        $data = $this->validatedSlide($request);
        $data['image_path'] = $request->hasFile('image')
            ? $request->file('image')->store('uploads/storefront/slides', 'public')
            : null;

        HeroSlide::create($data);

        return redirect()->route('admin.storefront.edit')->with('success', 'Đã thêm slide.');
    }

    public function updateSlide(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $this->validatedSlide($request);

        if ($request->hasFile('image')) {
            if ($heroSlide->image_path) {
                Storage::disk('public')->delete($heroSlide->image_path);
            }
            $data['image_path'] = $request->file('image')->store('uploads/storefront/slides', 'public');
        } else {
            unset($data['image_path']);
        }

        $heroSlide->update($data);

        return redirect()->route('admin.storefront.edit')->with('success', 'Đã cập nhật slide.');
    }

    public function destroySlide(HeroSlide $heroSlide): RedirectResponse
    {
        if ($heroSlide->image_path) {
            Storage::disk('public')->delete($heroSlide->image_path);
        }
        $heroSlide->delete();

        return redirect()->route('admin.storefront.edit')->with('success', 'Đã xóa slide.');
    }

    private function validatedSlide(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['image']);

        return $data;
    }

    private function buildPriceTabs(Request $request): array
    {
        $labels = $request->input('tab_label', []);
        $mins = $request->input('tab_min', []);
        $maxs = $request->input('tab_max', []);

        $tabs = [];
        foreach ($labels as $idx => $label) {
            $label = trim((string) $label);
            if ($label === '') {
                continue;
            }

            $min = isset($mins[$idx]) && $mins[$idx] !== '' ? (int) $mins[$idx] : null;
            $max = isset($maxs[$idx]) && $maxs[$idx] !== '' ? (int) $maxs[$idx] : null;

            if ($min !== null && $max !== null && $max <= $min) {
                continue;
            }

            $tabs[] = [
                'key' => 'tab_'.($idx + 1),
                'label' => strtoupper($label),
                'min' => $min,
                'max' => $max,
            ];
        }

        return array_values($tabs);
    }
}
