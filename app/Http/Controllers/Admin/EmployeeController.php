<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $position = trim((string) $request->query('position'));

        $employees = Employee::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($position !== '', fn ($query) => $query->where('position', $position))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'search', 'position'));
    }

    public function create()
    {
        return view('admin.employees.form', [
            'employee' => new Employee(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEmployee($request);
        Employee::create($data);

        return redirect()->route('admin.employees.index')->with('success', 'Đã tạo nhân viên.');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.form', [
            'employee' => $employee,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $this->validateEmployee($request);
        $employee->update($data);

        return redirect()->route('admin.employees.index')->with('success', 'Đã cập nhật nhân viên.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'Đã xóa nhân viên.');
    }

    private function validateEmployee(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['required', 'in:quan-ly-cua-hang,ky-thuat-vien,ban-hang,ke-toan,giam-doc,pho-giam-doc'],
        ]);
    }
}
