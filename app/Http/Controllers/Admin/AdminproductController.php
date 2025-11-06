<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Đảm bảo đã thêm dòng này

class AdminproductController extends Controller
{
    private $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = $this->productRepository->all();
        return view('admin.products.index', compact('products'));
    }

    // Hiển thị form tạo mới sản phẩm
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    // Lưu sản phẩm mới vào DB
    public function store(Request $request)
    {
        // === SỬA LẠI VALIDATION: Bỏ slug khỏi đây ===
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // === KẾT THÚC SỬA ===

        $data = $validatedData; // Dùng dữ liệu đã được validate

        // === THÊM: Tự động tạo slug ===
        $data['slug'] = Str::slug($request->name);
        // Kiểm tra xem slug đã tồn tại chưa, nếu có thì thêm số vào
        $count = Product::where('slug', $data['slug'])->count();
        if ($count > 0) {
            $data['slug'] = $data['slug'] . '-' . ($count + 1);
        }
        // === KẾT THÚC THÊM ===

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $this->productRepository->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được tạo thành công.');
    }

    // Hiển thị form chỉnh sửa sản phẩm
    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    // Cập nhật sản phẩm trong DB
    // Cập nhật sản phẩm trong DB
    public function update(Request $request, Product $product)
    {
        // === 1. Validate dữ liệu ===
        $validatedData = $request->validate([
            // ... các rule validation ...
        ]);

        $data = $validatedData;

        // === 2. Tạo lại slug nếu tên thay đổi ===
        if ($request->name !== $product->name) {
            // ... code tạo slug ...
        } else {
            unset($data['slug']);
        }

        // === 3. Xử lý ảnh nếu có ảnh mới ===
        if ($request->hasFile('image')) {
            // ... xóa ảnh cũ, lưu ảnh mới ...
        }

        // === 4. Gọi Repository để cập nhật database ===
        $this->productRepository->update($product->id, $data);

        // === 5. ĐẶT LỆNH CHUYỂN HƯỚNG Ở ĐÂY ===
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được cập nhật thành công.');
        // === KẾT THÚC HÀM ===
    }

    // Xóa sản phẩm
    public function destroy(Product $product)
    {
        // Xóa ảnh trước khi xóa sản phẩm
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $this->productRepository->delete($product->id);

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được xóa thành công.');
    }
}
