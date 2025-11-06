@extends('admin.layouts.master')

@section('content')
    <div class="head-title">
        <div class="left">
            <h1>Chỉnh sửa Sản phẩm</h1>
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a href="{{ route('admin.products.index') }}">Sản phẩm</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Chỉnh sửa</a></li>
            </ul>
        </div>
    </div>
    @if ($errors->any())
    <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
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
            {{-- Form sẽ gửi request đến route update với phương thức PUT --}}
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') {{-- Bắt buộc phải có cho việc update --}}

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Giá</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Danh mục</label>
                    <select name="category_id" class="form-control" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @if($product->category_id == $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Thương hiệu</label>
                    <select name="brand_id" class="form-control" required style="width:100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" @if($product->brand_id == $brand->id) selected @endif>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Ảnh sản phẩm hiện tại</label>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="100">
                    @else
                        <p>Chưa có ảnh</p>
                    @endif
                    <br>
                    <label>Tải ảnh mới (bỏ trống nếu không muốn thay đổi)</label>
                    <input type="file" name="image" class="form-control-file">
                </div>

                <button type="submit" class="btn41-43 btn-43">
                                Lưu Thay Đổi
                            </button>
            </form>
        </div>
    </div>
@endsection
