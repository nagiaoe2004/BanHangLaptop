<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        $lines = $this->cart->lines();
        $total = $this->cart->totalAmount();

        return view('front.cart.index', compact('lines', 'total'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);
        $this->cart->add((int) $data['product_id'], $qty);

        return redirect()
            ->route('front.cart.index')
            ->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:0', 'max:999'],
        ]);

        foreach ($data['quantities'] as $productId => $qty) {
            $this->cart->setQuantity((int) $productId, (int) $qty);
        }

        return redirect()
            ->route('front.cart.index')
            ->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return redirect()
            ->route('front.cart.index')
            ->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    public function buyNow(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);
        $this->cart->replaceWith((int) $data['product_id'], $qty);

        return redirect()->route('front.checkout.show');
    }
}
