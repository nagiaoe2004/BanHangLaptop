@extends('layouts.admin')

@section('page_title', 'Quản lý nhân viên')
@section('content')
    <section class="panel">
        <div class="panel-head">Danh sách nhân viên</div>
        <div class="panel-body">
            <form method="GET" class="panel-tools">
                <input type="text" name="q" value="{{ $search }}" placeholder="Tìm tên, SĐT, địa chỉ">
                <select name="position">
                    <option value="">Tất cả chức vụ</option>
                    <option value="quan-ly-cua-hang" {{ $position === 'quan-ly-cua-hang' ? 'selected' : '' }}>Quản lý cửa hàng</option>
                    <option value="ky-thuat-vien" {{ $position === 'ky-thuat-vien' ? 'selected' : '' }}>Kỹ thuật viên</option>
                    <option value="ban-hang" {{ $position === 'ban-hang' ? 'selected' : '' }}>Bán hàng</option>
                    <option value="ke-toan" {{ $position === 'ke-toan' ? 'selected' : '' }}>Kế toán</option>
                    <option value="giam-doc" {{ $position === 'giam-doc' ? 'selected' : '' }}>Giám đốc</option>
                    <option value="pho-giam-doc" {{ $position === 'pho-giam-doc' ? 'selected' : '' }}>Phó giám đốc</option>
                </select>
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">+ Thêm nhân viên</a>
            </form>
            <table>
                <tr><th>Họ tên</th><th>SĐT</th><th>Địa chỉ</th><th>Chức vụ</th><th>Hành động</th></tr>
                @foreach($employees as $employee)
                    <tr>
                        <td>{{ $employee->full_name }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td>{{ $employee->address }}</td>
                        <td><span class="badge badge-muted">{{ $employee->position }}</span></td>
                        <td style="display:flex; gap:8px;">
                            <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.employees.edit', $employee) }}">Sửa</a>
                            <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Xóa nhân viên này?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            {{ $employees->links() }}
        </div>
    </section>
@endsection
