<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh mục Điện thoại - GalaxyShop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="front/css/style.css">
</head>
<body>

    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo"><a href=""><img src="/front/img/logo/logo.png" alt="GalaxyShop Logo"></a></h1>
                <div class="search-bar">
                    <input type="text" placeholder="Tìm kiếm sản phẩm...">
                    <button><i class="fa fa-search"></i></button>
                </div>
                <div class="header-icons">
                    <div class="icon-item"><i class="fa fa-user"></i></div>
                    <div class="icon-item">
                        <i class="fa fa-heart"></i>
                        <span class="badge">3</span>
                    </div>
                    <div class="icon-item">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="badge">2</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav class="main-nav">
    <div class="container">
        <ul class="nav-list">
            <li><a href="{{ url('/') }}">Trang Chủ</a></li> {{-- Thêm link trang chủ --}}
            <li><a href="{{ url('/dien-thoai') }}">Điện thoại</a></li>
            <li><a href="{{ url('/laptop') }}">Laptop</a></li>
            <li><a href="{{ url('/tablet') }}">Tablet</a></li>
            <li><a href="{{ url('/am-thanh') }}">Âm thanh</a></li>
            <li><a href="{{ url('/tin-tuc') }}">Tin tức</a></li>
        </ul>
    </div>
</nav>

    <main>
        <div class="container" style="padding: 40px 0;">
            <h1 class="section-title">Danh mục Tin tức</h1>
            <p style="text-align: center;">Danh sách các sản phẩm tin tức sẽ được hiển thị ở đây.</p>

            <div class="product-grid" style="margin-top: 30px;">
                </div>
        </div>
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

</body>
</html>
