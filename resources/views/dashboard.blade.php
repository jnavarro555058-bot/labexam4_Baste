@extends('layouts.app')

@section('content')
    <h2>Dashboard</h2>
    <div class="form-grid">
        <div class="card">
            <h3>Products</h3>
            <p>{{ $menuCount }} rice products available</p>
        </div>
        <div class="card">
            <h3>Orders</h3>
            <p>{{ $orderCount }} total orders</p>
        </div>
        <div class="card">
            <h3>Pending Orders</h3>
            <p>{{ $pendingOrders }} order(s) still pending</p>
        </div>
        <div class="card">
            <h3>Total Sales</h3>
            <p>₱{{ number_format($totalSales, 2) }}</p>
        </div>
    </div>

    <h3 style="margin-top: 24px;">Recent Orders</h3>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Rice</th>
                <th>Total</th>
                <th>Status</th>
                <th>Payment</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>₱{{ number_format($order->total_cost, 2) }}</td>
                    <td><span class="badge {{ strtolower($order->status) }}">{{ $order->status }}</span></td>
                    <td><span class="badge {{ strtolower($order->payment_status) }}">{{ $order->payment_status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6">No recent orders.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
