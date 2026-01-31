@extends('front.layouts.master')

@section('content')

{{-- TÍNH TỔNG TIỀN NGAY ĐẦU FILE --}}
@php
    $totalPrice = 0;
    if (!empty($cart)) {
        foreach ($cart as $details) {
            $totalPrice += $details['price'] * $details['quantity'];
        }
    }
@endphp


<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; text-align: center;">Thanh toán đơn hàng</h1>

    {{-- KHỐI HIỂN THỊ LỖI VALIDATION --}}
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
    {{-- END Validation Errors --}}


    @if (empty($cart))
        <div style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 8px;">
            <p style="font-size: 18px; margin-bottom: 20px;">Giỏ hàng của bạn đang rỗng.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 10px 20px; margin-top: 20px; background: var(--primary-color); color: white;">Quay về Trang chủ</a>
        </div>
    @else

        <div class="checkout-container" style="display: flex; flex-wrap: wrap; gap: 30px;">

            {{-- ========================================== --}}
            {{-- CỘT BÊN TRÁI: THÔNG TIN GIAO HÀNG --}}
            {{-- ========================================== --}}
            <div class="checkout-form" style="flex: 2; min-width: 300px; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid var(--border-color);">
                <h3>Thông tin giao hàng</h3>

                {{-- FORM CHÍNH: KHÔNG CÓ ACTION, CHỈ THU THẬP DỮ LIỆU --}}
                <form action="#" method="POST" id="checkout-form" style="margin-top: 20px;">
                    @csrf

                    {{-- CODE INPUTS: Giữ nguyên tất cả các input (name, email, phone, address, note) --}}
                    @auth
                        <div style="margin-bottom: 15px;">
                            <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600;">Họ và Tên</label>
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
                </form>
                {{-- KẾT THÚC FORM THU THẬP DỮ LIỆU --}}


                {{-- PHƯƠNG THỨC THANH TOÁN (OUTSIDE FORM) --}}
                <h4 style="margin-top: 20px; margin-bottom: 10px;">Phương thức thanh toán</h4>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 5px;">
                    <input type="radio" id="cod" name="payment_method_group" value="cod" checked>
                    <label for="cod">Thanh toán khi nhận hàng (COD)</label>
                </div>
                <div style="margin-top: 10px; background: #e9f5ff; padding: 15px; border-radius: 5px;">
                    <input type="radio" id="paypal" name="payment_method_group" value="paypal">
                    <label for="paypal">Thanh toán bằng PayPal</label>
                </div>

                {{-- CONTAINER NÚT PAYPAL SẼ HIỆN Ở ĐÂY --}}
                <div id="paypal-button-container" style="margin-top: 20px; display: none;"></div>

                {{-- NÚT HOÀN TẤT ĐẶT HÀNG (Dùng cho COD) --}}
                <button type="submit" id="cod-submit-button" class="btn btn-primary" style="padding: 15px 30px; font-size: 18px; width: 100%; background-color: var(--secondary-color); color: white; margin-top: 20px; border: none;">Hoàn tất đặt hàng</button>

            </div>

            {{-- ========================================== --}}
            {{-- CỘT BÊN PHẢI: TÓM TẮT ĐƠN HÀNG --}}
            {{-- ========================================== --}}
            <div class="checkout-summary" style="flex: 1; min-width: 300px; background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px solid #eee; height: fit-content;">
                <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">Đơn hàng của bạn</h3>

                @foreach ($cart as $id => $details)
                    <div style="display: flex; align-items: center; gap: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee; margin-bottom: 15px;">
                        <div style="position: relative;">
                            <img src="{{ $details['image'] ? asset('storage/' . $details['image']) : asset('front/img/default-product.png') }}" alt="{{ $details['name'] }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid var(--border-color);">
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
                    <div style="display: flex; justify-content: space-between; font-size: 20px; font-weight: 700; color: var(--secondary-color); border-top: 2px solid var(--border-color); padding-top: 15px;">
                        <span>TỔNG CỘNG:</span>
                        <span>{{ number_format($totalPrice) }}₫</span>
                    </div>
                </div>
            </div>
        </div>

    @endif

</div>

