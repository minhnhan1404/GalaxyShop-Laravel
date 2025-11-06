<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/auth.css') }}">
</head>
<body>

    <div class="auth-container">
        <h1>Đăng nhập</h1>
        @if (session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn">Đăng nhập</button>
        </form>

        <div class="auth-switch">
            Chưa có tài khoản? <a href="{{ route('register') }}">Tạo tài khoản</a>
        </div>

        <div class="divider">HOẶC</div>

        <div class="social-login">
            <a href="#" class="btn btn-google"><i class="fab fa-google"></i> Đăng nhập với Google</a>
            <a href="#" class="btn btn-facebook"><i class="fab fa-facebook-f"></i> Đăng nhập với Facebook</a>
        </div>
    </div>

</body>
</html>
