@extends('layouts.admin')

@section('page_title', 'Chi tiết hóa đơn ' . $invoice->invoice_code)
@section('content')
    <section class="panel">
        <div class="panel-head">Hóa đơn {{ $invoice->invoice_code }} <span class="badge badge-muted" style="font-weight:600;">Chỉ xem</span></div>
        <div class="panel-body">
            <p class="muted" style="margin:0 0 12px; font-size:13px;">Tra cứu thông tin — không chỉnh sửa hay xóa hóa đơn tại đây.</p>
            <p><strong>Khách:</strong> {{ $invoice->customer_name }}</p>
            <p><strong>SĐT:</strong> {{ $invoice->customer_phone ?? '—' }}</p>
            <p><strong>Email:</strong> {{ $invoice->customer_email ?? '—' }}</p>
            <p><strong>Địa chỉ:</strong> {{ $invoice->customer_address ?? '—' }}</p>
            <p><strong>Thanh toán:</strong> {{ $invoice->payment_method_label }}</p>
            <p><strong>Thời gian:</strong> {{ optional($invoice->ordered_at)->format('d/m/Y H:i') ?? '—' }}</p>
            @if($invoice->isWebOrder())
                <p><strong>Trạng thái đơn online:</strong>
                    @if($invoice->approval_status === \App\Models\Invoice::APPROVAL_PENDING)
                        <span class="order-badge order-badge-pending">Chờ duyệt</span>
                    @elseif($invoice->approval_status === \App\Models\Invoice::APPROVAL_APPROVED)
                        <span class="order-badge order-badge-approved">Đã duyệt</span>
                    @elseif($invoice->approval_status === \App\Models\Invoice::APPROVAL_REJECTED)
                        <span class="order-badge order-badge-rejected">Từ chối</span>
                    @else
                        —
                    @endif
                </p>
            @endif
            <p><strong>Tổng tiền:</strong> {{ number_format($invoice->total_amount) }} VNĐ</p>
            <table style="margin-top:12px;">
                <tr><th>Sản phẩm</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
                @foreach($invoice->items as $line)
                    <tr>
                        <td>{{ $line->product?->name }}</td>
                        <td>{{ $line->quantity }}</td>
                        <td>{{ number_format($line->unit_price) }}</td>
                        <td>{{ number_format($line->line_total) }}</td>
                    </tr>
                @endforeach
            </table>
            <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                @if($invoice->isWebOrder() && $invoice->approval_status === \App\Models\Invoice::APPROVAL_PENDING)
                    <form method="POST" action="{{ route('admin.orders.approve', $invoice) }}" style="display:inline;" onsubmit="return confirm('Phê duyệt đơn này?');">
                        @csrf
                        <button type="submit" class="btn btn-primary">Phê duyệt</button>
                    </form>
                    <form method="POST" action="{{ route('admin.orders.reject', $invoice) }}" style="display:inline;" onsubmit="return confirm('Từ chối đơn này? Tồn kho sẽ được hoàn lại.');">
                        @csrf
                        <button type="submit" class="btn btn-danger">Từ chối</button>
                    </form>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.orders.index') }}">Danh sách đơn online</a>
                @endif
                <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.invoices.index') }}">Danh sách hóa đơn</a>
            </div>
        </div>
    </section>
@endsection
