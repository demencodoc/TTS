<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Tài khoản (Email)</label>
                <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-admin" style="width: 100%;">Đăng nhập</button>
            <div style="margin-top: 15px; text-align: center;">
                <span>Chưa có tài khoản?</span>
                <a href="{{ route('admin.register') }}" style="color: #007bff; text-decoration: none;">Đăng ký ngay</a>
            </div>
        </form>
    </div>
</body>
</html>
