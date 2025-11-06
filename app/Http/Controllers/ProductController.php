<?php

namespace App\Http\Controllers;

use App\Models\Product; // Quan trọng: Thêm dòng này
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Lấy tất cả sản phẩm và hiển thị trang danh sách.
     */
    public function index()
    {
        $products = $this->productRepository->all();

        // Gửi biến $products đến view 'front.products.index'
        return view('front.products.index', compact('products'));
    }

    /**
     * Nhận một sản phẩm từ route và hiển thị trang chi tiết.
     * Laravel tự động tìm Product từ {product} trong URL.
     */
    public function show($id)
{
    $product = \App\Models\Product::findOrFail($id); // Tự tìm sản phẩm
    return view('front.products.show', compact('product'));
}
}
