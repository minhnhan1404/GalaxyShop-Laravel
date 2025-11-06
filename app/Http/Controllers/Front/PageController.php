<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product; // Thêm dòng này để sử dụng Model Product
use App\Models\Category; // Thêm dòng này nếu muốn tìm theo slug
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Hiển thị trang chủ với sản phẩm nổi bật.
     */
    public function home()
    {
        // Lấy 8 sản phẩm mới nhất làm sản phẩm nổi bật
        $featuredProducts = Product::latest()->take(8)->get();

        // Gửi biến $featuredProducts ra view 'front.index'
        return view('front.index', compact('featuredProducts'));
    }

    /**
     * Hiển thị trang danh mục Điện thoại.
     */
    public function dienThoai()
    {
        // === Cách 1: Tìm theo ID (Giả sử ID là 1) ===
        $categoryId = 1; // Nhớ kiểm tra lại ID trong database
        $phoneProducts = Product::where('category_id', $categoryId)->latest()->get();

        /* === Cách 2: Tìm theo slug (Tốt hơn) ===
        $category = Category::where('slug', 'dien-thoai')->first();
        if ($category) {
            $phoneProducts = $category->products()->latest()->get();
        } else {
            $phoneProducts = collect(); // Trả về collection rỗng nếu không tìm thấy danh mục
        }
        */

        // Gửi biến $phoneProducts ra view 'front.dienthoai'
        return view('front.dienthoai', compact('phoneProducts'));
    }

    /**
     * Hiển thị trang danh mục Laptop (Tương tự Điện thoại).
     */
    public function laptop()
    {
        // Lấy sản phẩm Laptop (ví dụ category_id = 2)
        $laptopProducts = Product::where('category_id', 2)->latest()->get();
        return view('front.laptop', compact('laptopProducts'));
    }

    /**
     * Hiển thị trang danh mục Tablet.
     */
    public function tablet()
    {
        // Lấy sản phẩm Tablet (ví dụ category_id = 3)
        $tabletProducts = Product::where('category_id', 3)->latest()->get();
        return view('front.tablet', compact('tabletProducts'));
    }

    /**
     * Hiển thị trang danh mục Âm thanh.
     */
    public function amThanh()
    {
        // Lấy sản phẩm Âm thanh (ví dụ category_id = 4)
        $audioProducts = Product::where('category_id', 4)->latest()->get();
        return view('front.amthanh', compact('audioProducts'));
    }

    /**
     * Hiển thị trang Tin tức.
     */
    public function tinTuc()
    {
        // Logic lấy bài viết tin tức sẽ ở đây sau
        return view('front.tintuc');
    }
}
