<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order.menu']);

        if ($search = $request->input('search')) {
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('id', $search);
            });
        }

        $payments = $query->latest()->get();

        return view('payments.index', compact('payments', 'search'));
    }

    public function create()
    {
        $orders = Order::with('menu')->where('balance_due', '>', 0)->latest()->get();

        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'amount_given' => ['required', 'numeric', 'min:0.01'],
        ]);

        $order = Order::findOrFail($data['order_id']);

        if ($order->balance_due <= 0) {
            return back()->withErrors(['order_id' => 'This order is already fully paid.'])->withInput();
        }

        $amountGiven = $data['amount_given'];
        $payable = $order->balance_due;
        $amountPaid = min($amountGiven, $payable);
        $change = $amountGiven > $payable ? $amountGiven - $payable : 0;

        $paymentStatus = $amountPaid >= $payable ? 'Paid' : 'Partial';

        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $amountPaid,
            'amount_given' => $amountGiven,
            'status' => $paymentStatus,
            'change' => $change,
        ]);

        $order->balance_due = max(0, $order->balance_due - $amountPaid);
        $order->payment_status = $paymentStatus;

        if ($paymentStatus === 'Paid') {
            $order->status = 'Completed';
        }

        $order->save();

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
