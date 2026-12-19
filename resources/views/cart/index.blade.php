
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | Paper Trail Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f7f4;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #eee;
        }

        .brand {
            color: #253d32;
            font-size: 23px;
            font-weight: 700;
        }

        .cart-container {
            padding: 50px 0;
        }

        .cart-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 22px;
        }

        .cart-title {
            color: #253d32;
            font-weight: 700;
        }

        .price {
            color: #253d32;
            font-weight: 700;
        }

        .summary {
            background: white;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 24px;
        }

        .empty-cart {
            padding: 65px 20px;
            text-align: center;
        }

        footer {
            background: #253d32;
            color: white;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">

            <a href="{{ route('books.index') }}"
               class="navbar-brand brand">
                Paper Trail Books
            </a>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-success">
                Continue Shopping
            </a>

        </div>
    </nav>


    <div class="container cart-container">

        <h2 class="cart-title mb-4">
            Your Shopping Cart
        </h2>


        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        @if(count($items) > 0)

            <div class="row g-4">

                <!-- Cart Items -->
                <div class="col-lg-8">

                    @foreach($items as $item)

                        <div class="cart-card mb-3">

                            <div class="row align-items-center g-3">

                                <div class="col-md-5">

                                    <h5 class="fw-bold mb-1">
                                        {{ $item['book']->title }}
                                    </h5>

                                    <p class="text-muted mb-1">
                                        By {{ $item['book']->author }}
                                    </p>

                                    <small class="text-muted">
                                        {{ $item['book']->category?->name ?? 'Uncategorized' }}
                                    </small>

                                </div>


                                <div class="col-md-2">

                                    <small class="text-muted">
                                        Unit Price
                                    </small>

                                    <div class="price">
                                        Rs. {{ number_format((float) $item['book']->price, 2) }}
                                    </div>

                                </div>


                                <div class="col-md-2">

                                    <small class="text-muted">
                                        Quantity
                                    </small>

                                    <form action="{{ route('cart.update', $item['book']->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            class="form-control form-control-sm"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="{{ min($item['book']->stock, 100) }}"
                                            required
                                        >

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-success mt-2">
                                            Update
                                        </button>

                                    </form>

                                </div>


                                <div class="col-md-3">

                                    <small class="text-muted">
                                        Subtotal
                                    </small>

                                    <div class="price mb-2">
                                        Rs. {{ number_format($item['subtotal'], 2) }}
                                    </div>

                                    <form action="{{ route('cart.remove', $item['book']->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Remove this book from cart?')">
                                            Remove
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach


                    <!-- Clear Cart -->
                    <form action="{{ route('cart.clear') }}"
                          method="POST"
                          class="text-end">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger btn-sm"
                                onclick="return confirm('Clear your entire cart?')">
                            Clear Cart
                        </button>

                    </form>

                </div>


                <!-- Order Summary -->
                <div class="col-lg-4">

                    <div class="summary">

                        <h4 class="cart-title mb-4">
                            Order Summary
                        </h4>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Items</span>

                            <strong>
                                {{ array_sum(array_column($items, 'quantity')) }}
                            </strong>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <span>Subtotal</span>

                            <strong>
                                Rs. {{ number_format($total, 2) }}
                            </strong>

                        </div>


                        <hr>


                        <div class="d-flex justify-content-between mb-4">

                            <strong>Total</strong>

                            <h4 class="price">
                                Rs. {{ number_format($total, 2) }}
                            </h4>

                        </div>


                        <a href="{{ route('books.index') }}"
                           class="btn btn-outline-success w-100 mb-2">
                            Continue Shopping
                        </a>

                        <button type="button"
                                class="btn btn-success w-100"
                                disabled>
                            Checkout – Coming Next
                        </button>

                        <small class="text-muted d-block mt-3 text-center">
                            Checkout will be available in the next implementation step.
                        </small>

                    </div>

                </div>

            </div>

        @else

            <div class="cart-card empty-cart">

                <div style="font-size: 65px;">
                    🛒
                </div>

                <h3 class="mt-3">
                    Your cart is empty!
                </h3>

                <p class="text-muted">
                    You haven't added any books to your shopping cart yet.
                </p>

                <a href="{{ route('books.index') }}"
                   class="btn btn-success mt-2">
                    Browse Books
                </a>

            </div>

        @endif

    </div>


    <footer class="text-center">
        <div class="container">
            &copy; {{ date('Y') }} Paper Trail Books.
        </div>
    </footer>

</body>
</html>
