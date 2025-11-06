<?php

namespace App\Http\Controllers\Front; // <--- ĐÃ SỬA LẠI DÒNG NÀY

use App\Http\Controllers\Controller;
use App\Models\Product; // <-- Import model Product
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Thêm một sản phẩm vào giỏ hàng (sử dụng Session).
     */
    public function add(Request $request, $id)
    {
        // 1. Tìm sản phẩm trong CSDL
        $product = Product::findOrFail($id);

        // 2. Lấy giỏ hàng hiện tại từ Session, nếu không có thì tạo mảng rỗng
        $cart = session()->get('cart', []);

        // 3. Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
        if (isset($cart[$id])) {
            // Nếu đã có -> tăng số lượng lên 1
            $cart[$id]['quantity']++;
        } else {
            // Nếu chưa có -> thêm mới vào giỏ hàng
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        // 4. Lưu giỏ hàng mới vào Session
        session()->put('cart', $cart);

        // 5. Đếm tổng số lượng sản phẩm trong giỏ để trả về cho JavaScript
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $totalQuantity += $item['quantity'];
        }

        // 6. Trả về phản hồi dạng JSON
        return response()->json([
            'message' => 'Sản phẩm đã được thêm vào giỏ!',
            'totalQuantity' => $totalQuantity
        ]);
    }

    /**
     * Hiển thị trang giỏ hàng.
     */
    public function index()
    {
        // Lấy toàn bộ giỏ hàng từ session
        $cart = session()->get('cart', []);

        // Trả về view và gửi kèm dữ liệu giỏ hàng
        return view('front.cart.index', compact('cart'));
    }

    /**
     * HÀM MỚI: Xóa một sản phẩm khỏi giỏ hàng.
     */
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]); // Xóa sản phẩm khỏi mảng
            session()->put('cart', $cart); // Lưu lại session
        }

        // Tính lại tổng tiền và tổng số lượng
        $totalPrice = 0;
        $totalQuantity = 0;
        foreach ($cart as $details) {
            $totalQuantity += $details['quantity'];
            $totalPrice += $details['price'] * $details['quantity'];
        }

        return response()->json([
            'message' => 'Đã xóa sản phẩm!',
            'totalQuantity' => $totalQuantity,
            'totalPriceFormatted' => number_format($totalPrice) . '₫',
            'cartEmpty' => empty($cart)
        ]);
    }

    /**
     * HÀM MỚI: Cập nhật số lượng sản phẩm.
     */
    public function update(Request $request, $id)
    {
        // 1. Validate số lượng (phải là số, ít nhất là 1)
        $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $cart = session()->get('cart', []);
        $newQuantity = $request->quantity;

        // 2. Cập nhật số lượng nếu sản phẩm tồn tại
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $newQuantity;
            session()->put('cart', $cart);
        }

        // 3. Tính lại tổng tiền và tổng số lượng
        $totalPrice = 0;
        $totalQuantity = 0;
        foreach ($cart as $details) {
            $totalQuantity += $details['quantity'];
            $totalPrice += $details['price'] * $details['quantity'];
        }

        // 4. Tính thành tiền của riêng sản phẩm này
        // (Kiểm tra lại nếu $cart[$id] còn tồn tại sau khi cập nhật)
        $itemTotalPriceFormatted = '0₫';
        if (isset($cart[$id])) {
             $itemTotalPriceFormatted = number_format($cart[$id]['price'] * $newQuantity) . '₫';
        }

        return response()->json([
            'message' => 'Đã cập nhật số lượng!',
            'totalQuantity' => $totalQuantity,
            'totalPriceFormatted' => number_format($totalPrice) . '₫',
            'itemTotalPriceFormatted' => $itemTotalPriceFormatted
        ]);
    }
}
