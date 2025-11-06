@extends('admin.layouts.master') {{-- (Đây là file layout admin bạn gửi ở trên) --}}

@section('content')

<div class="head-title">
    <div class="left">
        <h1>Đơn hàng</h1>
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><i class='bx bx-chevron-right' ></i></li>
            <li><a class="active" href="#">Đơn hàng</a></li>
        </ul>
    </div>
</div>

<div class="table-data">
    <div class="order">
        <div class="head">
            <h3>Tất cả Đơn hàng</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người đặt</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>
                        <p>{{ $order->customer_name }}</p>
                    </td>
                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                    <td>{{ number_format($order->total_amount) }}₫</td>
                    <td>
                        {{-- Dùng class 'status' của theme --}}
                        @if($order->status == 'pending')
                            <span class="status pending">Pending</span>
                        @elseif($order->status == 'processing')
                            <span class="status process">Processing</span>
                        @elseif($order->status == 'completed')
                            <span class="status completed">Completed</span>
                        @elseif($order->status == 'cancelled')
                            {{-- Thêm style cho nút "cancelled" vì theme có thể không có --}}
                            <span class="status cancelled" style="background: #C0392B;">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        {{-- Nút "Xem" để đi đến trang duyệt đơn --}}
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn" style="color: white; background: #3C91E6; padding: 5px 10px; border-radius: 5px; text-decoration: none;">Xem</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Không có đơn hàng nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $orders->links() }}
    </div>
</div>
@endsection
