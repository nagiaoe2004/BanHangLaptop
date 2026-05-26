@extends('layouts.admin')

@section('page_title', 'Quản lý bảo hành')
@section('content')
    <section class="panel">
        <div class="panel-head">Lịch bảo hành</div>
        <div class="panel-body">
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm theo mô tả lỗi">
                <select name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Hoàn tất</option>
                </select>
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('admin.warranties.create') }}" class="btn btn-primary">+ Thêm phiếu bảo hành</a>
            </form>
            <table>
                <tr><th>Sản phẩm</th><th>Hóa đơn</th><th>Lỗi</th><th>Kỹ thuật viên</th><th>Trạng thái</th><th>Hành động</th></tr>
                @foreach($warranties as $warranty)
                    <tr>
                        <td>{{ $warranty->invoiceItem?->product?->name }}</td>
                        <td>{{ $warranty->invoiceItem?->invoice?->invoice_code }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($warranty->issue_description, 40) }}</td>
                        <td>{{ $warranty->assignedEmployee?->full_name ?? '—' }}</td>
                        <td><span class="badge badge-muted">{{ $warranty->status }}</span></td>
                        <td style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.warranties.edit', $warranty) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.warranties.destroy', $warranty) }}" onsubmit="return confirm('Xóa phiếu bảo hành?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $warranties->links() }}
        </div>
    </section>
@endsection
