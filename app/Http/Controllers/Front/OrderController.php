<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;       // <-- Thêm model Order
use App\Models\OrderItem;   // <-- Thêm model OrderItem
use Illuminate\Support\Facades\Auth; // <-- Thêm Auth
use Illuminate\Support\Facades\DB;   // <-- Thêm DB (để dùng Transaction)

class OrderController extends Controller
{
    /**
     * Xử lý việc đặt hàng.
     */
    public function placeOrder(Request $request)
    {
        // === 1. Lấy giỏ hàng từ Session ===
        $cart = session()->get('cart', []);

        // Nếu giỏ hàng rỗng, quay về trang chủ
        if (empty($cart)) {
            return redirect()->route('home');
        }

        // === 2. Validate dữ liệu từ Form ===
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|numeric|digits_between:10,11',
            'address' => 'required|string',
            'payment_method' => 'required|string',
            'note' => 'nullable|string',
        ]);

        // === 3. Tính tổng tiền ===
        $totalAmount = 0;
        foreach ($cart as $id => $details) {
            $totalAmount += $details['price'] * $details['quantity'];
        }

        // === 4. Bắt đầu Transaction (để đảm bảo an toàn dữ liệu) ===
        // Nếu 1 trong 2 bước (tạo order, tạo order_items) thất bại, nó sẽ tự hủy
        try {
            DB::beginTransaction();

            // === 5. Tạo đơn hàng (Lưu vào bảng `orders`) ===
            $order = Order::create([
                // Lấy ID người dùng nếu đã đăng nhập, nếu là khách thì để NULL
                'user_id' => Auth::check() ? Auth::id() : null,

                // Lấy thông tin từ form
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'shipping_address' => $request->address,
                // 'note' => $request->note, // (Bạn cần thêm cột 'note' vào CSDL nếu muốn)

                // Thông tin đơn hàng
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method, // 'cod'
                'status' => 'pending', // <-- TRẠNG THÁI MẶC ĐỊNH (chưa duyệt)
            ]);

            // === 6. Tạo các chi tiết đơn hàng (Lưu vào bảng `order_items`) ===
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);
            }

            // === 7. Ghi nhận thành công ===
            DB::commit();

        } catch (\Exception $e) {
            // Nếu có lỗi, hủy bỏ mọi thứ đã làm
            DB::rollBack();

            // (Bạn có thể log lỗi ở đây)
            // Log::error('Lỗi đặt hàng: ' . $e->getMessage());

            // Báo lỗi cho người dùng
            return back()->with('error', 'Đã có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.');
        }

        // === 8. Xóa giỏ hàng khỏi Session ===
        session()->forget('cart');

        // === 9. Chuyển hướng về trang chủ với thông báo thành công ===
        // (Hoặc bạn có thể tạo một trang "Đặt hàng thành công")
        return redirect()->route('home')->with('success', 'Đặt hàng thành công! Cảm ơn bạn.');
    }
}
