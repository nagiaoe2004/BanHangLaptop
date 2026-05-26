<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WebOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');

        $query = Invoice::with(['items.product', 'paymentMethod'])
            ->where('invoice_code', 'like', 'WEB-%');

        if ($status !== 'all' && in_array($status, [
            Invoice::APPROVAL_PENDING,
            Invoice::APPROVAL_APPROVED,
            Invoice::APPROVAL_REJECTED,
        ], true)) {
            $query->where('approval_status', $status);
        }

        $orders = $query->latest('ordered_at')->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filterStatus' => $status,
        ]);
    }

    public function approve(Invoice $invoice): RedirectResponse
    {
        if (! $invoice->isWebOrder()) {
            abort(404);
        }
        if ($invoice->approval_status !== Invoice::APPROVAL_PENDING) {
            return back()->with('error', 'Đơn này không ở trạng thái chờ duyệt.');
        }

        $invoice->update(['approval_status' => Invoice::APPROVAL_APPROVED]);

        return back()->with('success', 'Đã phê duyệt đơn hàng.');
    }

    public function reject(Invoice $invoice): RedirectResponse
    {
        if (! $invoice->isWebOrder()) {
            abort(404);
        }
        if ($invoice->approval_status !== Invoice::APPROVAL_PENDING) {
            return back()->with('error', 'Đơn này không ở trạng thái chờ duyệt.');
        }

        DB::transaction(function () use ($invoice) {
            $invoice->load('items.product');
            foreach ($invoice->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increment('stock_quantity', $item->quantity);
                }
            }
            $invoice->update(['approval_status' => Invoice::APPROVAL_REJECTED]);
        });

        return back()->with('success', 'Đã từ chối đơn hàng và hoàn số lượng về kho.');
    }
}
