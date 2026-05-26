@extends('layouts.admin')

@section('page_title', 'Dashboard')
@section('content')
    <section class="cards">
        <article class="stat-card"><div class="stat-label">Tổng người dùng</div><div class="stat-value">{{ $totalUsers }}</div></article>
        <article class="stat-card"><div class="stat-label">Tổng sản phẩm</div><div class="stat-value">{{ $totalProducts }}</div></article>
        <article class="stat-card"><div class="stat-label">Tổng hóa đơn</div><div class="stat-value">{{ $totalInvoices }}</div></article>
        <article class="stat-card"><div class="stat-label">Tổng doanh thu</div><div class="stat-value">{{ number_format($totalRevenue) }}đ</div></article>
    </section>
    <section class="panel">
        <div class="panel-head">Biểu đồ doanh thu theo tháng</div>
        <div class="panel-body">
            <canvas id="revenueChart"></canvas>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        const labels = @json($revenueChartLabels);
        const values = @json($revenueChartValues);
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Doanh thu',
                        data: values,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    </script>
@endsection
