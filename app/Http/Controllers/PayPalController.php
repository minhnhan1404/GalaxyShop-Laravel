<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException; // Thêm dòng này để xử lý validation

class PayPalController extends Controller
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new Client();
        $mode = env('PAYPAL_MODE');
        $this->baseUrl = ($mode === 'live')
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    /**
     * Lấy token truy cập từ PayPal API.
     */
    private function getAccessToken()
    {
        $clientId = env('PAYPAL_CLIENT_ID');
        $secret = env('PAYPAL_CLIENT_SECRET');

        try {
            $response = $this->client->request('POST', "{$this->baseUrl}/v1/oauth2/token", [
                'headers' => [
                    'Accept' => 'application/json',
                    'Accept-Language' => 'en_US',
                    'Authorization' => 'Basic ' . \base64_encode("{$clientId}:{$secret}"),
                ],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            return $data['access_token'];
        } catch (\Exception $e) {
            // Lỗi này xảy ra do 401 Unauthorized hoặc lỗi kết nối.
            // Trả về null để createOrder báo lỗi lên frontend.
            return null;
        }
    }

    /**
     * Xử lý yêu cầu tạo đơn hàng từ frontend (Bước 1 PayPal).
     */
    public function createOrder(Request $request)
    {
        // === 1. Kiểm tra Validation Form Checkout ===
        try {
            $request->validate([
                'formData.name' => 'required|string|max:255',
                'formData.email' => 'required|email|max:255',
                'formData.phone' => 'required|numeric|min:10',
                'formData.address' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            // Nếu Validation thất bại, trả về lỗi 422 để JS bắt lại
            return response()->json([
                'message' => 'Lỗi kiểm tra dữ liệu.',
                'errors' => $e->errors()
            ], 422);
        }

        $accessToken = $this->getAccessToken();
        $cartData = session()->get('cart'); // Lấy dữ liệu giỏ hàng trực tiếp từ session
        $formData = $request->input('formData');

        if (!$accessToken) {
            // Lỗi 500 nếu không thể kết nối hoặc sai khóa API
            return response()->json(['message' => 'Không thể lấy token PayPal. Vui lòng kiểm tra Client ID và Secret.'], 500);
        }

        // Tính tổng tiền và xây dựng mảng items cho PayPal
        $totalAmount = 0;
        $paypalItems = [];

        foreach ($cartData as $id => $details) {
            // Chuyển VND sang USD và làm tròn 2 chữ số
            $price = number_format($details['price'] / 24000, 2, '.', '');
            $quantity = $details['quantity'];

            $totalAmount += $price * $quantity;

            $paypalItems[] = [
                'name' => $details['name'],
                'unit_amount' => [
                    'currency_code' => env('PAYPAL_CURRENCY'),
                    'value' => number_format($details['price'] / 24000, 2, '.', ''),
                ],
                'quantity' => $quantity,
            ];
        }

        $totalAmountFormatted = number_format($totalAmount, 2, '.', '');

        // Gửi yêu cầu tạo đơn hàng đến PayPal
        try {
            $response = $this->client->request('POST', "{$this->baseUrl}/v2/checkout/orders", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => "Bearer {$accessToken}",
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'items' => $paypalItems,
                            'amount' => [
                                'currency_code' => env('PAYPAL_CURRENCY'),
                                'value' => $totalAmountFormatted,
                                'breakdown' => [
                                    'item_total' => [
                                        'currency_code' => env('PAYPAL_CURRENCY'),
                                        'value' => $totalAmountFormatted,
                                    ],
                                ],
                            ],
                            'description' => 'Đơn hàng GalaxyShop - ' . time(),
                            'custom_id' => json_encode($formData),
                        ]
                    ],
                    'application_context' => [
                        'brand_name' => 'GalaxyShop',
                        'shipping_preference' => 'NO_SHIPPING',
                    ],
                ],
            ]);

            return response()->json(json_decode($response->getBody(), true));
        } catch (\Exception $e) {
            return response()->json(['message' => 'Lỗi khi tạo đơn hàng PayPal: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Xử lý xác nhận thanh toán thành công và lưu đơn hàng vào CSDL (Bước 2 PayPal).
     */
    public function captureOrder(Request $request)
    {
        $accessToken = $this->getAccessToken();
        $orderId = $request->input('orderID');
        $cartData = session()->get('cart');
        $formData = $request->input('formData'); // Dữ liệu form khách hàng

        if (!$accessToken) {
            return response()->json(['message' => 'Không thể lấy token PayPal.'], 500);
        }

        try {
            // Gửi yêu cầu CAPTURE (xác nhận giao dịch) đến PayPal
            $response = $this->client->request('POST', "{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => "Bearer {$accessToken}",
                ],
            ]);

            $paypalResponse = json_decode($response->getBody(), true);
            $status = $paypalResponse['status'];

            // Nếu giao dịch thành công (COMPLETED)
            if ($status === 'COMPLETED') {

                // Tính tổng tiền VND (để lưu vào DB)
                $totalAmount = 0;
                foreach ($cartData as $details) {
                    $totalAmount += $details['price'] * $details['quantity'];
                }

                // === LƯU ĐƠN HÀNG VÀO CSDL LARAVEL ===
                DB::beginTransaction();

                $order = Order::create([
                    'user_id' => Auth::check() ? Auth::id() : null,
                    'customer_name' => $formData['name'],
                    'customer_email' => $formData['email'],
                    'customer_phone' => $formData['phone'],
                    'shipping_address' => $formData['address'],
                    'customer_note' => $formData['note'] ?? null,

                    'total_amount' => $totalAmount,
                    'payment_method' => 'paypal',
                    'status' => 'processing', // Chuyển sang 'processing' vì đã thanh toán

                    'paypal_transaction_id' => $paypalResponse['purchase_units'][0]['payments']['captures'][0]['id'] ?? $orderId,
                ]);

                foreach ($cartData as $id => $details) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $id,
                        'quantity' => $details['quantity'],
                        'price' => $details['price'],
                    ]);
                }

                session()->forget('cart'); // Xóa giỏ hàng

                DB::commit();

                return response()->json(['status' => 'COMPLETED', 'message' => 'Đơn hàng đã được lưu.']);
            }

            // Nếu thanh toán không thành công
            DB::rollBack();
            return response()->json(['status' => $status, 'message' => 'Giao dịch chưa hoàn tất.'], 400);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'ERROR', 'message' => 'Lỗi server khi lưu đơn hàng.' . $e->getMessage()], 500);
        }
    }
}
