@extends('layouts.app')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2>Payment History</h2>
            <p>Track transactions and review payment logs.</p>
        </div>
        <a href="{{ route('payments.create') }}" class="button">Process Payment</a>
    </div>

    <form method="GET" action="{{ route('payments.index') }}" style="margin-top:16px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by customer or order #">
        <button type="submit" class="button small">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Order #</th>
                <th>Customer</th>
                <th>Rice</th>
                <th>Paid</th>
                <th>Given</th>
                <th>Change</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->order->id }}</td>
                    <td>{{ $payment->order->customer_name }}</td>
                    <td>{{ $payment->order->menu->name }}</td>
                    <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                    <td>₱{{ number_format($payment->amount_given, 2) }}</td>
                    <td>₱{{ number_format($payment->change, 2) }}</td>
                    <td><span class="badge {{ strtolower($payment->status) }}">{{ $payment->status }}</span></td>
                    <td>{{ $payment->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="9">No payments recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
