@extends('layouts.front')

@section('title', 'Tài khoản của tôi — LaptopAZ.vn')

@section('content')
    <div class="account-page">
    <h1 class="page-heading account-page-heading">Tài khoản của tôi</h1>

    <div class="account-grid">
        <section class="account-card">
            <h2 class="account-title">Thông tin cá nhân</h2>
            <form method="post" action="{{ route('front.account.update') }}" class="account-form">
                @csrf
                @method('PUT')

                <div class="auth-grid-2">
                    <div>
                        <label class="auth-label" for="name">Họ tên <span class="req">*</span></label>
                        <input class="auth-input" id="name" type="text" name="name" required value="{{ old('name', $user->name) }}">
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="auth-label" for="email">Email <span class="req">*</span></label>
                        <input class="auth-input" id="email" type="email" name="email" required value="{{ old('email', $user->email) }}">
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="auth-label" for="phone">Số điện thoại</label>
                        <input class="auth-input" id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}">
                        @error('phone')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="auth-label" for="date_of_birth">Ngày sinh</label>
                        <input class="auth-input" id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile?->date_of_birth) }}">
                        @error('date_of_birth')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="auth-label" for="address">Địa chỉ</label>
                    <textarea class="auth-input account-textarea" id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="auth-label" for="gender">Giới tính</label>
                    <select class="auth-input" id="gender" name="gender">
                        <option value="">-- Chọn --</option>
                        <option value="male" {{ old('gender', $profile?->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                        <option value="female" {{ old('gender', $profile?->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                        <option value="other" {{ old('gender', $profile?->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                    </select>
                    @error('gender')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="auth-label" for="note">Ghi chú</label>
                    <textarea class="auth-input account-textarea" id="note" name="note" rows="3">{{ old('note', $profile?->note) }}</textarea>
                    @error('note')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">Lưu thông tin</button>
            </form>
        </section>

        <section class="account-card">
            <h2 class="account-title">Đổi mật khẩu</h2>
            <form method="post" action="{{ route('front.account.password') }}" class="account-form">
                @csrf
                @method('PUT')

                <div>
                    <label class="auth-label" for="current_password">Mật khẩu hiện tại <span class="req">*</span></label>
                    <input class="auth-input" id="current_password" type="password" name="current_password" required>
                    @error('current_password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="auth-grid-2">
                    <div>
                        <label class="auth-label" for="password">Mật khẩu mới <span class="req">*</span></label>
                        <input class="auth-input" id="password" type="password" name="password" required>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="auth-label" for="password_confirmation">Xác nhận mật khẩu <span class="req">*</span></label>
                        <input class="auth-input" id="password_confirmation" type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit" class="auth-submit">Đổi mật khẩu</button>
            </form>
        </section>
    </div>

    <section class="account-card">
        <h2 class="account-title">Đơn hàng của tôi</h2>

        @if($orders->isEmpty())
            <p class="muted">Bạn chưa có đơn hàng nào.</p>
        @else
            <div class="account-orders-table-wrap">
                <table class="account-orders-table">
                    <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th>Tổng tiền</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->invoice_code }}</td>
                            <td>{{ optional($order->ordered_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="order-status order-status-{{ $order->approval_status }}">{{ ucfirst($order->approval_status) }}</span>
                            </td>
                            <td>{{ $order->payment_method_label }}</td>
                            <td>{{ number_format((float) $order->total_amount) }} đ</td>
                            <td>
                                <a class="account-link-action" href="{{ route('front.account.orders.show', $order) }}">Xem chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">
                {{ $orders->links() }}
            </div>
        @endif
    </section>
    </div>
@endsection
