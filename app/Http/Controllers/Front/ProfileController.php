<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::guard('web')->user()->load('profile');
        $orders = Invoice::query()
            ->with('paymentMethod')
            ->where('user_id', $user->id)
            ->latest('ordered_at')
            ->latest('id')
            ->paginate(8);

        return view('front.account.index', [
            'user' => $user,
            'profile' => $user->profile,
            'orders' => $orders,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female,other'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'note' => $data['note'] ?? null,
            ]
        );

        return redirect()->route('front.account.index')->with('success', 'Cập nhật thông tin thành công.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::guard('web')->user();
        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->update([
            'password' => $data['password'],
        ]);

        return redirect()->route('front.account.index')->with('success', 'Đổi mật khẩu thành công.');
    }

    public function showOrder(Invoice $invoice): View
    {
        $userId = Auth::guard('web')->id();
        abort_unless($invoice->user_id === $userId, 403);

        $invoice->load(['items.product', 'paymentMethod']);

        return view('front.account.order-show', [
            'invoice' => $invoice,
        ]);
    }
}
