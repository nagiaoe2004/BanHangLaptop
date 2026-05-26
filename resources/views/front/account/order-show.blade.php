@extends('layouts.front')

@section('title', 'Chi tiết đơn hàng — LaptopAZ.vn')

@section('content')
    <div class="account-page">
    <div class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('front.account.index') }}">Tài khoản của tôi</a>
        <span>/</span>
        <span>{{ $invoice->invoice_code }}</span>
    </div>

    <h1 class="page-heading">Chi tiết đơn {{ $invoice->invoice_code }}</h1>

    <div class="account-grid">
        <section class="account-card">
            <h2 class="account-title">Thông tin đơn hàng</h2>
            <p class="account-order-meta"><strong>Ngày đặt:</strong> {{ optional($invoice->ordered_at)->format('d/m/Y H:i') }}</p>
            <p class="account-order-meta"><strong>Trạng thái:</strong> <span class="order-status order-status-{{ $invoice->approval_status }}">{{ ucfirst($invoice->approval_status) }}</span></p>
            <p class="account-order-meta"><strong>Phương thức thanh toán:</strong> {{ $invoice->payment_method_label }}</p>
            <p class="account-order-meta"><strong>Tổng tiền:</strong> {{ number_format((float) $invoice->total_amount) }} đ</p>
        </section>

        <section class="account-card">
            <h2 class="account-title">Thông tin nhận hàng</h2>
            <p class="account-order-meta"><strong>Người nhận:</strong> {{ $invoice->customer_name }}</p>
            <p class="account-order-meta"><strong>Số điện thoại:</strong> {{ $invoice->customer_phone }}</p>
            <p class="account-order-meta"><strong>Email:</strong> {{ $invoice->customer_email ?: 'Không có' }}</p>
            <p class="account-order-meta"><strong>Địa chỉ:</strong> {{ $invoice->customer_address }}</p>
        </section>
    </div>

    <section class="account-card">
        <h2 class="account-title">Sản phẩm trong đơn</h2>
        <div class="account-orders-table-wrap">
            <table class="account-orders-table">
                <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
                </thead>
                <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->product?->name ?? 'Sản phẩm đã xóa' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format((float) $item->unit_price) }} đ</td>
                        <td>{{ number_format((float) $item->line_total) }} đ</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    </div>
@endsection
