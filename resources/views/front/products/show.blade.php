@extends('front.layouts.master')

@section('content')
<div class="container" style="padding: 40px 0;">

    {{-- Breadcrumb (bạn có thể làm động sau) --}}
    <div style="margin-bottom: 15px;">
        <a href="/">Trang chủ</a> > <a href="#">Điện thoại</a> > <strong>{{ $product->name }}</strong>
    </div>

    <div class="pdp-container">

        {{-- PHẦN THÔNG TIN CHÍNH (CỘT TRÁI + GIỮA) --}}
        <div class="pdp-main">
            {{-- 1. CỘT ẢNH --}}
            <div class="pdp-gallery">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('front/img/default-product.png') }}" alt="{{ $product->name }}">
                @endif
                {{-- (Sau này bạn có thể thêm nhiều ảnh thumbnail ở đây) --}}
            </div>

            {{-- 2. CỘT THÔNG TIN --}}
            <div class="pdp-info">
                <h1 class="product-title">{{ $product->name }}</h1>
                {{-- (Thêm đánh giá sao ở đây nếu có) --}}

                <div class="price-box">
                    <span class="price-new">{{ number_format($product->price) }}₫</span>
                    @if($product->old_price)
                        <span class="price-old">{{ number_format($product->old_price) }}₫</span>
                    @endif
                </div>

                {{-- (Phần này cần logic từ controller để hoạt động) --}}

                <div class="action-buttons">
                    <button class="btn-buy-now" data-product-id="{{ $product->id }}">MUA NGAY</button>
                        <button class="btn-add-to-cart" data-product-id="{{ $product->id }}">Thêm vào giỏ hàng</button>
                </div>
            </div>
        </div>

        {{-- PHẦN SIDEBAR (CỘT PHẢI) --}}
        <div class="pdp-sidebar">
            <h3><i class="fa fa-gift"></i> Khuyến mãi hấp dẫn</h3>
            <ul class="promo-list">
                <li><span class="icon">1</span><span>Giảm 2% tối đa 300.000đ khi thanh toán qua Kredivo.</span></li>
                <li><span class="icon">2</span><span>Giảm 5% tối đa 200.000đ khi thanh toán qua ZaloPay.</span></li>
                <li><span class="icon">3</span><span>Tặng 1 năm bảo hành, 30 ngày đổi trả.</span></li>
            </ul>
        </div>

        {{-- PHẦN THÔNG SỐ (BÊN DƯỚI) --}}
        <div class="pdp-specs">
            <h2>Thông số kỹ thuật</h2>
            <div class="product-description">
                {{-- Hiển thị mô tả sản phẩm --}}
                {!! nl2br(e($product->description)) !!}
            </div>

            {{-- (Sau này bạn nên lưu thông số kỹ thuật riêng và hiển thị ở đây) --}}
            {{-- <table class="spec-table">
                <tr>
                    <td>Kích thước màn hình</td>
                    <td>6.9 inches</td>
                </tr>
                <tr>
                    <td>Chipset</td>
                    <td>Apple A18 Pro</td>
                </tr>
            </table> --}}
        </div>

    </div>
</div>
@endsection
