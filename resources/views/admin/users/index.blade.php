@extends('layouts.admin')

@section('page_title', 'Quản lý người dùng')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách tài khoản</div>
        <div class="panel-body">
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm tên, email, số điện thoại">
                <select name="role">
                    <option value="">Tất cả vai trò</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>admin</option>
                    <option value="customer" {{ $role === 'customer' ? 'selected' : '' }}>customer</option>
                    <option value="manager" {{ $role === 'manager' ? 'selected' : '' }}>manager</option>
                    <option value="staff" {{ $role === 'staff' ? 'selected' : '' }}>staff</option>
                </select>
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Thêm tài khoản</a>
            </form>
            <table>
                <tr><th>Tên</th><th>Email</th><th>SĐT</th><th>Địa chỉ</th><th>Vai trò</th><th>Hành động</th></tr>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->address }}</td>
                        <td><span class="badge badge-muted">{{ $user->role?->name ?? 'N/A' }}</span></td>
                        <td style="display:flex; gap:8px;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.users.edit', $user) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Xóa tài khoản này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $users->links() }}
        </div>
    </section>
@endsection
