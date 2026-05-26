@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật sản phẩm' : 'Tạo sản phẩm mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" class="form-grid">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="form-field">
                    <label for="name">Tên sản phẩm <span class="req">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required placeholder="VD: Laptop Dell Inspiron 15">
                </div>
                <div class="form-field">
                    <label for="slug">Slug (URL, tùy chọn)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="Để trống sẽ tự tạo từ tên">
                </div>

                <div class="form-field">
                    <label for="category_id">Danh mục <span class="req">*</span></label>
                    <select id="category_id" name="category_id" required>
                        <option value="">— Chọn danh mục —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="supplier_id">Nhà cung cấp</label>
                    <select id="supplier_id" name="supplier_id">
                        <option value="">— Không chọn —</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ (string) old('supplier_id', $product->supplier_id) === (string) $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="stock_quantity">Tồn kho (số lượng) <span class="req">*</span></label>
                    <input id="stock_quantity" type="number" name="stock_quantity" min="0" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
                </div>
                <div class="form-field">
                    <label for="wholesale_price">Giá nhập / giá sỉ (VNĐ) <span class="req">*</span></label>
                    <input id="wholesale_price" type="number" step="0.01" name="wholesale_price" min="0" value="{{ old('wholesale_price', $product->wholesale_price ?? 0) }}" required>
                </div>
                <div class="form-field">
                    <label for="base_price">Giá bán gốc / niêm yết (VNĐ) <span class="req">*</span></label>
                    <input id="base_price" type="number" step="0.01" name="base_price" min="0" value="{{ old('base_price', $product->base_price ?? 0) }}" required>
                </div>
                <div class="form-field">
                    <label for="discount_price">Giá khuyến mãi (VNĐ, để trống nếu không giảm)</label>
                    <input id="discount_price" type="number" step="0.01" name="discount_price" min="0" value="{{ old('discount_price', $product->discount_price) }}" placeholder="Không giảm → để trống">
                </div>

                <div class="form-field">
                    <label for="manufacture_country">Xuất xứ</label>
                    <input id="manufacture_country" type="text" name="manufacture_country" value="{{ old('manufacture_country', $product->manufacture_country) }}" placeholder="VD: Trung Quốc, USA">
                </div>
                <div class="form-field">
                    <label for="factory_output">Xuất xưởng / đời máy</label>
                    <input id="factory_output" type="text" name="factory_output" value="{{ old('factory_output', $product->factory_output) }}" placeholder="VD: 2024, model X">
                </div>

                <div class="form-field form-field-full">
                    <label for="image">Ảnh đại diện sản phẩm</label>
                    <input id="image" type="file" name="image" accept="image/*">
                    <small class="form-hint">JPG, PNG, WebP — tối đa khoảng 4MB. Thêm mới: nên chọn ảnh. Sửa: chọn file mới để cập nhật ảnh (ảnh cũ sẽ được thay).</small>
                    @if($isEdit && $primaryImage)
                        <div style="margin-top:10px;">
                            <span style="font-size:13px;color:#64748b;">Ảnh hiện tại:</span><br>
                            <img src="{{ asset('storage/' . $primaryImage->image_path) }}" alt="" style="max-width:220px; border-radius:8px; border:1px solid #e2e8f0; margin-top:6px;">
                        </div>
                    @endif
                </div>

                <div class="form-field form-field-full">
                    <label for="description">Mô tả chi tiết</label>
                    <textarea id="description" name="description" rows="5" placeholder="Thông số, bảo hành, phụ kiện...">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-field form-field-full">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                        Hiển thị sản phẩm trên cửa hàng
                    </label>
                </div>

                <div class="form-actions form-field-full">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật sản phẩm' : 'Tạo sản phẩm' }}</button>
                    <a class="btn" href="{{ route('admin.products.index') }}" style="background:#e2e8f0;">Quay lại danh sách</a>
                </div>
            </form>
        </div>
    </section>
@endsection
