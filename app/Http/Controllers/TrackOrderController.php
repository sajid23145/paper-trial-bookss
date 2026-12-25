<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{

    public function index()
    {
        return view('admin.orders.track');
    }

    public function track(Request $request)
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string'],
            'email' => ['required', 'email'],
        ]);

        $order = Order::with(['customer', 'items'])
            ->where('order_number', $validated['order_number'])
            ->whereHas('customer', function ($query) use ($validated) {
                $query->where('email', $validated['email']);
            })
            ->first();

        return view('admin.orders.track', compact('order'));
    }
}

