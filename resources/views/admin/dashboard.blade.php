@extends('admin.layouts.master')

@section('content')
    <div class="head-title">
        <div class="left">
            <h1>Dashboard</h1>
            <ul class="breadcrumb">
                <li><a href="#">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Home</a></li>
            </ul>
        </div>
    </div>

    <ul class="box-info">
        <li>
            <i class='bx bxs-shopping-bag-alt'></i>
            <span class="text">
                <h3>{{ $totalProducts ?? 'N/A' }}</h3>
                <p>Sản phẩm</p>
            </span>
        </li>
        <li>
            <i class='bx bxs-group'></i>
            <span class="text">
                <h3>{{ $totalCustomers ?? 'N/A' }}</h3>
                <p>Khách hàng</p>
            </span>
        </li>
        <li>
            <i class='bx bxs-calendar-check'></i>
            <span class="text">
                <h3>{{ $totalOrders ?? 'N/A' }}</h3>
                <p>Đơn hàng</p>
            </span>
        </li>
    </ul>

    <div class="table-data">
        <div class="order">
            <div class="head"><h3>Đơn hàng gần đây</h3></div>
            <table>
                <thead>
                    <tr>
                        <th>Người đặt</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><p>{{ $order->customer_name }}</p></td>
                        <td>{{ $order->created_at->format('d-m-Y') }}</td>
                        <td><span class="status completed">{{ ucfirst($order->status) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Chưa có đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
