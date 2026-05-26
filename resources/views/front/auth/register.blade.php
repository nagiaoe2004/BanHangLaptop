@extends('layouts.front')

@section('title', 'Đăng ký — LaptopAZ.vn')

@section('content')
    <div class="auth-page">
        <nav class="breadcrumbs">
            <a href="{{ route('front.home') }}">Trang chủ</a>
            <span>/</span>
            <span>Đăng ký</span>
        </nav>

        <h1 class="page-heading auth-page-heading">Tạo tài khoản khách hàng</h1>
        <div class="auth-card">
            @if($errors->any())
                <div class="front-flash front-flash-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('front.register.submit') }}" class="auth-form">
                @csrf
                <div class="auth-grid-2">
                    <div>
                        <label class="auth-label">Họ tên <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="auth-input">
                    </div>
                    <div>
                        <label class="auth-label">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="auth-input">
                    </div>
                </div>

                <label class="auth-label">Email <span class="req">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="auth-input">

                <label class="auth-label">Mật khẩu <span class="req">*</span> (tối thiểu 8 ký tự)</label>
                <input type="password" name="password" required autocomplete="new-password" class="auth-input">

                <label class="auth-label">Nhập lại mật khẩu <span class="req">*</span></label>
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="auth-input">

                <label class="auth-label">Địa chỉ</label>
                <input type="text" name="address" value="{{ old('address') }}" class="auth-input">

                <button type="submit" class="auth-submit">Đăng ký</button>
            </form>
        </div>
    </div>
@endsection
