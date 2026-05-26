@extends('layouts.admin')

@section('page_title', 'Quản lý bài viết')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách bài viết</div>
        <div class="panel-body">
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm theo tiêu đề">
                <select name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Đã đăng</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Nháp</option>
                </select>
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Thêm bài viết</a>
            </form>
            <table>
                <tr><th>Tiêu đề</th><th>Ảnh</th><th>Tác giả</th><th>Video</th><th>Trạng thái</th><th>Hành động</th></tr>
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>
                            @if($post->thumbnail)
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="thumb" style="width:56px; height:40px; object-fit:cover; border-radius:6px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $post->author?->name }}</td>
                        <td>{{ $post->video_url }}</td>
                        <td>
                            <span class="badge {{ $post->is_published ? 'badge-success' : 'badge-muted' }}">
                                {{ $post->is_published ? 'Đã đăng' : 'Nháp' }}
                            </span>
                        </td>
                        <td style="display:flex; gap:8px;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.posts.edit', $post) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Xóa bài viết này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $posts->links() }}
        </div>
    </section>
@endsection
