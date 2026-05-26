@extends('layouts.admin')

@section('page_title', 'Quản lý doanh thu')
@section('content')
    <section class="panel" style="margin-bottom:12px;">
        <div class="panel-head">Mô tả báo cáo</div>
        <div class="panel-body">Dữ liệu dùng để hiển thị biểu đồ tròn doanh thu sản phẩm best seller theo tuần/tháng.</div>
    </section>
    <section class="panel" style="margin-bottom:12px;">
        <div class="panel-head">Top bán chạy tuần</div>
        <div class="panel-body">
            <ul class="list-clean">
                @foreach($topWeeklyProducts as $stat)
                    <li>{{ $stat->product?->name }} - {{ $stat->sold_quantity }} sản phẩm</li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="panel">
        <div class="panel-head">Lãi theo tháng</div>
        <div class="panel-body">
            <ul class="list-clean">
                @foreach($monthlyProfit as $month)
                    <li>{{ $month->month_key }}: {{ number_format($month->total_profit) }} VNĐ</li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
