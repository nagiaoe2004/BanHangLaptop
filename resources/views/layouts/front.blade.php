<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LaptopHN — Laptop chính hãng, giá tốt')</title>
    <link rel="stylesheet" href="{{ asset('css/front-store.css') }}">
</head>
<body>
@php
    $navLaptop = \App\Models\Category::where('slug', 'laptop')->first();
@endphp
<header class="top-header">
    <div class="container row top-header-row">
        <a class="logo" href="{{ route('front.home') }}">LaptopHN</a>
        <form class="search" method="get" action="{{ route('front.search') }}" role="search">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm laptop, linh kiện…" autocomplete="off">
            <button type="submit">Tìm</button>
        </form>

        <div class="header-quick-info">
            <div class="hotline">
                <span class="quick-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 5.5C4 4.67 4.67 4 5.5 4h2.24c.72 0 1.34.5 1.48 1.2l.6 2.98c.11.54-.09 1.09-.52 1.43l-1.64 1.31a14.14 14.14 0 0 0 5.42 5.42l1.3-1.64c.35-.43.9-.63 1.44-.52l2.98.6c.7.14 1.2.76 1.2 1.48v2.24c0 .83-.67 1.5-1.5 1.5h-1A15.5 15.5 0 0 1 4 6.5v-1Z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <div>
                    <span class="quick-label">HOTLINE</span>
                    <strong>0825 233 233</strong>
                </div>
            </div>
        </div>

        <div class="header-actions">
            <a class="cart-link" href="{{ route('front.cart.index') }}" title="Giỏ hàng">
                <span class="cart-icon-wrap">
                    <span class="quick-icon cart-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M3 5h2l1.2 8.2a2 2 0 0 0 2 1.8h7.9a2 2 0 0 0 1.97-1.64L19 8H7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="9.2" cy="19" r="1.4" fill="currentColor"/>
                            <circle cx="16.2" cy="19" r="1.4" fill="currentColor"/>
                        </svg>
                    </span>
                    @if(($cartCount ?? 0) > 0)
                        <span class="cart-badge">{{ ($cartCount ?? 0) > 99 ? '99+' : $cartCount }}</span>
                    @endif
                </span>
                <span class="cart-text">Giỏ hàng<br><span class="cart-note">{{ ($cartCount ?? 0) > 0 ? ($cartCount ?? 0).' sản phẩm' : 'Chưa có hàng' }}</span></span>
            </a>
            @auth('web')
                <div class="user-menu">
                    <span class="user-head">
                        <span class="quick-icon user-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="8.3" r="3.2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M5.5 19.5a6.5 6.5 0 0 1 13 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="user-name">{{ Auth::guard('web')->user()->name }}</span>
                    </span>
                    <a class="link-small" href="{{ route('front.account.index') }}">Tài khoản của tôi</a>
                    @php($rn = optional(Auth::guard('web')->user()->role)->name)
                    @if($rn && in_array($rn, ['admin', 'manager', 'staff', 'accountant', 'technician'], true))
                        <a class="link-small" href="{{ route('admin.dashboard') }}">Quản trị</a>
                    @endif
                    <form method="POST" action="{{ route('front.logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="link-btn">Đăng xuất</button>
                    </form>
                </div>
            @else
                <div class="auth-actions">
                    <a class="auth-action-btn auth-action-btn-login" href="{{ route('front.login') }}">Đăng nhập</a>
                    <a class="auth-action-btn auth-action-btn-register" href="{{ route('front.register') }}">Đăng ký</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<nav class="main-nav">
    <div class="container row">
        <a href="{{ route('front.home') }}">TRANG CHỦ</a>
        <a href="{{ $navLaptop ? route('front.category.show', $navLaptop) : route('front.home') }}">LAPTOP</a>
        <a href="{{ route('front.home') }}#flash-sale">KHUYẾN MÃI</a>
        <a href="{{ route('front.news.index') }}">TIN TỨC</a>
        <a href="{{ route('front.about') }}">GIỚI THIỆU</a>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="front-flash front-flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="front-flash front-flash-error">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong>LaptopHN</strong>
            <p class="footer-text">Chuyên laptop và linh kiện — tư vấn, bảo hành chính hãng.</p>
        </div>
        <div>
            <strong>Danh mục</strong>
            <ul class="footer-links">
                <li><a href="{{ route('front.home') }}">Trang chủ</a></li>
                <li><a href="{{ route('front.news.index') }}">Tin công nghệ</a></li>
                <li><a href="{{ route('front.about') }}">Giới thiệu</a></li>
            </ul>
        </div>
        <div>
            <strong>Liên hệ</strong>
            <p class="footer-text">Hotline: 0825 233 233<br>CS1: Số 18 Ngõ 121 Thái Hà, Đống Đa, Hà Nội<br>CS2: Số 56 Trần Phú, Hà Đông, Hà Nội</p>
        </div>
    </div>
    <div class="container footer-bottom">
        © {{ date('Y') }} BanHangLaptop — Giao diện khách hàng.
    </div>
</footer>
<script src="{{ asset('js/front-store.js') }}"></script>
@yield('scripts')
</body>
</html>
