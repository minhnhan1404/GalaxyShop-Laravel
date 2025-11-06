<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
   
    {{-- ĐƯỜNG DẪN CSS ĐÚNG (TỪ THƯ MỤC ADMIN) --}}
    <link rel="stylesheet" href="{{ asset('style.css') }}">
   
    <title>Admin GalaxyShop</title>
</head>
<body>
    <section id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <i class='bx bxs-smile'></i>
            <span class="text">Admin GalaxyShop</span>
        </a>
        <ul class="side-menu top">
            <li class="{{ Request::is('admin') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class='bx bxs-dashboard' ></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/products*') ? 'active' : '' }}">
                <a href="{{ route('admin.products.index') }}">
                    <i class='bx bxs-shopping-bag-alt' ></i>
                    <span class="text">Sản phẩm</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/orders*') ? 'active' : '' }}">
                <a href="{{ route('admin.orders.index') }}">
                    <i class='bx bxs-cart-alt'></i>
                    <span class="text">Đơn hàng</span>
                </a>
            </li>
        </ul>
        <ul class="side-menu">
            <li>
                <a href="#">
                    <i class='bx bxs-cog' ></i>
                    <span class="text">Settings</span>
                </a>
            </li>
            <li>
                <a href="{{ route('logout') }}" class="logout"
                   onclick="event.preventDefault(); document.getElementById('logout-form-admin').submit();">
                    <i class='bx bxs-log-out-circle' ></i>
                    <span class="text">Logout</span>
                </a>
                <form id="logout-form-admin" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </section>
   
    <section id="content">
        <nav>
            <i class='bx bx-menu' ></i>
            <a href="#" class="nav-link">Categories</a>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Search...">
                    <button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
                </div>
            </form>
            <input type="checkbox" id="switch-mode" hidden>
            <label for="switch-mode" class="switch-mode"></label>

            {{-- Đã thêm Menu Dropdown User mới --}}
            <div class="profile-dropdown">
            <a href="#" class="profile" style="font-size: 24px;">
                <i class='bx bxs-user-circle'></i>
            </a>
            <div class="dropdown-menu">
                @auth
                    <div class="user-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </div>
                    <hr>  {{-- ĐÃ THÊM LẠI GẠCH NGANG DƯỚI USER INFO --}}
                @endauth
                <a href="{{ route('home') }}" target="_blank">
                    <i class='bx bxs-home'></i>
                    <span class="text">Xem Trang chủ</span>
                </a>
                <a href="{{ route('profile.edit') }}">
                    <i class='bx bxs-user-detail'></i>
                    <span class="text">Thông tin cá nhân</span>
                </a>
                <a href="{{ route('logout') }}" class="logout"
                   onclick="event.preventDefault(); document.getElementById('logout-form-admin-nav').submit();">
                    <i class='bx bxs-log-out-circle' ></i>
                    <span class="text">Đăng xuất</span>
                </a>
                <form id="logout-form-admin-nav" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
        </nav>
       
        <main>
            <div style="margin: 0 24px;">
                @if(session('success'))
                    <div class="alert alert-success" style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                     <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            @yield('content')
        </main>
        </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('script.js') }}"></script>
</body>
</html>
