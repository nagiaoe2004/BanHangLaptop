@extends('layouts.admin')

@section('page_title', 'Đơn hàng online')
@section('content')
    @php
        use App\Models\Invoice;
        $statusLabels = [
            'all' => 'Tất cả',
            Invoice::APPROVAL_PENDING => 'Chờ duyệt',
            Invoice::APPROVAL_APPROVED => 'Đã duyệt',
            Invoice::APPROVAL_REJECTED => 'Từ chối',
        ];
        $badgeClass = function (?string $s) {
            return match ($s) {
                Invoice::APPROVAL_PENDING => 'order-badge order-badge-pending',
                Invoice::APPROVAL_APPROVED => 'order-badge order-badge-approved',
                Invoice::APPROVAL_REJECTED => 'order-badge order-badge-rejected',
                default => 'order-badge',
            };
        };
    @endphp
    <section class="panel">
        <div class="panel-head">Đơn đặt từ website (mã WEB-…)</div>
        <div class="panel-body">
            <div class="order-filter-tabs">
                @foreach($statusLabels as $key => $label)
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $key === 'all' ? null : $key])) }}"
                       class="order-filter-tab {{ ($filterStatus === $key || ($key === 'all' && $filterStatus === 'all')) ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <table>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Tổng tiền</th>
                    <th>Thời gian</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->invoice_code }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_phone ?? '—' }}</td>
                        <td>{{ number_format($order->total_amount) }} đ</td>
                        <td>{{ optional($order->ordered_at)->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>
                            <span class="{{ $badgeClass($order->approval_status) }}">
                                @if($order->approval_status === Invoice::APPROVAL_PENDING)
                                    Chờ duyệt
                                @elseif($order->approval_status === Invoice::APPROVAL_APPROVED)
                                    Đã duyệt
                                @elseif($order->approval_status === Invoice::APPROVAL_REJECTED)
                                    Từ chối
                                @else
                                    —
                                @endif
                            </span>
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.invoices.show', $order) }}">Chi tiết</a>
                            @if($order->approval_status === Invoice::APPROVAL_PENDING)
                                <form method="POST" action="{{ route('admin.orders.approve', $order) }}" style="display:inline;" onsubmit="return confirm('Phê duyệt đơn này?');">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Phê duyệt</button>
                                </form>
                                <form method="POST" action="{{ route('admin.orders.reject', $order) }}" style="display:inline;" onsubmit="return confirm('Từ chối đơn này? Tồn kho sẽ được hoàn lại.');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Từ chối</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Không có đơn hàng nào.</td></tr>
                @endforelse
            </table>
            {{ $orders->links() }}
        </div>
    </section>
@endsection
