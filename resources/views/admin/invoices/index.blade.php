@extends('layouts.admin')

@section('page_title', 'Quản lý hóa đơn')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách hóa đơn <span class="badge badge-muted" style="font-weight:600;">Chỉ xem</span></div>
        <div class="panel-body">
            <p class="muted" style="margin:0 0 12px; font-size:13px;">Theo quy định, tại đây chỉ tra cứu — không tạo, sửa hay xóa hóa đơn (áp dụng mọi vai trò).</p>
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm mã HD, khách hàng, số điện thoại">
                <button class="btn btn-primary" type="submit">Lọc</button>
            </form>
            <table>
                <tr><th>Mã HD</th><th>Khách hàng</th><th>Tổng tiền</th><th>Ngày mua</th><th></th></tr>
                @foreach($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_code }}</td>
                        <td>{{ $invoice->customer_name }}</td>
                        <td>{{ number_format($invoice->total_amount) }} VNĐ</td>
                        <td>{{ optional($invoice->ordered_at)->format('d/m/Y H:i') }}</td>
                        <td>
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.invoices.show', $invoice) }}">Xem</a>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $invoices->links() }}
        </div>
    </section>
@endsection
