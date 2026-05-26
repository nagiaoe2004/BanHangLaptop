@extends('layouts.guest')

@section('content')
    <h1>Đăng nhập quản trị</h1>
    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" style="display:grid; gap:10px;">
        @csrf
        <input type="email" name="email" placeholder="Email admin" required value="{{ old('email') }}" style="padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
        <input type="password" name="password" placeholder="Mật khẩu" required style="padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
        <button type="submit" style="padding:10px; background:#1d4ed8; color:#fff; border:0; border-radius:8px;">
            Đăng nhập Admin
        </button>
    </form>
    <p style="margin-top:12px; color:#374151;">
        Tài khoản mặc định: <strong>admin@mail.com</strong> / <strong>admin123</strong>
    </p>
    <p style="margin-top:6px; color:#64748b;">
        Quay về trang khách: <a href="{{ route('front.home') }}">Trang chủ</a>
    </p>
@endsection
