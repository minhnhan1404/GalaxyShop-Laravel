<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Xử lý yêu cầu đăng nhập.
     */
    public function store(Request $request)
    {
        // 1. Validate dữ liệu email và password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Thử thực hiện đăng nhập
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Tạo lại session ID để tăng bảo mật

            // 3a. Nếu đăng nhập thành công, chuyển hướng về trang chủ
            return redirect()->intended('/');
        }

        // 3b. Nếu đăng nhập thất bại, quay lại form login và hiển thị lỗi
        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
