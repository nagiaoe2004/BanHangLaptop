<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    public const SESSION_KEY = 'cart';

    /**
     * @return array<int, int> product_id => quantity
     */
    public function raw(): array
    {
        $cart = session(self::SESSION_KEY, []);

        return is_array($cart) ? array_map('intval', $cart) : [];
    }

    public function countQuantity(): int
    {
        return (int) array_sum($this->raw());
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $product = Product::query()->where('is_active', true)->findOrFail($productId);
        $quantity = max(1, $quantity);
        $current = $this->raw()[$productId] ?? 0;
        $newQty = min($product->stock_quantity, $current + $quantity);
        $cart = $this->raw();
        $cart[$productId] = $newQty;
        session([self::SESSION_KEY => $cart]);
    }

    public function setQuantity(int $productId, int $quantity): void
    {
        $product = Product::query()->where('is_active', true)->findOrFail($productId);
        $cart = $this->raw();
        if ($quantity < 1) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($product->stock_quantity, $quantity);
        }
        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, unit_price: float, line_total: float}>
     */
    public function lines(): Collection
    {
        $raw = $this->raw();
        if ($raw === []) {
            return collect();
        }

        $ids = array_keys($raw);
        $products = Product::query()
            ->with(['images' => fn ($q) => $q->orderByDesc('is_primary')])
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($raw)->map(function (int $qty, int $productId) use ($products) {
            $product = $products->get($productId);
            if (! $product || $qty < 1) {
                return null;
            }
            $qty = min($qty, $product->stock_quantity);
            $unit = (float) ($product->discount_price ?? $product->base_price);

            return [
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $unit,
                'line_total' => round($unit * $qty, 2),
            ];
        })->filter()->values();
    }

    public function totalAmount(): float
    {
        return round((float) $this->lines()->sum('line_total'), 2);
    }

    /**
     * Giỏ chỉ còn một sản phẩm (dùng cho Mua ngay).
     */
    public function replaceWith(int $productId, int $quantity): void
    {
        $this->clear();
        $this->add($productId, $quantity);
    }
}
