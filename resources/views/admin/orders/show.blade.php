@extends('admin.layouts.master') {{-- (Đây là file layout admin bạn gửi ở trên) --}}

@section('content')

<div class="head-title">
    <div class="left">
        <h1>Chi tiết Đơn hàng #{{ $order->id }}</h1>
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><i class='bx bx-chevron-right' ></i></li>
            <li><a href="{{ route('admin.orders.index') }}">Đơn hàng</a></li>
            <li><i class='bx bx-chevron-right' ></i></li>
            <li><a class="active" href="#">Chi tiết</a></li>
        </ul>
    </div>
</div>

<ul class="box-info" style="grid-template-columns: 1fr; align-items: flex-start;">
    <li>
        <i class='bx bxs-calendar-check' ></i>
        <span class="text">
            <h3>Cập nhật Trạng thái</h3>
            <p>Trạng thái hiện tại:
                @if($order->status == 'pending')
                    <span class="status pending">Pending</span>
                @elseif($order->status == 'processing')
                    <span class="status process">Processing</span>
                @elseif($order->status == 'completed')
                    <span class="status completed">Completed</span>
                @elseif($order->status == 'cancelled')
                    <span class="status cancelled" style="background: #C0392B;">Cancelled</span>
                @endif
            </p>

            {{-- Các nút hành động --}}
            <div style="margin-top: 20px; display: flex; flex-wrap: wrap; gap: 10px;">

                {{-- Nút DUYỆT (Chuyển sang "Processing") --}}
                @if($order->status == 'pending')
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="processing">
                    <button type="submit" class="btn" style="background: #FFCE26; color: #342E37; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer;">Duyệt (Đang xử lý)</button>
                </form>
                @endif

                {{-- Nút HOÀN TẤT (Chuyển sang "Completed") --}}
                @if($order->status == 'processing')
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn" style="background: #3C91E6; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer;">Hoàn tất đơn hàng</button>
                </form>
                @endif

                {{-- Nút HỦY (Chuyển sang "Cancelled") --}}
                @if($order->status != 'completed' && $order->status != 'cancelled')
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn" style="background: #DB504A; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer;">Hủy đơn hàng</button>
                </form>
                @endif
            </div>
        </span>
    </li>
</ul>

<div class="table-data">
    <div class="order">
        <div class="head">
            <h3>Thông tin Đơn hàng</h3>
        </div>

        <div style="padding: 20px; line-height: 1.8;">
            <h4>Thông tin Khách hàng</h4>
            <p><strong>Tên:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
            <p><strong>Phương thức TT:</strong> {{ $order->payment_method }}</p>
        </div>

        <hr style="margin: 0 20px; border-color: #eee;">

        <div style="padding: 20px;">
            <h4>Chi tiết Sản phẩm</h4>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product ? $item->product->name : 'Sản phẩm đã bị xóa' }}</td>
                        <td>
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                            @else
                                (Không có ảnh)
                            @endif
                        </td>
                        <td>{{ number_format($item->price) }}₫</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price * $item->quantity) }}₫</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <h3 style="text-align: right; margin-top: 20px; color: var(--red);">Tổng cộng: {{ number_format($order->total_amount) }}₫</h3>
        </div>
    </div>
</div>
@endsection
