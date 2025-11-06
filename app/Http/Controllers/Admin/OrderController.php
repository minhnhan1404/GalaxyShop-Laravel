<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // <-- Dùng model Order
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Hiển thị danh sách tất cả đơn hàng
     */
    public function index()
    {
        // Lấy tất cả đơn hàng, mới nhất lên đầu, và phân trang
        $orders = Order::latest()->paginate(10);

        // Trả về view (chúng ta sẽ tạo ở Bước 4)
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Hiển thị chi tiết một đơn hàng
     */
    public function show(Order $order) // Dùng Route Model Binding
    {
        // Tải các sản phẩm liên quan (từ bảng order_items)
        $order->load('items.product');

        // Trả về view chi tiết (chúng ta sẽ tạo ở Bước 4)
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Cập nhật trạng thái đơn hàng (Duyệt/Hủy)
     */
    public function updateStatus(Request $request, Order $order)
    {
        // 1. Validate dữ liệu gửi lên (chỉ chấp nhận các trạng thái này)
        $validated = $request->validate([
            'status' => 'required|in:processing,completed,cancelled',
        ]);

        // 2. Cập nhật trạng thái
        $order->status = $validated['status'];
        $order->save();

        // 3. Quay lại trang chi tiết với thông báo thành công
        return redirect()->route('admin.orders.show', $order)->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }
}
