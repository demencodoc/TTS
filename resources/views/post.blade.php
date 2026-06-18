<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="post-item" style="margin-top: 30px;">
        <h1>{{ $post->title }}</h1>
        <hr>
        <div class="post-content" style="font-size: 1.1em; color: #444;">
            {!! nl2br(e($post->content)) !!}
        </div>
    </div>
    <br>
    <a href="{{ route('home') }}" class="btn" style="background: #7f8c8d;">← Quay lại trang chủ</a>
</body>

</html>