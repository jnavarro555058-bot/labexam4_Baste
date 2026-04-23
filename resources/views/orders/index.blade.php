@extends('layouts.app')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2>Order Summary</h2>
            <p>Review all orders and track current status.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="button">Create New Order</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Rice</th>
                <th>Quantity</th>
                <th>Total Cost</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>{{ $order->quantity }} kg</td>
                    <td>₱{{ number_format($order->total_cost, 2) }}</td>
                    <td>₱{{ number_format($order->balance_due, 2) }}</td>
                    <td><span class="badge {{ strtolower($order->status) }}">{{ $order->status }}</span></td>
                    <td><span class="badge {{ strtolower($order->payment_status) }}">{{ $order->payment_status }}</span></td>
                    <td>
                        <a href="{{ route('orders.edit', $order) }}" class="button small">Update</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">No orders available.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
