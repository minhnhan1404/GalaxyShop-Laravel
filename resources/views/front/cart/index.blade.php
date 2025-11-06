@extends('front.layouts.master')

@section('content')

<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 20px;">Giỏ hàng của bạn</h1>

    {{-- Thêm ID "cart-container" để JS có thể ẩn/hiện --}}
    <div id="cart-container">
        @if (empty($cart))
            {{-- Nếu giỏ hàng rỗng --}}
            <p>Chưa có sản phẩm nào trong giỏ hàng.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="background: var(--primary-color); color: white; text-decoration: none;">Tiếp tục mua sắm</a>

        @else
            {{-- Nếu giỏ hàng có sản phẩm --}}
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="padding: 10px; text-align: left;">Sản phẩm</th>
                        <th style="padding: 10px; text-align: left;">Hình ảnh</th>
                        <th style="padding: 10px;">Giá</th>
                        <th style="padding: 10px;">Số lượng</th>
                        <th style="padding: 10px;">Tổng</th>
                        <th style="padding: 10px;">Xóa</th>
                    </tr>
                </thead>
                <tbody id="cart-table-body">
                    @php $totalPrice = 0; @endphp

                    @foreach ($cart as $id => $details)
                        @php $totalPrice += $details['price'] * $details['quantity']; @endphp

                        {{-- Thêm ID cho mỗi dòng sản phẩm --}}
                        <tr style="border-bottom: 1px solid #eee;" id="product-row-{{ $id }}">
                            <td style="padding: 10px;">{{ $details['name'] }}</td>
                            <td style="padding: 10px;">
                                @if($details['image'])
                                    <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" style="width: 70px; height: 70px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('front/img/default-product.png') }}" alt="{{ $details['name'] }}" style="width: 70px;">
                                @endif
                            </td>
                            <td style="padding: 10px;">{{ number_format($details['price']) }}₫</td>
                           
                            {{-- =================================== --}}
                            {{-- SỬA LẠI Ô SỐ LƯỢNG --}}
                            {{-- =================================== --}}
                            <td style="padding: 10px; text-align: center;">
                                <input type="number"
                                       class="cart-quantity-input"
                                       data-product-id="{{ $id }}"
                                       value="{{ $details['quantity'] }}"
                                       min="1"
                                       style="width: 60px; text-align: center; padding: 5px; border: 1px solid #ddd; border-radius: 5px;">
                            </td>

                            {{-- Thêm ID cho ô Thành tiền --}}
                            <td style="padding: 10px;" id="item-total-{{ $id }}">{{ number_format($details['price'] * $details['quantity']) }}₫</td>
                           
                            {{-- =================================== --}}
                            {{-- SỬA LẠI NÚT XÓA --}}
                            {{-- =================================== --}}
                            <td style="padding: 10px; text-align: center;">
                                <button class="btn-remove-cart" data-product-id="{{ $id }}" style="color: red; background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Thêm ID cho phần tổng tiền --}}
            <div style="margin-top: 30px; text-align: right;" id="cart-summary">
                <h3>Tổng cộng: <span style="color: var(--secondary-color);" id="cart-total-price">{{ number_format($totalPrice) }}₫</span></h3>
                <a href="{{ route('checkout') }}" class="btn btn-primary" style="margin-top: 15px; padding: 15px 30px; font-size: 18px; background: var(--primary-color); color: white; border: none; text-decoration: none;">Tiến hành thanh toán</a>
            </div>
        @endif
    </div>

    {{-- Tin nhắn hiển thị khi giỏ hàng rỗng (sau khi xóa hết) --}}
    <div id="cart-empty-message" style="display: none; text-align: center;">
        <p>Chưa có sản phẩm nào trong giỏ hàng.</p>
        <a href="{{ route('home') }}" class="btn btn-primary" style="background: var(--primary-color); color: white; text-decoration: none;">Tiếp tục mua sắm</a>
    </div>
</div>


