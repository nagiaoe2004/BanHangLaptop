@extends('layouts.admin')

@section('page_title', 'Quản lý sản phẩm')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách sản phẩm</div>
        <div class="panel-body">
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm tên hoặc slug sản phẩm">
                <select name="stock">
                    <option value="">Tất cả tồn kho</option>
                    <option value="in" {{ $stock === 'in' ? 'selected' : '' }}>Còn hàng</option>
                    <option value="out" {{ $stock === 'out' ? 'selected' : '' }}>Hết hàng</option>
                </select>
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Thêm sản phẩm</a>
            </form>
            <table>
                <tr>
                    <th style="width:64px;">Ảnh</th>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Tồn kho</th>
                    <th>Giá niêm yết</th>
                    <th>Giá KM</th>
                    <th>Hành động</th>
                </tr>
                @foreach($products as $product)
                    @php
                        $thumb = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    @endphp
                    <tr>
                        <td>
                            @if($thumb)
                                <img class="table-thumb" src="{{ asset('storage/' . $thumb->image_path) }}" alt="">
                            @else
                                <span class="table-thumb-placeholder" title="Chưa có ảnh"></span>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>{{ number_format($product->base_price) }}</td>
                        <td>{{ $product->discount_price !== null ? number_format($product->discount_price) : '—' }}</td>
                        <td style="display:flex; gap:8px;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.products.edit', $product) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Xóa sản phẩm này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $products->links() }}
        </div>
    </section>
@endsection
