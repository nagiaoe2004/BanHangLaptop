<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\RevenueStat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoRevenueSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->orderBy('id')->limit(8)->get();
        if ($products->isEmpty()) {
            return;
        }

        foreach (range(0, 21) as $dayOffset) {
            $date = Carbon::now()->subDays($dayOffset)->toDateString();
            foreach ($products as $i => $product) {
                if (($i + $dayOffset) % 2 !== 0) {
                    continue;
                }
                $qty = (($i + $dayOffset) % 5) + 1;
                $unitSell = (float) ($product->discount_price ?? $product->base_price);
                $unitCost = (float) ($product->wholesale_price ?? $unitSell * 0.82);
                $revenue = $unitSell * $qty * (0.85 + ($dayOffset % 4) * 0.04);
                $profit = $revenue - $unitCost * $qty;

                RevenueStat::query()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'stat_date' => $date,
                    ],
                    [
                        'sold_quantity' => $qty,
                        'revenue_amount' => round(max(0, $revenue), 2),
                        'profit_amount' => round(max(0, $profit), 2),
                    ]
                );
            }
        }

        $staffUserId = User::where('email', 'staff@mail.com')->value('id');

        $demoInvoices = [
            ['code' => 'INV-DEMO-2401-A', 'months' => 3, 'name' => 'Nguyễn Văn An', 'total' => 18_990_000],
            ['code' => 'INV-DEMO-2401-B', 'months' => 3, 'name' => 'Trần Thị Bình', 'total' => 12_500_000],
            ['code' => 'INV-DEMO-2402-A', 'months' => 2, 'name' => 'Lê Minh Cường', 'total' => 25_800_000],
            ['code' => 'INV-DEMO-2402-B', 'months' => 2, 'name' => 'Phạm Thu Dung', 'total' => 9_400_000],
            ['code' => 'INV-DEMO-2403-A', 'months' => 1, 'name' => 'Hoàng Quốc Em', 'total' => 34_200_000],
            ['code' => 'INV-DEMO-2403-B', 'months' => 1, 'name' => 'Đỗ Phương Giang', 'total' => 15_600_000],
            ['code' => 'INV-DEMO-2403-C', 'months' => 1, 'name' => 'Vũ Văn Hải', 'total' => 21_000_000],
            ['code' => 'INV-DEMO-2404-A', 'months' => 0, 'name' => 'Bùi Thị Lan', 'total' => 8_750_000],
        ];

        foreach ($demoInvoices as $row) {
            $orderedAt = Carbon::now()
                ->subMonths($row['months'])
                ->startOfMonth()
                ->addDays(min(27, 5 + $row['months'] * 3))
                ->setTime(14, 30, 0);

            $invoice = Invoice::query()->firstOrCreate(
                ['invoice_code' => $row['code']],
                [
                    'user_id' => $staffUserId,
                    'customer_name' => $row['name'],
                    'customer_phone' => '09'.str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                    'customer_email' => Str::slug($row['name'], '.').'@demo.kh',
                    'customer_address' => 'Hà Nội',
                    'total_amount' => $row['total'],
                    'ordered_at' => $orderedAt,
                ]
            );

            if ($invoice->wasRecentlyCreated) {
                $p = $products->random();
                $unit = (float) ($p->discount_price ?? $p->base_price);
                $qty = max(1, (int) round($row['total'] / max(1, $unit)));
                $line = min((float) $row['total'], round($unit * $qty, 2));
                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $line,
                ]);
            }
        }
    }
}
