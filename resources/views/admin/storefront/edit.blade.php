@extends('layouts.admin')

@section('page_title', 'Slider & banner trang chủ')
@section('content')
    <section class="panel">
        <div class="panel-head">Giao diện khách xem — đồng bộ với trang chủ cửa hàng</div>
        <div class="panel-body">
            <p style="margin:0 0 16px; color:#64748b; font-size:14px;">
                Ảnh tải lên lưu trong <code>storage/app/public</code> và hiển thị ngay trên site (cần <code>php artisan storage:link</code>).
            </p>

            @php
                $tabs = old('tab_label')
                    ? collect(old('tab_label'))->map(function ($label, $idx) {
                        return [
                            'label' => $label,
                            'min' => old('tab_min.'.$idx),
                            'max' => old('tab_max.'.$idx),
                        ];
                    })->all()
                    : collect($setting->price_tabs ?? [])->map(fn($tab) => [
                        'label' => $tab['label'] ?? '',
                        'min' => $tab['min'] ?? '',
                        'max' => $tab['max'] ?? '',
                    ])->all();
            @endphp

            <div style="background:#f8fafc; padding:14px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom: 18px;">
                <h3 style="margin:0 0 12px; font-size:16px;">Khối sản phẩm theo danh mục & khoảng giá (trang chủ)</h3>
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront.update') }}" class="form-grid">
                    @csrf
                    @method('PUT')

                    <div class="form-field">
                        <label>Tiêu đề khối</label>
                        <input type="text" name="featured_section_title" value="{{ old('featured_section_title', $setting->featured_section_title ?: 'HỌC TẬP - VĂN PHÒNG') }}" placeholder="VD: GAMING - HIỆU NĂNG CAO">
                    </div>
                    <div class="form-field">
                        <label>Danh mục hiển thị</label>
                        <select name="featured_category_id">
                            <option value="">-- Tất cả danh mục --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('featured_category_id', $setting->featured_category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-hint">Nếu chọn 1 danh mục cha, trang chủ sẽ lấy cả danh mục con.</small>
                    </div>

                    <div class="form-field form-field-full">
                        <label style="display:block; margin-bottom:8px;">Khoảng giá tùy chỉnh</label>
                        <div id="price-tabs-builder">
                            @forelse($tabs as $tab)
                                <div class="price-tab-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:8px; margin-bottom:8px;">
                                    <input type="text" name="tab_label[]" value="{{ $tab['label'] }}" placeholder="Nhãn (VD: 10TR-20TR)">
                                    <input type="number" name="tab_min[]" min="0" value="{{ $tab['min'] }}" placeholder="Giá từ">
                                    <input type="number" name="tab_max[]" min="0" value="{{ $tab['max'] }}" placeholder="Đến (để trống nếu không giới hạn)">
                                    <button type="button" class="btn btn-danger remove-price-tab" style="padding:6px 10px;">Xóa</button>
                                </div>
                            @empty
                                <div class="price-tab-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:8px; margin-bottom:8px;">
                                    <input type="text" name="tab_label[]" value="5TR-10TR" placeholder="Nhãn (VD: 10TR-20TR)">
                                    <input type="number" name="tab_min[]" min="0" value="5000000" placeholder="Giá từ">
                                    <input type="number" name="tab_max[]" min="0" value="10000000" placeholder="Đến (để trống nếu không giới hạn)">
                                    <button type="button" class="btn btn-danger remove-price-tab" style="padding:6px 10px;">Xóa</button>
                                </div>
                            @endforelse
                        </div>
                        <div style="display:flex; gap:8px; margin-top:8px;">
                            <button type="button" class="btn btn-secondary" id="add-price-tab">+ Thêm khoảng giá</button>
                        </div>
                        <small class="form-hint">Giá nhập đơn vị VNĐ. Ví dụ 10000000 = 10 triệu.</small>
                    </div>

                    <div class="form-actions form-field-full">
                        <button class="btn btn-primary" type="submit">Lưu danh mục & khoảng giá</button>
                    </div>
                </form>
            </div>

            <div class="form-grid" style="margin-bottom: 24px;">
                <div class="form-field form-field-full" style="background:#f8fafc; padding:14px; border-radius:8px; border:1px solid #e2e8f0;">
                    <h3 style="margin:0 0 12px; font-size:16px;">Ảnh bìa banner (toàn ngang)</h3>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront.update') }}" class="panel-tools" style="margin:0; flex-wrap:wrap; align-items:flex-end;">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="homepage_banner" class="form-field" style="margin:0;">
                                <span style="font-size:13px;font-weight:600;">Tệp ảnh banner</span>
                                <input id="homepage_banner" type="file" name="homepage_banner" accept="image/*" style="margin-top:6px;">
                            </label>
                        </div>
                        <button class="btn btn-primary" type="submit">Lưu banner</button>
                    </form>
                    @if($setting->homepage_banner_path)
                        <div style="margin-top:12px;">
                            <img src="{{ asset('storage/' . $setting->homepage_banner_path) }}" alt="" style="max-width:100%; max-height:120px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;">
                            <form method="POST" action="{{ route('admin.storefront.clear-asset') }}" style="display:inline; margin-left:8px;" onsubmit="return confirm('Gỡ ảnh banner?');">
                                @csrf
                                <input type="hidden" name="field" value="homepage_banner">
                                <button type="submit" class="btn btn-danger" style="padding:6px 10px; font-size:13px;">Gỡ banner</button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="form-field form-field-full" style="background:#f8fafc; padding:14px; border-radius:8px; border:1px solid #e2e8f0;">
                    <h3 style="margin:0 0 12px; font-size:16px;">Ảnh cột phải (khối tin / promo bên slider)</h3>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront.update') }}" class="panel-tools" style="margin:0; flex-wrap:wrap; align-items:flex-end;">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="hero_side_image" class="form-field" style="margin:0;">
                                <span style="font-size:13px;font-weight:600;">Tệp ảnh</span>
                                <input id="hero_side_image" type="file" name="hero_side_image" accept="image/*" style="margin-top:6px;">
                            </label>
                        </div>
                        <button class="btn btn-primary" type="submit">Lưu ảnh cột phải</button>
                    </form>
                    @if($setting->hero_side_image_path)
                        <div style="margin-top:12px;">
                            <img src="{{ asset('storage/' . $setting->hero_side_image_path) }}" alt="" style="max-width:220px; border-radius:8px; border:1px solid #e2e8f0;">
                            <form method="POST" action="{{ route('admin.storefront.clear-asset') }}" style="display:inline; margin-left:8px;" onsubmit="return confirm('Gỡ ảnh cột phải?');">
                                @csrf
                                <input type="hidden" name="field" value="hero_side_image">
                                <button type="submit" class="btn btn-danger" style="padding:6px 10px; font-size:13px;">Gỡ ảnh</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <h3 style="margin:0 0 12px; font-size:16px;">Slider trái (carousel chính)</h3>
            <p style="margin:0 0 12px; font-size:13px; color:#64748b;">Mỗi slide: tiêu đề, mô tả, ảnh nền (khuyến nghị), liên kết tùy chọn.</p>

            @foreach($slides as $slide)
                <div style="border:1px solid #e2e8f0; border-radius:10px; padding:14px; margin-bottom:14px; background:#fff;">
                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront.slides.update', $slide) }}" class="form-grid">
                        @csrf
                        @method('PUT')
                        <div class="form-field">
                            <label>Tiêu đề <span class="req">*</span></label>
                            <input type="text" name="title" value="{{ old('title_'.$slide->id, $slide->title) }}" required>
                        </div>
                        <div class="form-field">
                            <label>Thứ tự</label>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_'.$slide->id, $slide->sort_order) }}">
                        </div>
                        <div class="form-field form-field-full">
                            <label>Mô tả ngắn</label>
                            <textarea name="subtitle" rows="2">{{ old('sub_'.$slide->id, $slide->subtitle) }}</textarea>
                        </div>
                        <div class="form-field">
                            <label>Link (tùy chọn)</label>
                            <input type="url" name="link_url" value="{{ old('link_'.$slide->id, $slide->link_url) }}" placeholder="https://">
                        </div>
                        <div class="form-field">
                            <label>Ảnh slide (đổi ảnh)</label>
                            <input type="file" name="image" accept="image/*">
                            @if($slide->image_path)
                                <small class="form-hint">Đang dùng: <a href="{{ asset('storage/' . $slide->image_path) }}" target="_blank">xem</a></small>
                            @endif
                        </div>
                        <div class="form-field">
                            <label class="checkbox-label" style="margin-top:22px;">
                                <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                                Hiển thị
                            </label>
                        </div>
                        <div class="form-actions form-field-full">
                            <button class="btn btn-primary" type="submit">Cập nhật slide #{{ $slide->id }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.storefront.slides.destroy', $slide) }}" onsubmit="return confirm('Xóa slide này?');" style="margin-top:8px;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Xóa slide</button>
                    </form>
                </div>
            @endforeach

            <div style="border:1px dashed #94a3b8; border-radius:10px; padding:14px; background:#f8fafc;">
                <strong style="display:block; margin-bottom:10px;">Thêm slide mới</strong>
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront.slides.store') }}" class="form-grid">
                    @csrf
                    <div class="form-field">
                        <label>Tiêu đề <span class="req">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="VD: Khuyến mãi mùa hè">
                    </div>
                    <div class="form-field">
                        <label>Thứ tự</label>
                        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $slides->max('sort_order') + 1) }}">
                    </div>
                    <div class="form-field form-field-full">
                        <label>Mô tả ngắn</label>
                        <textarea name="subtitle" rows="2" placeholder="Dòng phụ dưới tiêu đề">{{ old('subtitle') }}</textarea>
                    </div>
                    <div class="form-field">
                        <label>Link</label>
                        <input type="url" name="link_url" value="{{ old('link_url') }}" placeholder="https://">
                    </div>
                    <div class="form-field">
                        <label>Ảnh slide</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div class="form-field">
                        <label class="checkbox-label" style="margin-top:22px;">
                            <input type="checkbox" name="is_active" value="1" checked>
                            Hiển thị
                        </label>
                    </div>
                    <div class="form-actions form-field-full">
                        <button class="btn btn-primary" type="submit">+ Thêm slide</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('price-tabs-builder');
    const addBtn = document.getElementById('add-price-tab');
    if (!list || !addBtn) return;

    function bindRemove(button) {
        button.addEventListener('click', function () {
            const rows = list.querySelectorAll('.price-tab-row');
            if (rows.length <= 1) return;
            button.closest('.price-tab-row')?.remove();
        });
    }

    list.querySelectorAll('.remove-price-tab').forEach(bindRemove);

    addBtn.addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'price-tab-row';
        row.style.display = 'grid';
        row.style.gridTemplateColumns = '2fr 1fr 1fr auto';
        row.style.gap = '8px';
        row.style.marginBottom = '8px';
        row.innerHTML = `
            <input type="text" name="tab_label[]" placeholder="Nhãn (VD: 10TR-20TR)">
            <input type="number" name="tab_min[]" min="0" placeholder="Giá từ">
            <input type="number" name="tab_max[]" min="0" placeholder="Đến (để trống nếu không giới hạn)">
            <button type="button" class="btn btn-danger remove-price-tab" style="padding:6px 10px;">Xóa</button>
        `;
        list.appendChild(row);
        bindRemove(row.querySelector('.remove-price-tab'));
    });
});
</script>
@endsection
