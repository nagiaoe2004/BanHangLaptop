<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('products')->orderBy('name')->paginate(30);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.form', [
            'supplier' => new Supplier(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Supplier::create($data);

        return redirect()->route('admin.suppliers.index')->with('success', 'Đã tạo nhà phân phối.');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.form', [
            'supplier' => $supplier,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->validated($request));

        return redirect()->route('admin.suppliers.index')->with('success', 'Đã cập nhật nhà phân phối.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->products()->exists()) {
            return redirect()->route('admin.suppliers.index')->with('error', 'Không xóa được: còn sản phẩm gắn với nhà phân phối này.');
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')->with('success', 'Đã xóa nhà phân phối.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
