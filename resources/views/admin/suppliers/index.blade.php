@extends('layouts.admin')

@section('page_title', 'Nhà phân phối')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách nhà phân phối</div>
        <div class="panel-body">
            <div class="panel-tools">
                <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">+ Thêm nhà phân phối</a>
            </div>
            <table>
                <tr>
                    <th>Tên</th>
                    <th>Điện thoại</th>
                    <th>Email</th>
                    <th>Sản phẩm</th>
                    <th>Hành động</th>
                </tr>
                @foreach($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->phone ?? '—' }}</td>
                        <td>{{ $supplier->email ?? '—' }}</td>
                        <td>{{ $supplier->products_count }}</td>
                        <td style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.suppliers.edit', $supplier) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Xóa nhà phân phối này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $suppliers->links() }}
        </div>
    </section>
@endsection
