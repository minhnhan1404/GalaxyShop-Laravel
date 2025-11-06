<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Hiển thị form chỉnh sửa hồ sơ.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('front.profile.edit', compact('user'));
    }

    /**
     * Cập nhật thông tin hồ sơ.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */ // <-- BẠN CHỈ CẦN THÊM DÒNG NÀY
        $user = Auth::user();

        // Validate dữ liệu
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Tối đa 2MB
        ]);

        $dataToUpdate = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Xử lý upload ảnh đại diện
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $dataToUpdate['avatar'] = $path;
        }

        $user->update($dataToUpdate); // <-- Dòng này sẽ hết báo lỗi

        return redirect()->route('profile.edit')->with('success', 'Hồ sơ đã được cập nhật thành công!');
    }
}
