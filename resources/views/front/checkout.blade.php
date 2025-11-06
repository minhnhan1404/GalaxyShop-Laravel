@extends('front.layouts.master')

@section('content')

<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; text-align: center;">Thanh toán đơn hàng</h1>

    {{-- ================================================ --}}
    {{-- ĐÃ THÊM: KHỐI HIỂN THỊ LỖI VALIDATION --}}
    {{-- ================================================ --}}
    @if ($errors->any())
        <div style="background: #fff0f0; border: 1px solid #ffcccc; color: #cc0000; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <h4 style="margin-top: 0; margin-bottom: 10px; font-size: 18px;">Có lỗi xảy ra, vui lòng kiểm tra lại:</h4>
            <ul style="list-style: disc; padding-left: 20px; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- ================================================ --}}


    {{-- Kiểm tra xem giỏ hàng có rỗng không --}}
    @if (empty($cart))
        <div style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 8px;">
            <p style="font-size: 18px; margin-bottom: 20px;">Giỏ hàng của bạn đang rỗng.</p>
            <p>Vui lòng thêm sản phẩm trước khi thanh toán.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 10px 20px; margin-top: 20px; background: var(--primary-color); color: white;">Quay về Trang chủ</a>
        </div>
    @else

        {{-- Nếu giỏ hàng không rỗng, hiển thị form --}}
        <div class="checkout-container" style="display: flex; flex-wrap: wrap; gap: 30px;">

            {{-- ========================================== --}}
            {{-- CỘT BÊN TRÁI: THÔNG TIN GIAO HÀNG --}}
            {{-- ========================================== --}}
            <div class="checkout-form" style="flex: 2; min-width: 300px; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid var(--border-color);">
                <h3>Thông tin giao hàng</h3>

                {{-- ĐÃ SỬA 1: Sửa action của form --}}
                <form action="{{ route('order.place') }}" method="POST" style="margin-top: 20px;">
                    @csrf

                    {{-- Lấy thông tin người dùng nếu đã đăng nhập --}}
                    @auth
                        <div style="margin-bottom: 15px;">
                            <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600;">Họ và Tên</label>
                            {{-- ĐÃ SỬA 2: Thêm old() để giữ lại dữ liệu --}}
                            <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="email" style="display: block; margin-bottom: 5px; font-weight: 600;">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="phone" style="display: block; margin-bottom: 5px; font-weight: 600;">Số điện thoại</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone_number ?? '') }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="address" style="display: block; margin-bottom: 5px; font-weight: 600;">Địa chỉ nhận hàng</label>
                            <textarea id="address" name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>{{ old('address', Auth::user()->address ?? '') }}</textarea>
                        </div>
                    @else
                        {{-- Nếu là khách (guest) --}}
                        <div style="margin-bottom: 15px;">
                            <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600;">Họ và Tên</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="email" style="display: block; margin-bottom: 5px; font-weight: 600;">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="phone" style="display: block; margin-bottom: 5px; font-weight: 600;">Số điện thoại</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label for="address" style="display: block; margin-bottom: 5px; font-weight: 600;">Địa chỉ nhận hàng</label>
                            <textarea id="address" name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;" required>{{ old('address') }}</textarea>
                        </div>
                    @endauth

                    <div style="margin-bottom: 15px;">
                        <label for="note" style="display: block; margin-bottom: 5px; font-weight: 600;">Ghi chú (Tùy chọn)</label>
                        <textarea id="note" name="note" rows="2" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px;">{{ old('note') }}</textarea>
                    </div>

                    <h4 style="margin-top: 20px; margin-bottom: 10px;">Phương thức thanh toán</h4>
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 5px;">
                        <input type="radio" id="cod" name="payment_method" value="cod" checked>
                        <label for="cod">Thanh toán khi nhận hàng (COD)</label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="padding: 15px 30px; font-size: 18px; width: 100%; background-color: var(--secondary-color); color: white; margin-top: 20px; border: none;">Hoàn tất đặt hàng</button>
                </form>
            </div>

            {{-- ========================================== --}}
            {{-- CỘT BÊN PHẢI: TÓM TẮT ĐƠN HÀNG --}}
            {{-- ========================================== --}}
            <div class="checkout-summary" style="flex: 1; min-width: 300px; background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px solid #eee; height: fit-content;">
                <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">Đơn hàng của bạn</h3>

                @php $totalPrice = 0; @endphp

                @foreach ($cart as $id => $details)
                    @php $totalPrice += $details['price'] * $details['quantity']; @endphp
                    <div style="display: flex; align-items: center; gap: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee; margin-bottom: 15px;">
                        <div style="position: relative;">
                            <img src="{{ $details['image'] ? asset('storage/' . $details['image']) : asset('front/img/default-product.png') }}" alt="{{ $details['name'] }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                            <span style="position: absolute; top: -10px; right: -10px; background-color: var(--secondary-color); color: white; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">
                                {{ $details['quantity'] }}
                            </span>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $details['name'] }}</div>
                        </div>
                        <div style="font-weight: 600; font-size: 15px;">{{ number_format($details['price'] * $details['quantity']) }}₫</div>
                    </div>
                @endforeach

                <div style="padding-top: 10px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 16px;">
                        <span>Tạm tính:</span>
                        <span>{{ number_format($totalPrice) }}₫</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 16px;">
                        <span>Phí vận chuyển:</span>
                        <span>0₫</span> {{-- (Tạm thời) --}}
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 20px; font-weight: 700; color: var(--secondary-color); border-top: 2px solid #ddd; padding-top: 15px;">
                        <span>TỔNG CỘNG:</span>
                        <span>{{ number_format($totalPrice) }}₫</span>
                    </div>
                </div>
            </div>
        </div>

    @endif

</div>

@endsection
