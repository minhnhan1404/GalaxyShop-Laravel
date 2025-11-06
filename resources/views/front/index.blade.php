@extends('front.layouts.master')

@section('content')

    {{-- Phần nội dung riêng của trang chủ bắt đầu từ đây --}}
    <section class="banner-slider" style="background-color: var(--grey-color); height: 400px; display: flex; align-items: center; justify-content: center; margin-bottom: 40px;">
        <div class="container">
            {{-- <h2></h2> --}}
            <p>Nơi đây sẽ là Slider/Carousel Banner - cần JavaScript để hoạt động</p>
        </div>
    </section>

    <section class="featured-products" style="margin-bottom: 40px;">
        <div class="container">
            <h2 class="section-title">Sản Phẩm Nổi Bật</h2>

            {{-- === BẮT ĐẦU SỬA: Hiển thị sản phẩm động === --}}
            <div class="product-grid">
                {{-- Dùng @forelse để lặp qua sản phẩm và xử lý trường hợp rỗng --}}
                @forelse($featuredProducts as $product)
                    <div class="product-card">
                        <div class="product-image">
                            {{-- Link đến trang chi tiết sản phẩm --}}
                            <a href="{{ route('products.show', $product->id) }}">
                                {{-- Hiển thị ảnh sản phẩm từ storage --}}
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    {{-- Hoặc ảnh mặc định nếu không có --}}
                                    <img src="{{ asset('path/to/default-product-image.png') }}" alt="{{ $product->name }}">
                                    {{-- Nhớ thay 'path/to/default-product-image.png' --}}
                                @endif
                            </a>
                        </div>
                        <div class="product-info">
                            {{-- Hiển thị tên sản phẩm --}}
                            <h3 class="product-name">
                                <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                            </h3>
                            {{-- Hiển thị đánh giá (nếu có) --}}
                            {{-- <div class="product-rating"> ... </div> --}}

                            {{-- Hiển thị giá --}}
                            <div class="product-price">
                                <span class="price-new">{{ number_format($product->price) }}₫</span>
                                @if($product->old_price)
                                    <span class="price-old">{{ number_format($product->old_price) }}₫</span>
                                @endif
                            </div>
                            {{-- Nút Thêm vào giỏ (chức năng sẽ làm sau) --}}
                            <button class="btn btn-primary btn-add-to-cart"
                                    data-product-id="{{ $product->id }}"
                                    style="width: 100%;">
                                Thêm vào giỏ
                            </button>
                        </div>
                    </div>
                @empty
                    {{-- Hiển thị nếu không có sản phẩm nào --}}
                    <p style="text-align: center; grid-column: 1 / -1;">Chưa có sản phẩm nổi bật nào.</p>
                @endforelse
            </div>
            {{-- === KẾT THÚC SỬA === --}}
        </div>
    </section>

    {{-- Phần Khuyến mãi (giữ nguyên hoặc sửa tương tự) --}}
    <section class="promo-products" style="background-color: var(--grey-color); padding: 40px 0;">
        <div class="container">
            <h2 class="section-title">Khuyến Mãi Sốc</h2>
            <div class="product-grid">
                {{-- Code hiển thị sản phẩm khuyến mãi sẽ ở đây --}}
            </div>
        </div>
    </section>

@endsection
