<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống quản trị - Danh sách bài viết</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-header">
            <h2>Quản lý bài viết</h2>
            <div style="display:flex; align-items:center; gap:8px;">
                <a href="{{ route('home') }}" class="btn-admin" style="background: #4a5568;">Xem Trang Chủ</a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit" class="btn-admin btn-danger">Đăng xuất</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div style="padding: 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; border-radius: 6px;">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="padding: 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; border-radius: 6px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div style="background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h3 style="margin-top:0; margin-bottom:16px;">{{ isset($editPost) ? 'Cập nhật bài viết' : 'Thêm bài viết mới' }}</h3>

            <form action="{{ isset($editPost) ? route('admin.posts.update', $editPost->id) : route('admin.posts.store') }}" method="POST">
                @csrf
                @if(isset($editPost))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label>Tiêu đề</label>
                    <input type="text" name="title" class="form-control"
                        value="{{ old('title', $editPost->title ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label>Nội dung</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ old('content', $editPost->content ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status" class="form-control" style="background-color: white;">
                        <option value="published" {{ old('status', $editPost->status ?? '') == 'published' ? 'selected' : '' }}>Xuất bản</option>
                        <option value="draft" {{ old('status', $editPost->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                    </select>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    <button type="submit" class="btn-admin">{{ isset($editPost) ? 'Cập nhật' : 'Đăng bài' }}</button>
                    @if (isset($editPost))
                        <a href="{{ route('admin.posts.index') }}" class="btn-admin" style="background:#718096;">Hủy</a>
                    @endif
                </div>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Tiêu đề bài viết</th>
                    <th style="width: 160px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td><strong>{{ $p->title }}</strong></td>
                        <td>
                            <div style="display:flex; gap:6px; align-items:center;">
                                <a href="{{ route('admin.posts.edit', $p->id) }}" class="btn-admin btn-edit">Sửa</a>
                                <form action="{{ route('admin.posts.destroy', $p->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-admin btn-danger">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color:#718096;">Chưa có bài viết nào trong hệ thống.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination" style="margin-top: 20px; display:flex; justify-content:center; align-items:center; gap:8px; flex-wrap:wrap;">
            {{ $posts->links('pagination.admin') }}
        </div>
    </div>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
