@extends('admin.layouts.master')

@section('content')
    <div class="head-title">
        <div class="left">
            <h1>Thêm Sản phẩm mới</h1>
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a href="{{ route('admin.products.index') }}">Sản phẩm</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Thêm mới</a></li>
            </ul>
        </div>
    </div>

    {{-- Hiển thị lỗi validation nếu có --}}
    @if ($errors->any())
        <div style="margin-bottom: 20px; background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;">
            <strong>Oops! Có lỗi xảy ra:</strong>
            <ul style="list-style-position: inside; margin-top: 5px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-data">
        <div class="order">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="{{ old('name') }}" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Giá</label>
                    <input type="number" name="price" value="{{ old('price') }}" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Số lượng</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Danh mục</label>
                    <select name="category_id" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Thương hiệu</label>
                    <select name="brand_id" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                        <option value="">-- Chọn thương hiệu --</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Mô tả</label>
                    <textarea name="description" rows="5" style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">{{ old('description') }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Ảnh sản phẩm</label>
                    <input type="file" name="image">
                </div>

                <button type="submit" class="btn-save">
                    <i class='bx bxs-save'></i>
                    <span>Lưu sản phẩm</span>
                </button>
            </form>
        </div>
    </div>
@endsection
