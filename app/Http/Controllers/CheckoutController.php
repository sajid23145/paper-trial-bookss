<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Container\Attributes\DB as AttributesDB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
     public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $books = Book::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $bookId => $quantity) {
            if (!isset($books[$bookId])) {
                continue;
            }

            $book = $books[$bookId];

            $subtotal = (float) $book->price * $quantity;

            $items[] = [
                'book' => $book,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart contains no available books.');
        }

        return view('checkout.index', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        $cart = $request->session()->get('cart', []);

$unavailableBooks = Book::whereIn('id', array_keys($cart))
    ->where('status', '!=', 'available')
    ->pluck('title');

if ($unavailableBooks->isNotEmpty()) {
    return redirect()
        ->route('cart.index')
        ->with('error', 'Some books in your cart are no longer available. Please update your cart.');
}

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $order = DB::transaction(function () use ($validated, $cart) {

            $customer = Customer::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                ]
            );

            $orderItems = [];
            $total = 0;

            foreach ($cart as $bookId => $quantity) {

                $book = Book::whereKey($bookId)
                    ->lockForUpdate()
                    ->first();

                if (!$book || $quantity < 1 || $quantity > $book->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more books are unavailable or have insufficient stock. Please review your cart.',
                    ]);
                }

                $price = (float) $book->price;
                $subtotal = $price * $quantity;

                $orderItems[] = [
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;

                $book->decrement('stock', $quantity);
            }

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => 'PTB-' . strtoupper(Str::random(10)),
                'total_amount' => $total,
                'status' => 'placed',
                'delivery_address' => $validated['address'],
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()
            ->route('checkout.confirmation', $order)
            ->with('success', 'Your order has been placed successfully!');
    }

    public function confirmation(Order $order)
    {
        $order->load(['customer', 'items']);

        return view('checkout.confirmation', compact('order'));
    }
}
