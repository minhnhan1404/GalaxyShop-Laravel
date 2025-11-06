@extends('front.layouts.master')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 class="section-title">Hồ Sơ Của Bạn</h1>

    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,.1);">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Avatar --}}
            <div class="form-group" style="text-align: center; margin-bottom: 20px;">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                @else
                    <img src="{{ asset('path/to/default/avatar.png') }}" alt="Avatar" style="width: 120px; height: 120px; border-radius: 50%;">
                @endif
                <br>
                <label for="avatar" style="cursor: pointer; color: var(--primary-color); margin-top: 10px; display: inline-block;">Đổi ảnh đại diện</label>
                <input type="file" name="avatar" id="avatar" style="display: none;">
            </div>

            {{-- Name --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="name">Họ Tên</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
            </div>

            {{-- Email --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
            </div>

            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </form>
    </div>
</div>
@endsection
