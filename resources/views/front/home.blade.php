@extends('layouts.front')

@section('title', 'Trang chủ — LaptopAZ.vn')

@section('content')
    <div class="category-strip">
        @foreach($categories as $category)
            <div class="category-item">
                <a href="{{ route('front.category.show', $category) }}">{{ strtoupper($category->name) }}</a>
                @if($category->children->isNotEmpty())
                    <div class="category-submenu">
                        @foreach($category->children as $child)
                            <a href="{{ route('front.category.show', $child) }}">{{ $child->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if($storefront->homepage_banner_path)
        <section class="home-banner">
            <img src="{{ asset('storage/' . $storefront->homepage_banner_path) }}" alt="Banner khuyến mãi">
        </section>
    @endif

    <section class="hero">
        <div class="hero-main">
            @foreach($heroSlides as $index => $slide)
                <div class="slide{{ $slide->image_path ? ' has-image' : '' }}{{ $index === 0 ? ' active' : '' }}"@if($slide->image_path) style="background-image: url('{{ asset('storage/' . $slide->image_path) }}');"@endif>
                    <div class="slide-text">
                        <h2>{{ $slide->title }}</h2>
                        @if(!empty($slide->subtitle))
                            <p>{{ $slide->subtitle }}</p>
                        @endif
                        @if(!empty($slide->link_url))
                            <p><a class="slide-cta" href="{{ $slide->link_url }}">Xem thêm</a></p>
                        @endif
                    </div>
                </div>
            @endforeach
            <div class="slider-dots">
                @foreach($heroSlides as $index => $slide)
                    <button class="dot{{ $index === 0 ? ' active' : '' }}" type="button" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
        <div class="hero-side">
            @if($storefront->hero_side_image_path)
                <div class="hero-side-visual">
                    <img src="{{ asset('storage/' . $storefront->hero_side_image_path) }}" alt="">
                </div>
            @endif
            <div class="side-card">
                <h2 style="font-size:24px; margin:0;">Hướng dẫn mua hàng online</h2>
                <p>Hỗ trợ tư vấn cấu hình, giao hàng toàn quốc và trả góp nhanh.</p>
            </div>
            <div class="branch-grid">
                <div class="branch-card">Cơ sở 1<br><strong>Số 18 Ngõ 121 Thái Hà - Đống Đa - Hà Nội</strong></div>
                <div class="branch-card">Cơ sở 2<br><strong>Số 56 Trần Phú - Hà Đông - Hà Nội</strong></div>
            </div>
            <div class="testimonial-card">
                <strong>Cảm nhận khách hàng</strong>
                <p>"Nhân viên tư vấn nhiệt tình, giao hàng nhanh, bảo hành rõ ràng."</p>
            </div>
        </div>
    </section>

    <section class="flash-sale" id="flash-sale">
        <div class="flash-head">
            <span>GIỜ VÀNG GIÁ SỐC</span>
            <div class="countdown">
                <span>Còn lại</span>
                <span class="countdown-box" data-timer="h">22</span>
                <span>:</span>
                <span class="countdown-box" data-timer="m">03</span>
                <span>:</span>
                <span class="countdown-box" data-timer="s">05</span>
            </div>
        </div>
        <div class="product-grid">
            @forelse($flashSaleProducts as $product)
                @php
                    $pimg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                @endphp
                <a href="{{ route('front.product.show', $product) }}" class="product-card-link">
                    <article class="product-card">
                        @if($pimg)
                            <div class="thumb thumb-photo"><img src="{{ asset('storage/' . $pimg->image_path) }}" alt=""></div>
                        @else
                            <div class="thumb">Ảnh sản phẩm</div>
                        @endif
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="price">
                            {{ number_format($product->discount_price ?? $product->base_price) }} đ
                            @if($product->discount_price)
                                <span class="old-price">{{ number_format($product->base_price) }} đ</span>
                            @endif
                        </div>
                    </article>
                </a>
            @empty
                <article class="product-card">Chưa có sản phẩm khuyến mãi.</article>
            @endforelse
        </div>
    </section>

    <h3 class="section-title" id="loc-san-pham">
        <span>{{ $featuredSectionTitle }}</span>
        <span class="price-tabs">
            @foreach($priceTabs as $key => $tab)
                <a
                    href="{{ route('front.home', ['price' => $key]) }}"
                    class="{{ $selectedPrice === $key ? 'active' : '' }}"
                >{{ $tab['label'] }}</a>
            @endforeach
            <a href="{{ route('front.home') }}" class="{{ empty($selectedPrice) ? 'active' : '' }}">TẤT CẢ</a>
        </span>
    </h3>
    <div class="product-grid" style="padding:0">
        @forelse($officeProducts as $product)
            @php
                $pimg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
            @endphp
            <article class="product-card">
                @if($pimg)
                    <div class="thumb thumb-photo"><img src="{{ asset('storage/' . $pimg->image_path) }}" alt=""></div>
                @else
                    <div class="thumb">Ảnh sản phẩm</div>
                @endif
                <div class="product-name">{{ $product->name }}</div>
                <div class="price">{{ number_format($product->discount_price ?? $product->base_price) }} đ</div>
            </article>
        @empty
            <article class="product-card">Chưa có sản phẩm.</article>
        @endforelse
    </div>

    <h3 class="section-title">TIN TỨC CÔNG NGHỆ</h3>
    <div class="product-grid" style="padding:0; grid-template-columns: repeat(4, minmax(0,1fr));">
        @forelse($posts as $post)
            <a href="{{ route('front.news.show', $post) }}" class="product-card-link">
                <article class="product-card">
                    @if($post->thumbnail)
                        <div class="thumb thumb-photo" style="height:120px"><img src="{{ asset('storage/' . $post->thumbnail) }}" alt=""></div>
                    @else
                        <div class="thumb" style="height:120px">Ảnh bài viết</div>
                    @endif
                    <div class="product-name">{{ $post->title }}</div>
                </article>
            </a>
        @empty
            <article class="product-card" style="grid-column: 1 / -1;">Chưa có tin tức.</article>
        @endforelse
    </div>
    <p class="home-more-news"><a href="{{ route('front.news.index') }}">Xem tất cả tin tức →</a></p>
@endsection
