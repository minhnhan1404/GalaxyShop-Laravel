<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản</title>
    <link rel="stylesheet" href="{{ asset('front/css/auth.css') }}">
</head>
<body>

    <div class="auth-container">
        <h1>Tạo tài khoản</h1>

        {{-- Hiển thị lỗi nếu có --}}
        @if ($errors->any())
            <div style="margin-bottom: 20px; background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;">
                <strong>Oops! Có lỗi xảy ra:</strong>
                <ul style="list-style-position: inside; margin-top: 5px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Họ và tên</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>
            <button type="submit" class="btn">Đăng ký</button>
        </form>

        <div class="auth-switch">
            Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </div>

</body>
</html>
