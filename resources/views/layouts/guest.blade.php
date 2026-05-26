<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Đăng nhập' }}</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #e2e8f0; min-height: 100vh; display: grid; place-items: center; }
        .card { width: min(460px, 92vw); background:#fff; border-radius: 12px; border:1px solid #dbeafe; padding: 20px; box-shadow: 0 8px 30px rgba(15, 23, 42, 0.12); }
    </style>
</head>
<body>
    <div class="card">
        @yield('content')
    </div>
</body>
</html>
