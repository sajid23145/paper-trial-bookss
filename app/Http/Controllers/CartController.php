<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        $bookIds = array_keys($cart);

        $books = Book::with('category')
            ->whereIn('id', $bookIds)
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

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Book $book)
    {
        $query = Book::with('category')
    ->where('status', 'available')
    ->latest();
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($book->stock < $validated['quantity']) {
            return back()->with('error', 'Requested quantity is not available.');
        }

        $cart = $request->session()->get('cart', []);
        $currentQuantity = $cart[$book->id] ?? 0;

        if ($currentQuantity + $validated['quantity'] > $book->stock) {
            return back()->with('error', 'You cannot add more than available stock.');
        }

        $cart[$book->id] = $currentQuantity + $validated['quantity'];

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Book added to your shopping cart.');
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (!array_key_exists($book->id, $cart)) {
            return back()->with('error', 'This book is not in your cart.');
        }

        if ($validated['quantity'] > $book->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart[$book->id] = $validated['quantity'];

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(Request $request, Book $book)
    {
        $cart = $request->session()->get('cart', []);

        unset($cart[$book->id]);

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Book removed from cart.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');

        return redirect()
            ->route('cart.index')
            ->with('success', 'Shopping cart cleared.');
    }
}
