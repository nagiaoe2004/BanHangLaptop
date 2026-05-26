@extends('layouts.admin')

@section('page_title', 'Quản lý danh mục')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh mục sản phẩm</div>
        <div class="panel-body">
            <div class="panel-tools">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tạo danh mục</a>
                <a href="{{ route('admin.products.index') }}" class="btn" style="background:#e2e8f0;">← Sản phẩm</a>
            </div>
            <table>
                <tr>
                    <th>Tên</th>
                    <th>Slug</th>
                    <th>Danh mục cha</th>
                    <th>Hành động</th>
                </tr>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td><code style="font-size:12px;">{{ $category->slug }}</code></td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td style="display:flex; gap:8px;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.categories.edit', $category) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $categories->links() }}
        </div>
    </section>
@endsection
