<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
     public function index(request $request)
    {
         $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);
    $query = Book::with('category')
    ->where('status', 'available')
    ->latest();
         // Search by book title or author
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        $books = $query->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();


        return view('books.index', compact('books','categories'));
    }
}
