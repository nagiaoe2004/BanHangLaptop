@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa tài khoản' : 'Thêm tài khoản')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật tài khoản' : 'Tạo tài khoản mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:12px;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="panel-tools" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr));">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <input type="text" name="name" placeholder="Họ tên" value="{{ old('name', $user->name) }}" required>
                <input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}" required>
                <input type="text" name="phone" placeholder="Số điện thoại" value="{{ old('phone', $user->phone) }}">
                <input type="text" name="address" placeholder="Địa chỉ" value="{{ old('address', $user->address) }}">
                <select name="role_id">
                    <option value="">Chọn vai trò</option>
                    @foreach($roles as $roleOption)
                        <option value="{{ $roleOption->id }}" {{ (string) old('role_id', $user->role_id) === (string) $roleOption->id ? 'selected' : '' }}>
                            {{ $roleOption->name }}
                        </option>
                    @endforeach
                </select>
                <input type="password" name="password" placeholder="{{ $isEdit ? 'Đổi mật khẩu (không bắt buộc)' : 'Mật khẩu' }}" {{ $isEdit ? '' : 'required' }}>
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                    Kích hoạt tài khoản
                </label>
                <div style="grid-column:1/3; display:flex; gap:10px;">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" href="{{ route('admin.users.index') }}" style="background:#e2e8f0;">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
