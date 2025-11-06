<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
</head>
<body>

    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo"><a href="/"><img src="{{ asset('front/img/logo/logo.png') }}" alt="GalaxyShop Logo"></a></h1>
                <div class="search-bar">
                    <input type="text" placeholder="Tìm kiếm sản phẩm...">
                    <button><i class="fa fa-search"></i></button>
                </div>

                <div class="header-icons">
                    <div class="icon-item">
                        <i class="fa fa-heart"></i>
                        <span class="badge">3</span>
                    </div>

                    <a href="{{ route('cart.index') }}" class="icon-item">
                        <i class="fa fa-shopping-cart"></i>
                       <span class="badge" id="cart-item-count">{{ session('cart') ? count(session('cart')) : 0 }}</span>
                   </a>

                    {{-- PHẦN ICON USER ĐỘNG --}}
                    <div class="icon-item user-menu">
                        <i class="fa fa-user"></i>

                        <div class="dropdown-menu">
                            @guest
                                {{-- NẾU LÀ KHÁCH --}}
                                <a href="{{ route('login') }}">Đăng nhập</a>
                                <a href="{{ route('register') }}">Đăng ký</a>
                            @endguest

                            @auth
                                {{-- NẾU ĐÃ ĐĂNG NHẬP --}}
                                <div class="user-info">
                                    <strong>{{ Auth::user()->name }}</strong>
                                    <small>{{ Auth::user()->email }}</small>
                                </div>
                                <hr>

                                @if (Auth::user()->role === 'admin')
                                    {{-- NẾU LÀ ADMIN --}}
                                    <a href="{{ route('admin.dashboard') }}" target="_blank">
                                        <i class="fa fa-tachometer-alt"></i> Admin Dashboard
                                    </a>
                                @endif

                                <a href="{{ route('profile.edit') }}"><i class="fa fa-user-circle"></i> Thông tin cá nhân</a>
                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa fa-sign-out-alt"></i> Đăng xuất
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-list">
                <li><a href="{{ url('/dien-thoai') }}">Điện thoại</a></li>
                <li><a href="{{ url('/laptop') }}">Laptop</a></li>
                <li><a href="{{ url('/tablet') }}">Tablet</a></li>
                <li><a href="{{ url('/am-thanh') }}">Âm thanh</a></li>
                <li><a href="{{ url('/tin-tuc') }}">Tin tức</a></li>
            </ul>
        </div>
    </nav>

    <main>
        {{-- ======================================================= --}}
        {{-- ĐÃ THÊM: KHỐI HIỂN THỊ THÔNG BÁO (SUCCESS/ERROR) --}}
        {{-- ======================================================= --}}
        <div class="container" style="padding-top: 20px;">
            @if(session('success'))
                <div style="background: #e6f7ec; border: 1px solid #b7ebc9; color: #0f5132; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 16px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #fff0f0; border: 1px solid #ffcccc; color: #cc0000; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 16px;">
                    {{ session('error') }}
                </div>
            @endif
        </div>
        {{-- ======================================================= --}}


        {{-- Nội dung của các trang con sẽ được hiển thị ở đây --}}
        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="container footer-container">
            <div class="footer-col">
                <h4>Thông tin công ty</h4>
                <ul>
                    <li><a href="#">Giới thiệu</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                    <li><a href="#">Tin tức</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Chính sách</h4>
                <ul>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Chính sách vận chuyển</a></li>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Hướng dẫn mua hàng</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Hỗ trợ khách hàng</h4>
                <p>Hotline: 1800 1234</p>
                <p>Email: support@email.com</p>
                <p>Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM</p>
            </div>
            <div class="footer-col">
                <h4>Kết nối với chúng tôi</h4>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Your Company. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('front/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('front/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('front/js/main.js') }}"></script>

</body>
</html>
