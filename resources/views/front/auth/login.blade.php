@extends('layouts.front')

@section('title', 'Đăng nhập — LaptopAZ.vn')

@section('content')
    <div class="auth-page">
        <nav class="breadcrumbs">
            <a href="{{ route('front.home') }}">Trang chủ</a>
            <span>/</span>
            <span>Đăng nhập</span>
        </nav>

        <h1 class="page-heading auth-page-heading">Đăng nhập</h1>
        <div class="auth-card">
            @if($errors->any())
                <div class="front-flash front-flash-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('front.login.submit') }}" class="auth-form">
                @csrf
                <label class="auth-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="auth-input">

                <label class="auth-label">Mật khẩu</label>
                <input type="password" name="password" required autocomplete="current-password" class="auth-input">

                <label class="auth-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Ghi nhớ đăng nhập
                </label>

                <button type="submit" class="auth-submit">Đăng nhập</button>
            </form>
        </div>
    </div>
@endsection
