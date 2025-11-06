<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
// KHÔNG CẦN DÙNG Auth NỮA
// use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Tạo người dùng mới
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // 3. (ĐÃ XÓA) Không tự động đăng nhập nữa

        // 4. Chuyển hướng về trang ĐĂNG NHẬP và gửi kèm một thông báo thành công
        return redirect('/login')->with('success', 'Đăng ký thành công! Bây giờ bạn có thể đăng nhập.');
    }
}
