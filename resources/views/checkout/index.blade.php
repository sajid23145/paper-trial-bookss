<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Paper Trail Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('books.index') }}">
            Paper Trail Books
        </a>
        <a href="{{ route('cart.index') }}" class="btn btn-light btn-sm">
            Back to Cart
        </a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Checkout</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="mb-4">Delivery Information</h5>

                    <form action="{{ route('checkout.place') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="address"
                                      class="form-control"
                                      rows="4"
                                      required>{{ old('address') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Place Order
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="mb-3">Order Summary</h5>

                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between border-bottom py-3">
                            <div>
                                <strong>{{ $item['book']->title }}</strong>
                                <div class="text-muted small">
                                    Quantity: {{ $item['quantity'] }}
                                </div>
                            </div>

                            <span>
                                Rs. {{ number_format($item['subtotal'], 2) }}
                            </span>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-4">
                        <strong>Total</strong>
                        <strong class="text-success">
                            Rs. {{ number_format($total, 2) }}
                        </strong>
                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Payment method: Cash on Delivery (demo).
                    </p>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
