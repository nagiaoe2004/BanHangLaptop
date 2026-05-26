<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Product;
use App\Models\StorefrontSetting;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCatalogAndStorefrontSeeder extends Seeder
{
    public function run(): void
    {
        if (! StorefrontSetting::query()->exists()) {
            StorefrontSetting::query()->create([
                'homepage_banner_path' => null,
                'hero_side_image_path' => null,
            ]);
        }

        $slideData = [
            ['sort_order' => 0, 'title' => 'ASUS Vivobook S14/S16', 'subtitle' => 'Mỏng nhẹ, pin lâu, hiệu năng cao cho học tập và công việc.', 'image_path' => null, 'link_url' => null, 'is_active' => true],
            ['sort_order' => 1, 'title' => 'Lenovo LOQ Gaming', 'subtitle' => 'Hiệu năng mạnh cho game và xử lý đồ họa.', 'image_path' => null, 'link_url' => null, 'is_active' => true],
            ['sort_order' => 2, 'title' => 'Dell Inspiron Văn Phòng', 'subtitle' => 'Bền bỉ, ổn định cho sinh viên và dân công sở.', 'image_path' => null, 'link_url' => null, 'is_active' => true],
        ];
        foreach ($slideData as $row) {
            HeroSlide::firstOrCreate(
                ['title' => $row['title']],
                $row
            );
        }

        $supplierA = Supplier::firstOrCreate(
            ['name' => 'Nhà phân phối TechOne'],
            ['phone' => '0243789456', 'email' => 'sales@techone.demo', 'address' => 'Hà Nội']
        );
        $supplierB = Supplier::firstOrCreate(
            ['name' => 'DigiWorld HCM'],
            ['phone' => '0283912345', 'email' => 'contact@digiworld.demo', 'address' => 'TP.HCM']
        );

        $catLaptop = Category::firstOrCreate(
            ['slug' => 'laptop'],
            ['name' => 'Laptop', 'parent_id' => null]
        );
        $catLinhKien = Category::firstOrCreate(
            ['slug' => 'linh-kien'],
            ['name' => 'Linh kiện', 'parent_id' => null]
        );
        Category::firstOrCreate(
            ['slug' => 'laptop-van-phong'],
            ['name' => 'Văn phòng', 'parent_id' => $catLaptop->id]
        );
        Category::firstOrCreate(
            ['slug' => 'laptop-gaming'],
            ['name' => 'Gaming', 'parent_id' => $catLaptop->id]
        );
        Category::firstOrCreate(
            ['slug' => 'ram-ssd'],
            ['name' => 'RAM & SSD', 'parent_id' => $catLinhKien->id]
        );

        $adminId = User::where('email', 'admin@mail.com')->value('id') ?? User::query()->value('id');

        if ($adminId) {
            Post::firstOrCreate(
                ['slug' => 'meo-chon-laptop-cho-sinh-vien-it-2026'],
                [
                    'title' => 'Mẹo chọn laptop cho sinh viên IT 2026',
                    'author_id' => $adminId,
                    'thumbnail' => null,
                    'video_url' => null,
                    'content' => '<p>Ưu tiên <strong>RAM 16GB</strong>, ổ <strong>NVMe 512GB</strong> và màn hình đủ sáng để code lâu.</p><p>Xem thêm khuyến mãi trên trang chủ.</p>',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
            Post::firstOrCreate(
                ['slug' => 'so-sanh-ultrabook-mong-nhe-duoi-15-trieu'],
                [
                    'title' => 'So sánh Ultrabook mỏng nhẹ dưới 15 triệu',
                    'author_id' => $adminId,
                    'thumbnail' => null,
                    'video_url' => null,
                    'content' => '<p>Các dòng <em>Vivobook</em>, <em>IdeaPad</em> đang có giá tốt cho mùa tựu trường.</p>',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }

        $products = [
            ['name' => 'Laptop Dell Inspiron 15 3520', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierA->id, 'base_price' => 15_990_000, 'discount_price' => 14_490_000, 'stock_quantity' => 12, 'manufacture_country' => 'Trung Quốc', 'factory_output' => '2025'],
            ['name' => 'Laptop ASUS Vivobook 15 OLED', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierB->id, 'base_price' => 18_500_000, 'discount_price' => null, 'stock_quantity' => 8, 'manufacture_country' => 'Đài Loan', 'factory_output' => '2025'],
            ['name' => 'Laptop Lenovo IdeaPad Slim 5', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierA->id, 'base_price' => 13_900_000, 'discount_price' => 12_900_000, 'stock_quantity' => 20, 'manufacture_country' => 'Trung Quốc', 'factory_output' => '2024'],
            ['name' => 'Laptop HP Pavilion 15', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierB->id, 'base_price' => 16_200_000, 'discount_price' => null, 'stock_quantity' => 6, 'manufacture_country' => 'Trung Quốc', 'factory_output' => '2025'],
            ['name' => 'Laptop MSI Modern 14', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierA->id, 'base_price' => 14_500_000, 'discount_price' => 13_200_000, 'stock_quantity' => 10, 'manufacture_country' => 'Trung Quốc', 'factory_output' => '2025'],
            ['name' => 'Laptop Acer Aspire 5', 'category_id' => $catLaptop->id, 'supplier_id' => $supplierB->id, 'base_price' => 11_800_000, 'discount_price' => 10_990_000, 'stock_quantity' => 15, 'manufacture_country' => 'Trung Quốc', 'factory_output' => '2024'],
            ['name' => 'RAM DDR5 16GB Kingston', 'category_id' => $catLinhKien->id, 'supplier_id' => $supplierA->id, 'base_price' => 1_290_000, 'discount_price' => null, 'stock_quantity' => 40, 'manufacture_country' => 'Đài Loan', 'factory_output' => null],
            ['name' => 'SSD NVMe 512GB Samsung', 'category_id' => $catLinhKien->id, 'supplier_id' => $supplierB->id, 'base_price' => 1_590_000, 'discount_price' => 1_390_000, 'stock_quantity' => 30, 'manufacture_country' => 'Hàn Quốc', 'factory_output' => null],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['name']);
            Product::firstOrCreate(
                ['slug' => $slug],
                array_merge($p, [
                    'slug' => $slug,
                    'description' => 'Sản phẩm mẫu — mô tả ngắn cho demo cửa hàng.',
                    'wholesale_price' => round($p['base_price'] * 0.88, 2),
                    'is_active' => true,
                ])
            );
        }
    }
}
