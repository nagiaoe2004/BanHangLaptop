@extends('layouts.front')

@section('title', 'Giỏ hàng — LaptopAZ.vn')

@section('content')
    <h1 class="page-heading">Giỏ hàng</h1>

    @if($lines->isEmpty())
        <div class="cart-empty">
            <p class="muted">Giỏ hàng của bạn đang trống.</p>
            <p><a href="{{ route('front.home') }}" class="link-small">← Tiếp tục mua sắm</a></p>
        </div>
    @else
        <form method="post" action="{{ route('front.cart.update') }}" class="cart-form">
            @csrf
            <div class="cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lines as $line)
                            @php
                                $p = $line['product'];
                                $img = $p->images->firstWhere('is_primary', true) ?? $p->images->first();
                            @endphp
                            <tr>
                                <td class="cart-cell-product">
                                    <a href="{{ route('front.product.show', $p) }}" class="cart-product-link">
                                        @if($img)
                                            <span class="cart-thumb"><img src="{{ asset('storage/' . $img->image_path) }}" alt=""></span>
                                        @else
                                            <span class="cart-thumb cart-thumb-placeholder">—</span>
                                        @endif
                                        <span class="cart-product-name">{{ $p->name }}</span>
                                    </a>
                                </td>
                                <td>{{ number_format($line['unit_price']) }} đ</td>
                                <td>
                                    <input type="number"
                                           name="quantities[{{ $p->id }}]"
                                           value="{{ $line['quantity'] }}"
                                           min="0"
                                           max="999"
                                           class="cart-qty-input">
                                </td>
                                <td class="cart-line-total">{{ number_format($line['line_total']) }} đ</td>
                                <td>
                                    <button type="submit"
                                            formaction="{{ route('front.cart.remove', $p) }}"
                                            formmethod="post"
                                            class="link-btn cart-remove-btn">Xóa</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="cart-actions-row">
                <button type="submit" class="btn-secondary">Cập nhật giỏ</button>
                <a href="{{ route('front.home') }}" class="link-small">Tiếp tục mua sắm</a>
            </div>
        </form>

        <div class="cart-summary">
            <p class="cart-total-line"><strong>Tạm tính:</strong> <span>{{ number_format($total) }} đ</span></p>
            <a href="{{ route('front.checkout.show') }}" class="btn-checkout">Thanh toán</a>
        </div>
    @endif
@endsection
