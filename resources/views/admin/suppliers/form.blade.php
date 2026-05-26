@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa nhà phân phối' : 'Thêm nhà phân phối')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật nhà phân phối' : 'Tạo nhà phân phối mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}" class="form-grid">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <div class="form-field">
                    <label for="name">Tên nhà phân phối <span class="req">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $supplier->name) }}" required>
                </div>
                <div class="form-field">
                    <label for="phone">Điện thoại</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="VD: 0901234567">
                </div>
                <div class="form-field form-field-full">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $supplier->email) }}">
                </div>
                <div class="form-field form-field-full">
                    <label for="address">Địa chỉ</label>
                    <textarea id="address" name="address" rows="2" placeholder="Địa chỉ liên hệ">{{ old('address', $supplier->address) }}</textarea>
                </div>
                <div class="form-actions form-field-full">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.suppliers.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
