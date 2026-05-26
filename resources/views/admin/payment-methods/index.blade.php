@extends('layouts.admin')

@section('page_title', 'Phương thức thanh toán')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách phương thức thanh toán</div>
        <div class="panel-body">
            <div class="panel-tools">
                <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary">+ Thêm phương thức</a>
            </div>
            <table>
                <tr>
                    <th>Tên</th>
                    <th>Mã</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th>QR</th>
                    <th>Thứ tự</th>
                    <th>Hành động</th>
                </tr>
                @forelse($methods as $method)
                    <tr>
                        <td>{{ $method->name }}</td>
                        <td><code>{{ $method->code }}</code></td>
                        <td>{{ $method->type === \App\Models\PaymentMethod::TYPE_BANK_TRANSFER ? 'Chuyển khoản' : 'COD' }}</td>
                        <td>{{ $method->is_active ? 'Hiển thị' : 'Ẩn' }}</td>
                        <td>{{ $method->qr_image_path ? 'Có' : 'Không' }}</td>
                        <td>{{ $method->sort_order }}</td>
                        <td style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.payment-methods.edit', $method) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.payment-methods.destroy', $method) }}" onsubmit="return confirm('Xóa phương thức thanh toán này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Chưa có phương thức thanh toán nào.</td>
                    </tr>
                @endforelse
            </table>
            {{ $methods->links() }}
        </div>
    </section>
@endsection
