<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\InvoiceItem;
use App\Models\Warranty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $warranties = Warranty::with(['invoiceItem.product', 'invoiceItem.invoice', 'assignedEmployee'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('issue_description', 'like', "%{$search}%");
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.warranties.index', compact('warranties', 'search', 'status'));
    }

    public function create()
    {
        $invoiceItems = InvoiceItem::with(['product', 'invoice'])
            ->whereDoesntHave('warranty')
            ->orderByDesc('id')
            ->get();

        $technicians = Employee::where('position', 'ky-thuat-vien')->orderBy('full_name')->get();

        return view('admin.warranties.form', [
            'warranty' => new Warranty(),
            'invoiceItems' => $invoiceItems,
            'technicians' => $technicians,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Warranty::create($data);

        return redirect()->route('admin.warranties.index')->with('success', 'Đã tạo phiếu bảo hành.');
    }

    public function edit(Warranty $warranty)
    {
        $invoiceItems = InvoiceItem::with(['product', 'invoice'])
            ->where(function ($query) use ($warranty) {
                $query->whereDoesntHave('warranty')
                    ->orWhere('id', $warranty->invoice_item_id);
            })
            ->orderByDesc('id')
            ->get();

        $technicians = Employee::where('position', 'ky-thuat-vien')->orderBy('full_name')->get();

        return view('admin.warranties.form', [
            'warranty' => $warranty,
            'invoiceItems' => $invoiceItems,
            'technicians' => $technicians,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Warranty $warranty): RedirectResponse
    {
        $data = $this->validated($request, $warranty->id);
        $warranty->update($data);

        return redirect()->route('admin.warranties.index')->with('success', 'Đã cập nhật bảo hành.');
    }

    public function destroy(Warranty $warranty): RedirectResponse
    {
        $warranty->delete();

        return redirect()->route('admin.warranties.index')->with('success', 'Đã xóa phiếu bảo hành.');
    }

    private function validated(Request $request, ?int $ignoreWarrantyId = null): array
    {
        $invoiceItemRule = ['required', 'exists:invoice_items,id'];
        $data = $request->validate([
            'invoice_item_id' => $invoiceItemRule,
            'assigned_employee_id' => ['nullable', 'exists:employees,id'],
            'issue_description' => ['required', 'string'],
            'status' => ['required', 'in:pending,processing,done'],
            'warranty_date' => ['nullable', 'date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:warranty_date'],
        ]);

        $itemId = (int) $data['invoice_item_id'];
        $exists = Warranty::where('invoice_item_id', $itemId)
            ->when($ignoreWarrantyId, fn ($q) => $q->where('id', '!=', $ignoreWarrantyId))
            ->exists();
        if ($exists) {
            throw ValidationException::withMessages([
                'invoice_item_id' => 'Dòng hàng này đã có phiếu bảo hành.',
            ]);
        }

        return $data;
    }
}
