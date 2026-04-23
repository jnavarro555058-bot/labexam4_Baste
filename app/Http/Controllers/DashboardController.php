<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'menuCount' => Menu::count(),
            'orderCount' => Order::count(),
            'pendingOrders' => Order::where('status', 'Pending')->count(),
            'totalSales' => Order::sum('total_cost'),
            'recentOrders' => Order::with('menu')->latest()->take(5)->get(),
        ]);
    }
}
