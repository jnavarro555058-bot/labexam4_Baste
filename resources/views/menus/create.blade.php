@extends('layouts.app')

@section('content')
    <h2>Add Rice Product</h2>
    <form method="POST" action="{{ route('menus.store') }}">
        @csrf
        <label>
            Product Name
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>
            Category
            <input type="text" name="category" value="{{ old('category') }}" required>
        </label>
        <label>
            Price per Kilo
            <input type="number" step="0.01" name="price_per_kilo" value="{{ old('price_per_kilo') }}" required>
        </label>
        <label>
            Stock (Kilos)
            <input type="number" name="stock" value="{{ old('stock') }}" required>
        </label>
        <button type="submit" class="button">Save Product</button>
    </form>
@endsection
