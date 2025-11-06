@extends('front.layouts.master')

@section('content')

<div class="container" style="padding: 40px 0;">

    <h1 class="section-title">Danh mục Tablet</h1>

    {{-- Khối hiển thị sản phẩm --}}
    <div class="product-grid" style="margin-top: 30px;">

        {{-- KIỂM TRA: Đảm bảo biến $tabletProducts tồn tại và có dữ liệu --}}
        @if (!empty($tabletProducts) && $tabletProducts->count() > 0)

            @foreach($tabletProducts as $product)
                {{-- LẶP QUA TỪNG SẢN PHẨM --}}
                <div class="product-card">
                    <div class="product-image">
                        {{-- Link đến trang chi tiết sản phẩm --}}
                        <a href="{{ route('products.show', $product->id) }}">
                            @if($product->image)
                                {{-- Hiển thị ảnh sản phẩm từ storage --}}
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                {{-- Hoặc ảnh mặc định --}}
                                <img src="{{ asset('front/img/default-product.png') }}" alt="{{ $product->name }}">
                            @endif
                        </a>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">
                            <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                        </h3>

                        <div class="product-price">
                            <span class="price-new">{{ number_format($product->price) }}₫</span>
                            @if($product->old_price)
                                <span class="price-old">{{ number_format($product->old_price) }}₫</span>
                            @endif
                        </div>

                        {{-- Nút Thêm vào giỏ (đã sửa ở bước trước) --}}
                        <button class="btn btn-primary btn-add-to-cart"
                                data-product-id="{{ $product->id }}"
                                style="width: 100%;">
                            Thêm vào giỏ
                        </button>
                    </div>
                </div>
            @endforeach

        @else
            {{-- Trường hợp không có sản phẩm nào trong danh mục --}}
            <p style="text-align: center; width: 100%;">Chưa có sản phẩm nào trong danh mục Tablet.</p>
        @endif

    </div>
</div>
@endsection
