<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderManagementController extends Controller
{
    // Display all customer orders
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    // Display individual order details
    public function show(Order $order)
    {
        $order->load(['customer', 'items']);

        return view('admin.orders.show', compact('order'));
    }

    // Update order delivery status
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:placed,confirmed,processing,shipped,delivered',
            ],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}
