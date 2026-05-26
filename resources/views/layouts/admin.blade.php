<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin - BanHangLaptop' }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin-panel.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
@php($panelRole = optional(\Illuminate\Support\Facades\Auth::guard('admin')->user()?->role)->name)
<div class="admin-layout">
    <aside class="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}">BanHangLaptop</a>
        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>📊</span> Dashboard</a>
            @if($panelRole === 'admin')
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span>👥</span> Người dùng</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span>📂</span> Quản lý danh mục</a>
                <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}"><span>🏭</span> Nhà phân phối</a>
                <a href="{{ route('admin.payment-methods.index') }}" class="{{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}"><span>💳</span> Thanh toán</a>
            @endif
            @if(in_array($panelRole, ['admin', 'manager'], true))
                <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}"><span>🧑‍💼</span> Nhân viên</a>
            @endif
            @if(in_array($panelRole, ['admin', 'manager', 'staff'], true))
                <a href="{{ route('admin.storefront.edit') }}" class="{{ request()->routeIs('admin.storefront.*') ? 'active' : '' }}"><span>🖼️</span> Slider &amp; banner</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><span>💻</span> Sản phẩm</a>
                <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"><span>📰</span> Bài viết</a>
            @endif
            @if(in_array($panelRole, ['admin', 'manager', 'technician'], true))
                <a href="{{ route('admin.warranties.index') }}" class="{{ request()->routeIs('admin.warranties.*') ? 'active' : '' }}"><span>🛠️</span> Bảo hành</a>
            @endif
            @if(in_array($panelRole, ['admin', 'manager', 'staff', 'accountant'], true))
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><span>📦</span> Đơn hàng online</a>
                <a href="{{ route('admin.invoices.index') }}" class="{{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}"><span>🧾</span> Hóa đơn</a>
            @endif
            @if(in_array($panelRole, ['admin', 'accountant'], true))
                <a href="{{ route('admin.revenues.index') }}" class="{{ request()->routeIs('admin.revenues.*') ? 'active' : '' }}"><span>💰</span> Doanh thu</a>
            @endif
        </nav>
    </aside>
    <div class="main">
        <header class="topbar">
            <div class="topbar-title">@yield('page_title', 'Trang quản trị') @if($panelRole)<span style="font-size:13px;color:#64748b;font-weight:500;">({{ $panelRole }})</span>@endif</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">Đăng xuất</button>
            </form>
        </header>
        <main class="content">
            @if(session('success'))
                <div class="toast toast-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="toast toast-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@yield('scripts')
</body>
</html>
