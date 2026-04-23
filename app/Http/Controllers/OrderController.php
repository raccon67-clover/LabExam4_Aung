<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Management;

class OrderController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $management = Management::all();
        return view('order.create', compact('management'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'management_id' => 'required|exists:management,id',
        'quantity'      => 'required|integer|min:1',
    ]);

    $management = Management::findOrFail($request->management_id);

    // Check if enough stock
    if ($request->quantity > $management->stock) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['quantity' => 'Not enough stock. Only ' . $management->stock . ' kg available.']);
    }

    $total = $management->price_per_kilo * $request->quantity;

    Order::create([
        'management_id' => $request->management_id,
        'quantity'      => $request->quantity,
        'total'         => $total,
    ]);

    // Deduct stock
    $management->stock -= $request->quantity;
    $management->save();

    return redirect()->back()->with('success', 'Order created successfully.');
}

    public function index(Request $request)
    {
        $search = $request->search;

        $orders = Order::with('management')
            ->when($search, function ($query, $search) {
                $query->whereHas('management', function ($q) use ($search) {
                    $q->where('rice_name', 'like', "%$search%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();
            
            return view('order.index', compact('orders', 'search'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $management = Management::all();

        return view('order.edit', compact('order', 'management'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'management_id' => 'required|exists:management,id',
            'quantity' => 'required|integer',
        ]);

        $order = Order::findOrFail($id);
        $order->update($request->all());

        return redirect()->route('order.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();   

        return redirect()->route('order.index')->with('success', 'Order deleted successfully.');
    }
}
