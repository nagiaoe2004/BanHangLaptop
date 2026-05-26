@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa danh mục' : 'Tạo danh mục')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật danh mục' : 'Tạo danh mục mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="form-grid">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <div class="form-field">
                    <label for="name">Tên danh mục <span class="req">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required>
                </div>
                <div class="form-field">
                    <label for="slug">Slug (tùy chọn, để trống sẽ tự tạo từ tên)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="vd: laptop-van-phong">
                </div>
                <div class="form-field form-field-full">
                    <label for="parent_id">Danh mục cha (để trống = danh mục gốc)</label>
                    <select id="parent_id" name="parent_id">
                        <option value="">— Không có —</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ (string) old('parent_id', $category->parent_id) === (string) $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-actions form-field-full">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.categories.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection
