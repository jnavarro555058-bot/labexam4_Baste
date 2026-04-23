@extends('layouts.app')

@section('content')
    <h2>Update Order Status</h2>
    <p>Change the current status for the selected order.</p>

    <form method="POST" action="{{ route('orders.update', $order) }}">
        @csrf
        @method('PUT')
        <label>
            Order #{{ $order->id }} - {{ $order->customer_name }}
            <select name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="button">Save Status</button>
    </form>
@endsection
