<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user', 'order.menu')->get();
        $orders   = Order::with('user', 'menu')->get();

        return view('payment', compact('payments', 'orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'     => 'required|exists:orders,id',
            'payment_type' => 'required|string',
            'amount'       => 'required|numeric|min:0',
            'status'       => 'required|string',
        ]);

        $order = Order::findOrFail($request->order_id);
        $amount = $request->amount;
        $total = $order->total_cost;

        $balance = $total - $amount;
        $change  = $amount > $total ? $amount - $total : null;

        Payment::create([
            'order_id'     => $request->order_id,
            'payment_type' => $request->payment_type,
            'amount'       => $amount,
            'change_amount'=> $change,
            'balance'      => $balance > 0 ? $balance : null,
            'status'       => $request->status,
        ]);

        return redirect()->route('payment.index')->with('success', 'Payment created successfully.');
    }

    public function edit(Payment $payment)
    {
        $orders = Order::with('user', 'menu')->get();
        return view('payment-edit', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'order_id'     => 'required|exists:orders,id',
            'payment_type' => 'required|string',
            'amount'       => 'required|numeric|min:0',
            'status'       => 'required|string',
        ]);

        $order = Order::findOrFail($request->order_id);
        $amount = $request->amount;
        $total = $order->total_cost;

        $balance = $total - $amount;
        $change  = $amount > $total ? $amount - $total : null;

        $payment->update([
            'order_id'     => $request->order_id,
            'payment_type' => $request->payment_type,
            'amount'       => $amount,
            'change_amount'=> $change,
            'balance'      => $balance > 0 ? $balance : null,
            'status'       => $request->status,
        ]);

        return redirect()->route('payment.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payment.index')->with('success', 'Payment deleted successfully.');
    }
}