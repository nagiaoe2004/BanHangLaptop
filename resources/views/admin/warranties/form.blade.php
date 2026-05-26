@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa bảo hành' : 'Thêm phiếu bảo hành')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật phiếu bảo hành' : 'Tạo phiếu bảo hành' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            @if($invoiceItems->isEmpty())
                <p class="toast toast-error">Chưa có dòng hàng nào khả dụng. Hãy tạo hóa đơn có chi tiết sản phẩm trước.</p>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.warranties.update', $warranty) : route('admin.warranties.store') }}" class="panel-tools" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr));">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <select name="invoice_item_id" required style="grid-column:1/3;">
                    <option value="">Chọn dòng hàng (hóa đơn – sản phẩm)</option>
                    @foreach($invoiceItems as $line)
                        <option value="{{ $line->id }}" {{ (string) old('invoice_item_id', $warranty->invoice_item_id) === (string) $line->id ? 'selected' : '' }}>
                            {{ $line->invoice?->invoice_code }} — {{ $line->product?->name }} (SL: {{ $line->quantity }})
                        </option>
                    @endforeach
                </select>
                <select name="assigned_employee_id" style="grid-column:1/3;">
                    <option value="">Phân công kỹ thuật viên</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ (string) old('assigned_employee_id', $warranty->assigned_employee_id) === (string) $tech->id ? 'selected' : '' }}>
                            {{ $tech->full_name }}
                        </option>
                    @endforeach
                </select>
                <textarea name="issue_description" placeholder="Mô tả lỗi / yêu cầu bảo hành" required style="grid-column:1/3; border:1px solid #cbd5e1; border-radius:8px; padding:10px; min-height:100px;">{{ old('issue_description', $warranty->issue_description) }}</textarea>
                <select name="status" required>
                    <option value="pending" {{ old('status', $warranty->status) === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="processing" {{ old('status', $warranty->status) === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="done" {{ old('status', $warranty->status) === 'done' ? 'selected' : '' }}>Hoàn tất</option>
                </select>
                <input type="date" name="warranty_date" value="{{ old('warranty_date', optional($warranty->warranty_date)->format('Y-m-d')) }}">
                <input type="date" name="return_date" value="{{ old('return_date', optional($warranty->return_date)->format('Y-m-d')) }}">
                <div style="grid-column:1/3; display:flex; gap:10px;">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.warranties.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