{{-- ========================================================= --}}
{{-- THÊM JAVASCRIPT ĐỂ XỬ LÝ NÚT BẤM (QUAN TRỌNG) --}}
{{-- ========================================================= --}}
@push('scripts')
<script>
    // Đợi cho tất cả trang web tải xong
    document.addEventListener('DOMContentLoaded', () => {

        // 1. Lấy CSRF token (nếu file main.js chưa làm)
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        /**
         * HÀM 1: XỬ LÝ NÚT XÓA (click)
         */
        document.querySelectorAll('.btn-remove-cart').forEach(button => {
            button.addEventListener('click', async (event) => {
                event.preventDefault();

                if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
                    return; // Nếu người dùng bấm "Hủy" thì không làm gì cả
                }

                const productId = event.currentTarget.dataset.productId;
                const url = `/cart/remove/${productId}`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                    });

                    if (!response.ok) throw new Error('Mạng có vấn đề.');

                    const data = await response.json(); // Nhận dữ liệu JSON từ CartController

                    // Cập nhật icon "bong bóng" trên header
                    updateCartCountHeader(data.totalQuantity);

                    // Xóa dòng sản phẩm khỏi bảng
                    const row = document.querySelector(`#product-row-${productId}`);
                    if (row) {
                        row.style.transition = 'opacity 0.3s ease';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 300); // Xóa sau 0.3 giây
                    }

                    // Cập nhật tổng tiền
                    if (data.cartEmpty) {
                        // Nếu giỏ hàng rỗng, ẩn bảng và hiển thị thông báo
                        document.querySelector('#cart-container').style.display = 'none';
                        document.querySelector('#cart-empty-message').style.display = 'block';
                    } else {
                        // Nếu giỏ hàng vẫn còn, chỉ cập nhật tổng tiền
                        document.querySelector('#cart-total-price').textContent = data.totalPriceFormatted;
                    }

                } catch (error) {
                    console.error('Lỗi khi xóa sản phẩm:', error);
                    alert('Có lỗi xảy ra, không thể xóa sản phẩm.');
                }
            });
        });

        /**
         * HÀM 2: XỬ LÝ CẬP NHẬT SỐ LƯỢNG (change)
         */
        document.querySelectorAll('.cart-quantity-input').forEach(input => {
            input.addEventListener('change', async (event) => { // 'change' xảy ra khi gõ xong hoặc bấm +/-
                const productId = event.currentTarget.dataset.productId;
                const quantity = event.currentTarget.value;
                const url = `/cart/update/${productId}`;

                if (quantity < 1) { // Ngăn số lượng < 1
                    event.currentTarget.value = 1;
                    return;
                }

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ quantity: quantity }) // Gửi số lượng mới
                    });

                    if (!response.ok) throw new Error('Mạng có vấn đề.');

                    const data = await response.json(); // Nhận JSON từ CartController

                    // Cập nhật icon "bong bóng" header
                    updateCartCountHeader(data.totalQuantity);

                    // Cập nhật tổng tiền của riêng món hàng này
                    document.querySelector(`#item-total-${productId}`).textContent = data.itemTotalPriceFormatted;

                    // Cập nhật tổng tiền của toàn giỏ hàng
                    document.querySelector('#cart-total-price').textContent = data.totalPriceFormatted;

                } catch (error) {
                    console.error('Lỗi khi cập nhật số lượng:', error);
                    alert('Có lỗi xảy ra, không thể cập nhật.');
                }
            });
        });

        /**
         * HÀM 3: HÀM CẬP NHẬT ICON HEADER (dùng chung)
         */
        function updateCartCountHeader(newQuantity) {
            const cartCountElement = document.querySelector('#cart-item-count');
            if (cartCountElement) {
                cartCountElement.textContent = newQuantity;
                if (newQuantity > 0) {
                    cartCountElement.style.display = 'flex'; // Hiện
                } else {
                    cartCountElement.style.display = 'none'; // Ẩn
                }
            }

            // Cập nhật cho cả file main.js (nếu nó có hàm)
            if (typeof updateCartCount === 'function') {
                updateCartCount(newQuantity);
            }
        }
    });
</script>
@endpush

@endsection
