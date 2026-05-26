@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa phương thức thanh toán' : 'Thêm phương thức thanh toán')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật phương thức thanh toán' : 'Tạo phương thức thanh toán mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.payment-methods.update', $method) : route('admin.payment-methods.store') }}" class="form-grid" enctype="multipart/form-data">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <div class="form-field">
                    <label for="name">Tên phương thức <span class="req">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $method->name) }}" required>
                </div>
                <div class="form-field">
                    <label for="code">Mã phương thức <span class="req">*</span></label>
                    <input id="code" type="text" name="code" value="{{ old('code', $method->code) }}" required placeholder="vd: cod, bank_transfer_vcb">
                </div>
                <div class="form-field">
                    <label for="type">Loại <span class="req">*</span></label>
                    <select id="type" name="type" required>
                        <option value="{{ \App\Models\PaymentMethod::TYPE_COD }}" {{ old('type', $method->type ?: \App\Models\PaymentMethod::TYPE_COD) === \App\Models\PaymentMethod::TYPE_COD ? 'selected' : '' }}>COD</option>
                        <option value="{{ \App\Models\PaymentMethod::TYPE_BANK_TRANSFER }}" {{ old('type', $method->type) === \App\Models\PaymentMethod::TYPE_BANK_TRANSFER ? 'selected' : '' }}>Chuyển khoản</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="sort_order">Thứ tự hiển thị</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $method->sort_order ?? 0) }}">
                </div>
                <div class="form-field form-field-full">
                    <label for="description">Mô tả / hướng dẫn thanh toán</label>
                    <textarea id="description" name="description" rows="3" placeholder="Ví dụ: Quét mã QR để chuyển khoản đúng số tiền của đơn hàng.">{{ old('description', $method->description) }}</textarea>
                </div>
                <div class="form-field form-field-full">
                    <label for="qr_image">Ảnh QR ngân hàng</label>
                    <input id="qr_image" type="file" name="qr_image" accept="image/*">
                    @if($method->qr_image_path)
                        <div style="margin-top:8px;">
                            <img src="{{ asset('storage/'.$method->qr_image_path) }}" alt="QR" style="max-width:220px; border:1px solid #e2e8f0; border-radius:8px;">
                        </div>
                        <label style="display:inline-flex; gap:6px; align-items:center; margin-top:8px;">
                            <input type="checkbox" name="remove_qr" value="1">
                            Gỡ ảnh QR hiện tại
                        </label>
                    @endif
                </div>
                <div class="form-field form-field-full">
                    <label style="display:inline-flex; gap:6px; align-items:center;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $method->exists ? $method->is_active : true) ? 'checked' : '' }}>
                        Hiển thị cho khách hàng khi đặt hàng
                    </label>
                </div>
                <div class="form-actions form-field-full">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.payment-methods.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
