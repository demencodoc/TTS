<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Mini CMS - Trang chủ</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h1>Danh sách bài viết</h1>
    @auth
        <a href="{{ route('admin.posts.index') }}" class="btn">Quản lý bài viết</a>
    @else
        <a href="{{ route('admin.login') }}" class="btn">Đăng nhập</a>
    @endauth
    <hr>

    @if ($posts->isNotEmpty())
        @foreach ($posts as $p)
            <div class="post-item">
                <h3>
                    <a href="{{ route('post.show', $p->id) }}">
                        {{ $p->title }}
                    </a>
                </h3>
                <p>{{ Str::limit($p->content, 150) }}</p>
            </div>
        @endforeach
    @else
        <p>Hiện tại chưa có bài viết nào được xuất bản.</p>
    @endif

    <div class="pagination" style="margin-top: 20px;">
        {{ $posts->links('pagination.default') }}
    </div>
</body>

</html>