@extends('layouts.front')

@section('title', 'Giới thiệu — LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Giới thiệu</span>
    </nav>

    <h1 class="page-heading">Giới thiệu cửa hàng</h1>

    <div class="about-block">
        <p><strong>LaptopAZ.vn</strong> là điểm đến tin cậy cho laptop chính hãng, linh kiện và dịch vụ tư vấn cấu hình phù hợp nhu cầu học tập, văn phòng và gaming.</p>
        <h2>Cam kết</h2>
        <ul class="about-list">
            <li>Sản phẩm có nguồn gốc rõ ràng, bảo hành theo hãng</li>
            <li>Tư vấn trung thực, hỗ trợ sau bán hàng</li>
            <li>Giao hàng toàn quốc, hỗ trợ trả góp (theo chính sách từng thời điểm)</li>
        </ul>
        <h2>Hệ thống</h2>
        <p>Website được xây dựng trên Laravel: tách bạch quản trị và giao diện khách, quản lý sản phẩm, tin tức, đơn hàng và bảo hành.</p>
    </div>
@endsection
