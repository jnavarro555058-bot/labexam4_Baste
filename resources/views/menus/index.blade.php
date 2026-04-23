@extends('layouts.app')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2>Rice Menu</h2>
            <p>Manage rice products and stock levels.</p>
        </div>
        <a href="{{ route('menus.create') }}" class="button">Add Product</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price / Kilo</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->category }}</td>
                    <td>₱{{ number_format($menu->price_per_kilo, 2) }}</td>
                    <td>{{ $menu->stock }}</td>
                    <td>
                        <a href="{{ route('menus.edit', $menu) }}" class="button small">Edit</a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" style="display:inline-block; margin-left:8px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button danger small">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No menu items available.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
