<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Quản lý bán laptop' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6fb; color: #222; }
        header, footer { background: #111827; color: white; padding: 14px 20px; }
        nav a { color: #93c5fd; margin-right: 14px; text-decoration: none; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .card { background: white; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
    </style>
</head>
<body>
<header>
    <strong>BanHangLaptop</strong>
    <nav>
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <a href="{{ route('front.about') }}">Giới thiệu</a>
        <a href="{{ route('front.login') }}">Đăng nhập</a>
    </nav>
</header>
<main class="container">
    @yield('content')
</main>
<footer>
    <small>Thư mục ảnh upload: storage/app/public/uploads</small>
</footer>
</body>
</html>
<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
