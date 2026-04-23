<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create()
    {
        $payments = Payment::with('order.management')->get();
        $orders = Order::with('management')->get();
        $editPayment = null;

        if (request('edit')) {
            $editPayment = Payment::find(request('edit'));
        }

        return view('payment.create', compact('payments', 'orders', 'editPayment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'payment_method' => 'required|string',
            'status'         => 'required|string',
        ]);

        $order = Order::findOrFail($request->order_id);

        Payment::create([
            'order_id'       => $request->order_id,
            'amount'         => $order->quantity * $order->management->price_per_kilo,
            'payment_method' => $request->payment_method,
            'status'         => $request->status,
        ]);

        return redirect()->route('payment.create')->with('success', 'Payment created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'payment_method' => 'required|string',
            'status'         => 'required|string',
        ]);

        $order = Order::findOrFail($request->order_id);
        $payment = Payment::findOrFail($id);

        $payment->update([
            'order_id'       => $request->order_id,
            'amount'         => $order->quantity * $order->management->price_per_kilo,
            'payment_method' => $request->payment_method,
            'status'         => $request->status,
        ]);

        return redirect()->route('payment.create')->with('success', 'Payment updated successfully.');
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return redirect()->route('payment.create')->with('success', 'Payment deleted successfully.');
    }
}