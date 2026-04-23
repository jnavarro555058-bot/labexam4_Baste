@extends('layouts.app')

@section('content')
    <h2>Create Order</h2>
    <p>Build a new order by selecting a customer and rice item.</p>

    <form method="POST" action="{{ route('orders.store') }}" id="order-form">
        @csrf
        <label>
            Customer Name
            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
        </label>
        <label>
            Customer Contact
            <input type="text" name="customer_contact" value="{{ old('customer_contact') }}" required>
        </label>
        <label>
            Rice Item
            <select name="menu_id" id="menu_id" required>
                <option value="">Select a rice product</option>
                @foreach ($menus as $menu)
                    <option value="{{ $menu->id }}" data-price="{{ $menu->price_per_kilo }}">{{ $menu->name }} - {{ $menu->category }} (₱{{ number_format($menu->price_per_kilo, 2) }}/kg, {{ $menu->stock }} kg left)</option>
                @endforeach
            </select>
        </label>
        <label>
            Quantity (Kilos)
            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required>
        </label>
        <label>
            Total Cost
            <input type="text" id="total_cost" readonly value="₱0.00">
        </label>
        <button type="submit" class="button">Place Order</button>
    </form>

    <script>
        const menuSelect = document.getElementById('menu_id');
        const quantityInput = document.getElementById('quantity');
        const totalCostInput = document.getElementById('total_cost');

        function updateTotal() {
            const selected = menuSelect.selectedOptions[0];
            const price = selected ? Number(selected.dataset.price || 0) : 0;
            const quantity = Number(quantityInput.value || 0);
            totalCostInput.value = '₱' + (price * quantity).toFixed(2);
        }

        menuSelect.addEventListener('change', updateTotal);
        quantityInput.addEventListener('input', updateTotal);
        updateTotal();
    </script>
@endsection
