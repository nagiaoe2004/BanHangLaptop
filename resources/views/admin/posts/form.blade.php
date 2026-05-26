@extends('layouts.admin')

@section('page_title', $isEdit ? 'Sửa bài viết' : 'Thêm bài viết')
@section('content')
    <section class="panel">
        <div class="panel-head">{{ $isEdit ? 'Cập nhật bài viết' : 'Tạo bài viết mới' }}</div>
        <div class="panel-body">
            @if($errors->any())
                <div class="toast toast-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="form-grid">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="form-field form-field-full">
                    <label for="title">Tiêu đề bài viết <span class="req">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" placeholder="Tiêu đề bài viết" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="slug">Slug URL (tùy chọn)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="Để trống sẽ tạo từ tiêu đề — dùng cho đường dẫn /tin-tuc/...">
                </div>

                <div class="form-field form-field-full">
                    <label for="video_url">Link video nhúng (YouTube, Vimeo, …)</label>
                    <input id="video_url" type="url" name="video_url" value="{{ old('video_url', $post->video_url) }}" placeholder="https://...">
                </div>

                <div class="form-field">
                    <label for="thumbnail">Ảnh đại diện bài tin tức</label>
                    <input id="thumbnail" type="file" name="thumbnail" accept="image/*">
                    <small class="form-hint">Ảnh hiển thị ở danh sách tin / trang chủ. JPG, PNG, WebP — tối đa ~2MB. Để trống nếu chỉ dùng ảnh trong nội dung.</small>
                </div>
                <div class="form-field">
                    <label class="checkbox-label" style="margin-top:22px;">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published ?? false) ? 'checked' : '' }}>
                        Đăng công khai
                    </label>
                </div>

                @if($isEdit && $post->thumbnail)
                    <div class="form-field form-field-full">
                        <span style="font-size:13px;color:#64748b;">Ảnh đại diện hiện tại:</span><br>
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" style="max-width:220px; border-radius:8px; border:1px solid #e2e8f0; margin-top:8px;">
                    </div>
                @endif

                <div class="form-field form-field-full">
                    <label for="post_content">Nội dung bài viết <span class="req">*</span></label>
                    <textarea id="post_content" name="content" rows="12" class="tinymce-area">{!! old('content', $post->content ?? '') !!}</textarea>
                    <small class="form-hint">Soạn thảo như Word: in đậm, chèn ảnh (tải lên), chèn video (nút Media / dán URL YouTube).</small>
                </div>

                <div class="form-actions form-field-full">
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Cập nhật' : 'Tạo mới' }}</button>
                    <a class="btn" style="background:#e2e8f0;" href="{{ route('admin.posts.index') }}">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#post_content',
            height: 480,
            menubar: false,
            branding: false,
            promotion: false,
            plugins: 'lists link image media code fullscreen autoresize table',
            toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media table | code fullscreen',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true,
            images_upload_handler: function (blobInfo, progress) {
                return new Promise(function (resolve, reject) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', @json(route('admin.posts.upload-image')));
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.onload = function () {
                        if (xhr.status < 200 || xhr.status >= 300) {
                            reject('Lỗi tải ảnh (HTTP ' + xhr.status + ')');
                            return;
                        }
                        var json;
                        try {
                            json = JSON.parse(xhr.responseText);
                        } catch (e) {
                            reject('Phản hồi không hợp lệ');
                            return;
                        }
                        if (!json || typeof json.location !== 'string') {
                            reject('Thiếu URL ảnh');
                            return;
                        }
                        resolve(json.location);
                    };
                    xhr.onerror = function () {
                        reject('Lỗi mạng');
                    };
                    var formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    xhr.send(formData);
                });
            },
            file_picker_types: 'image',
            automatic_uploads: true,
        });
    </script>
@endsection
