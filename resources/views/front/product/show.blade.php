@extends('layouts.front')

@section('title', $product->name.' — LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('front.category.show', $product->category) }}">{{ $product->category->name }}</a>
            <span>/</span>
        @endif
        <span>{{ $product->name }}</span>
    </nav>

    <div class="product-detail">
        <div class="product-detail-gallery">
            @php
                $imgs = $product->images;
                $main = $imgs->firstWhere('is_primary', true) ?? $imgs->first();
            @endphp
            @if($main)
                <div class="product-detail-main">
                    <img src="{{ asset('storage/' . $main->image_path) }}" alt="{{ $product->name }}">
                </div>
                @if($imgs->count() > 1)
                    <div class="product-detail-thumbs">
                        @foreach($imgs as $img)
                            <button type="button" class="thumb-btn" data-src="{{ asset('storage/' . $img->image_path) }}">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="product-detail-placeholder">Chưa có ảnh sản phẩm</div>
            @endif
        </div>
        <div class="product-detail-info">
            <h1 class="product-detail-title">{{ $product->name }}</h1>
            <div class="product-detail-price">
                {{ number_format($product->discount_price ?? $product->base_price) }} đ
                @if($product->discount_price)
                    <span class="old-price">{{ number_format($product->base_price) }} đ</span>
                @endif
            </div>
            <ul class="product-detail-meta">
                <li><strong>Tồn kho:</strong> {{ $product->stock_quantity }}</li>
                @if($product->manufacture_country)
                    <li><strong>Xuất xứ:</strong> {{ $product->manufacture_country }}</li>
                @endif
                @if($product->factory_output)
                    <li><strong>Đời / xuất xưởng:</strong> {{ $product->factory_output }}</li>
                @endif
                @if($product->supplier)
                    <li><strong>Nhà phân phối:</strong> {{ $product->supplier->name }}</li>
                @endif
            </ul>
            @if($product->stock_quantity > 0)
                <div class="product-detail-actions">
                    <div class="product-qty-row">
                        <label class="qty-label" for="pd-qty">Số lượng</label>
                        <input type="number" id="pd-qty" class="qty-input" value="1" min="1" max="{{ $product->stock_quantity }}">
                    </div>
                    <form method="post" action="{{ route('front.cart.add') }}" class="product-action-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" id="add-qty-hidden" value="1">
                        <button type="submit" class="btn-cart">Thêm vào giỏ</button>
                    </form>
                    <form method="post" action="{{ route('front.cart.buy_now') }}" class="product-action-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" id="buy-qty-hidden" value="1">
                        <button type="submit" class="btn-buy-now">Mua ngay</button>
                    </form>
                </div>
                <script>
                    (function () {
                        var q = document.getElementById('pd-qty');
                        var a = document.getElementById('add-qty-hidden');
                        var b = document.getElementById('buy-qty-hidden');
                        var max = {{ (int) $product->stock_quantity }};
                        function sync() {
                            var v = parseInt(q.value, 10);
                            if (isNaN(v) || v < 1) v = 1;
                            if (v > max) v = max;
                            q.value = v;
                            a.value = v;
                            b.value = v;
                        }
                        q.addEventListener('change', sync);
                        q.addEventListener('input', sync);
                    })();
                </script>
            @else
                <p class="product-out-of-stock">Sản phẩm tạm hết hàng.</p>
            @endif

            @if($product->description)
                <div class="product-detail-desc">
                    <h2>Mô tả</h2>
                    <p>{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <h2 class="section-title section-title-sub">Sản phẩm cùng danh mục</h2>
        <div class="product-grid">
            @foreach($relatedProducts as $rp)
                @php
                    $rpimg = $rp->images->firstWhere('is_primary', true) ?? $rp->images->first();
                @endphp
                <a href="{{ route('front.product.show', $rp) }}" class="product-card-link">
                    <article class="product-card">
                        @if($rpimg)
                            <div class="thumb thumb-photo"><img src="{{ asset('storage/' . $rpimg->image_path) }}" alt=""></div>
                        @else
                            <div class="thumb">Ảnh sản phẩm</div>
                        @endif
                        <div class="product-name">{{ $rp->name }}</div>
                        <div class="price">{{ number_format($rp->discount_price ?? $rp->base_price) }} đ</div>
                    </article>
                </a>
            @endforeach
        </div>
    @endif
@endsection

@section('scripts')
    @if($product->images->count() > 1)
        <script>
            document.querySelectorAll('.thumb-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var main = document.querySelector('.product-detail-main img');
                    if (main) main.src = btn.getAttribute('data-src');
                });
            });
        </script>
    @endif
@endsection
