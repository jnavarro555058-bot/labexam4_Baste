@extends('layouts.app')

@section('content')
    <h2>Process Payment</h2>
    <p>Select an order and record the customer's payment.</p>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf
        <label>
            Order
            <select name="order_id" required>
                <option value="">Select pending order</option>
                @foreach ($orders as $order)
                    <option value="{{ $order->id }}">
                        #{{ $order->id }} - {{ $order->customer_name }} ({{ $order->menu->name }}) - Due ₱{{ number_format($order->balance_due, 2) }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Amount Given
            <input type="number" step="0.01" name="amount_given" value="{{ old('amount_given', 0) }}" required>
        </label>
        <button type="submit" class="button">Submit Payment</button>
    </form>
@endsection
