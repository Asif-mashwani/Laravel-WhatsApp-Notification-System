<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\WhatsappLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();

        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'product_name' => 'required',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric'
        ]);

        $order = Order::create([
            'customer_id' => $request->customer_id,
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'status' => 'pending'
        ]);

        $customer = Customer::findOrFail($request->customer_id);

        $message = "New Order Received\n";
        $message .= "Customer: {$customer->name}\n";
        $message .= "Phone: {$customer->phone}\n";
        $message .= "Product: {$request->product_name}\n";
        $message .= "Quantity: {$request->quantity}\n";
        $message .= "Total: Rs {$request->total_price}";

        WhatsappLog::create([
            'order_id' => $order->id,
            'phone' => $customer->phone,
            'message' => $message,
            'status' => 'sent',
            'sent_at' => now()
        ]);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order created and WhatsApp log generated');
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();

        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_id' => 'required',
            'product_name' => 'required',
            'quantity' => 'required',
            'total_price' => 'required'
        ]);

        $order->update([
            'customer_id' => $request->customer_id,
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'status' => $request->status
        ]);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order updated successfully');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back()->with('success', 'Order deleted');
    }
}