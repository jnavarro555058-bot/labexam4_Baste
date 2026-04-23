<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('menu')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::where('stock', '>', 0)->orderBy('name')->get();

        return view('orders.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_contact' => ['required', 'string', 'max:255'],
            'menu_id' => ['required', 'exists:menus,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $menu = Menu::findOrFail($data['menu_id']);

        if ($menu->stock < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock for the selected rice item.'])->withInput();
        }

        $totalCost = $menu->price_per_kilo * $data['quantity'];

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'customer_contact' => $data['customer_contact'],
            'menu_id' => $menu->id,
            'quantity' => $data['quantity'],
            'total_cost' => $totalCost,
            'balance_due' => $totalCost,
            'payment_status' => 'Unpaid',
            'status' => 'Pending',
            'user_id' => auth()->id(),
        ]);

        $menu->decrement('stock', $data['quantity']);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $statuses = ['Pending', 'Processing', 'Completed'];

        return view('orders.edit', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Pending,Processing,Completed'],
        ]);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Order status updated successfully.');
    }

    public function destroy(Order $order)
    {
        return redirect()->route('orders.index')->with('success', 'Order deletion is disabled for audit compliance.');
    }
}
