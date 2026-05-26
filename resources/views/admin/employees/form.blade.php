@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa nhân viên' : 'Thêm nhân viên')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật nhân viên' : 'Tạo nhân viên mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="panel-tools" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr));">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <input type="text" name="full_name" placeholder="Họ và tên" value="{{ old('full_name', $employee->full_name) }}" required>
                <input type="text" name="phone" placeholder="Số điện thoại" value="{{ old('phone', $employee->phone) }}">
                <input type="text" name="address" placeholder="Địa chỉ" value="{{ old('address', $employee->address) }}" style="grid-column:1/3;">
                <select name="position" required>
                    <option value="">Chọn chức vụ</option>
                    <option value="quan-ly-cua-hang" {{ old('position', $employee->position) === 'quan-ly-cua-hang' ? 'selected' : '' }}>Quản lý cửa hàng</option>
                    <option value="ky-thuat-vien" {{ old('position', $employee->position) === 'ky-thuat-vien' ? 'selected' : '' }}>Kỹ thuật viên</option>
                    <option value="ban-hang" {{ old('position', $employee->position) === 'ban-hang' ? 'selected' : '' }}>Bán hàng</option>
                    <option value="ke-toan" {{ old('position', $employee->position) === 'ke-toan' ? 'selected' : '' }}>Kế toán</option>
                    <option value="giam-doc" {{ old('position', $employee->position) === 'giam-doc' ? 'selected' : '' }}>Giám đốc</option>
                    <option value="pho-giam-doc" {{ old('position', $employee->position) === 'pho-giam-doc' ? 'selected' : '' }}>Phó giám đốc</option>
                </select>
                <div style="grid-column:1/3; display:flex; gap:10px;">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.employees.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