@push('scripts')
<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency={{ env('PAYPAL_CURRENCY') }}"></script>
<script>
    // Hàm gửi form COD bằng JavaScript (AJAX)
    async function submitCOD() {
        const checkoutForm = document.getElementById('checkout-form');

        // 1. Kiểm tra validation HTML5
        if (!checkoutForm.checkValidity()) {
            checkoutForm.reportValidity();
            return;
        }

        // 2. Thu thập dữ liệu
        const formData = new FormData(checkoutForm);
        formData.append('payment_method', 'cod');

        // 3. Gửi AJAX (giống như PayPal.capture)
        try {
            const response = await fetch('{{ route("order.place") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                if (data.status === 'COMPLETED') {
                    window.location.href = '{{ route("home") }}?success=Đặt hàng thành công! Đơn hàng sẽ được xử lý sớm.';
                } else if (data.message) {
                    alert(data.message); // Hiển thị thông báo lỗi từ Controller (nếu có)
                }
            } else {
                 // Xử lý lỗi validation từ Laravel nếu không phải 200 OK
                 const errorData = await response.json();
                 let errorMessage = 'Lỗi không xác định khi đặt hàng.';
                 if (errorData.message && errorData.errors) {
                    // Xử lý và hiển thị lỗi validation dưới dạng list
                    const validationErrors = Object.values(errorData.errors).flat().join('\\n');
                    errorMessage = `Lỗi Validation: \\n${validationErrors}`;
                 } else if (errorData.message) {
                     errorMessage = errorData.message;
                 }
                 alert(errorMessage);
            }
        } catch (error) {
            console.error('Lỗi đặt hàng COD:', error);
            alert('Lỗi: Không thể gửi đơn hàng COD.');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const codButton = document.getElementById('cod-submit-button');
        const paypalContainer = document.getElementById('paypal-button-container');
        const checkoutForm = document.getElementById('checkout-form');

        // Lấy tổng tiền VND
        const totalAmountVND = {{ $totalPrice }};
        const totalAmountUSD = (totalAmountVND / 24000).toFixed(2);

        // Ẩn/Hiện nút dựa trên phương thức thanh toán được chọn
        function togglePaymentButtons() {
            // Lấy giá trị từ radio button nằm ngoài form
            const paymentMethod = document.querySelector('input[name="payment_method_group"]:checked').value;

            if (paymentMethod === 'paypal') {
                codButton.style.display = 'none';
                paypalContainer.style.display = 'block';
            } else {
                codButton.style.display = 'block';
                paypalContainer.style.display = 'none';
            }
        }

        // Lắng nghe sự kiện thay đổi phương thức thanh toán
        document.querySelectorAll('input[name="payment_method_group"]').forEach(radio => {
            radio.addEventListener('change', togglePaymentButtons);
        });

        // Khởi tạo trạng thái ban đầu
        togglePaymentButtons();

        // === LOGIC TÍCH HỢP PAYPAL ===
        paypal.Buttons({
            style: {
                layout: 'horizontal',
                label: 'paypal'
            },

            // 1. Gửi yêu cầu tạo đơn hàng (Server-side)
            createOrder: function(data, actions) {
                // Kiểm tra validation HTML5 trước khi gọi API
                if (!checkoutForm.checkValidity()) {
                    checkoutForm.reportValidity();
                    return false;
                }

                const formData = new FormData(checkoutForm);
                const formDataJson = {};
                formData.forEach((value, key) => formDataJson[key] = value);

                // Gửi AJAX request đến Laravel để tạo đơn hàng PayPal
                return fetch('{{ route("paypal.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        formData: formDataJson,
                        totalAmountVND: totalAmountVND
                    })
                })
                .then(response => {
                    if (response.status === 422) { // Lỗi Validation từ Controller
                        response.json().then(errorData => {
                             const validationErrors = Object.values(errorData.errors).flat().join('\\n');
                             alert(`Lỗi Validation: \\n${validationErrors}`);
                        });
                        return false;
                    }
                    if (!response.ok) {
                        return response.json().then(errorData => {
                            throw new Error(errorData.message || 'Lỗi API');
                        });
                    }
                    return response.json();
                })
                .then(order => {
                    if (order.id) {
                        return order.id; // Trả về ID PayPal Order
                    }
                    throw new Error(order.message || 'Lỗi tạo đơn hàng');
                })
                .catch(error => {
                    console.error('Lỗi tạo đơn hàng:', error);
                    return false; // Ngăn không cho PayPal tiếp tục
                });
            },

            // 2. Xử lý sau khi thanh toán thành công (Server-side)
            onApprove: function(data, actions) {
                // Gửi ID giao dịch thành công đến Laravel để xác nhận và lưu CSDL
                return fetch('{{ route("paypal.capture") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        orderID: data.orderID,
                        totalAmountVND: totalAmountVND,
                        formData: Object.fromEntries(new FormData(checkoutForm)) // Lấy lại dữ liệu form
                    })
                })
                .then(response => response.json())
                .then(captureData => {
                    if (captureData.status === 'COMPLETED') {
                        // Hiện thông báo và chuyển hướng
                        window.location.href = '{{ route("home") }}?success=Đã đặt hàng thành công qua PayPal!';
                    } else {
                        alert('Thanh toán thất bại: ' + captureData.status);
                    }
                })
                .catch(error => {
                    console.error('Lỗi xác nhận thanh toán:', error);
                    alert('Lỗi: Không thể xác nhận giao dịch. Vui lòng kiểm tra lại đơn hàng.');
                });
            },

            // 3. Xử lý khi người dùng hủy bỏ
            onCancel: function(data) {
                alert('Giao dịch đã bị hủy.');
            }
        }).render('#paypal-button-container');
    });
</script>
@endpush
@endsection
