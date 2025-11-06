@extends('front.layouts.master')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 class="section-title">Tất Cả Sản Phẩm</h1>

    @if($products->isNotEmpty())
        <div class="product-grid">
            @foreach ($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        <a href="{{ route('products.show', $product->id) }}">

                            {{-- === SỬA LẠI ĐƯỜNG DẪN ẢNH === --}}
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                {{-- Ảnh mặc định nếu sản phẩm không có ảnh --}}
                                <img src="{{ asset('front/img/default-product.png') }}" alt="{{ $product->name }}">
                            @endif
                            {{-- === KẾT THÚC SỬA === --}}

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

                        {{-- === THÊM LẠI NÚT GIỎ HÀNG === --}}
                        <button class="btn btn-primary" style="width: 100%;">Thêm vào giỏ</button>
                        {{-- === KẾT THÚC THÊM === --}}

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p style="text-align: center;">Không có sản phẩm nào.</p>
    @endif
</div>
@endsection
