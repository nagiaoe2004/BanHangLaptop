<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function show(): View|RedirectResponse
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect()
                ->route('front.cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $total = $this->cart->totalAmount();
        $user = Auth::guard('web')->user();
        $paymentMethods = PaymentMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($paymentMethods->isEmpty()) {
            return redirect()
                ->route('front.cart.index')
                ->with('error', 'Hiện chưa có phương thức thanh toán khả dụng. Vui lòng quay lại sau.');
        }

        return view('front.checkout.show', [
            'lines' => $lines,
            'total' => $total,
            'paymentMethods' => $paymentMethods,
            'prefill' => [
                'name' => $user?->name ?? old('customer_name'),
                'phone' => $user?->phone ?? old('customer_phone'),
                'email' => $user?->email ?? old('customer_email'),
                'address' => $user?->address ?? old('customer_address'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect()
                ->route('front.cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $allowedMethods = PaymentMethod::query()
            ->where('is_active', true)
            ->pluck('code')
            ->all();
        if ($allowedMethods === []) {
            return redirect()
                ->route('front.cart.index')
                ->with('error', 'Hiện chưa có phương thức thanh toán khả dụng.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', $allowedMethods)],
        ]);

        foreach ($lines as $line) {
            /** @var Product $product */
            $product = $line['product'];
            if ($line['quantity'] > $product->stock_quantity) {
                return back()
                    ->withInput()
                    ->withErrors(['stock' => 'Sản phẩm "'.$product->name.'" không đủ tồn kho.']);
            }
        }

        DB::transaction(function () use ($data, $lines) {
            $code = $this->uniqueInvoiceCode();
            $total = 0.0;

            $invoice = Invoice::create([
                'invoice_code' => $code,
                'user_id' => Auth::guard('web')->id(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'customer_address' => $data['customer_address'],
                'payment_method' => $data['payment_method'],
                'approval_status' => Invoice::APPROVAL_PENDING,
                'total_amount' => 0,
                'ordered_at' => now(),
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $qty = $line['quantity'];
                $unit = $line['unit_price'];
                $lineTotal = (float) $line['line_total'];
                $total += $lineTotal;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $lineTotal,
                ]);

                $product->decrement('stock_quantity', $qty);
            }

            $invoice->update(['total_amount' => $total]);
        });

        $this->cart->clear();

        return redirect()
            ->route('front.home')
            ->with('success', 'Đặt hàng thành công! Mã đơn đã được ghi nhận. Chúng tôi sẽ liên hệ với bạn trong vòng 1 giờ.');
    }

    private function uniqueInvoiceCode(): string
    {
        do {
            $code = 'WEB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Invoice::where('invoice_code', $code)->exists());

        return $code;
    }
}
