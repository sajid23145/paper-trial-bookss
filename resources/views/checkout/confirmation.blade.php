<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmation - Paper Trail Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <div class="display-4 text-success">✓</div>
                <h2 class="fw-bold">Order Placed Successfully!</h2>
                <p class="text-muted">
                    Thank you for ordering from Paper Trail Books.
                </p>
            </div>

            <div class="alert alert-success">
                <strong>Order Number:</strong>
                {{ $order->order_number }}
            </div>

            <h5 class="mb-3">Customer Information</h5>

            <p><strong>Name:</strong> {{ $order->customer->name }}</p>
            <p><strong>Email:</strong> {{ $order->customer->email }}</p>
            <p><strong>Phone:</strong> {{ $order->customer->phone }}</p>
            <p><strong>Address:</strong> {{ $order->delivery_address }}</p>

            <hr>

            <h5 class="mb-3">Ordered Books</h5>

            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between border-bottom py-3">
                    <div>
                        <strong>{{ $item->book_title }}</strong>
                        <div class="text-muted small">
                            Rs. {{ number_format((float) $item->price, 2) }}
                            × {{ $item->quantity }}
                        </div>
                    </div>

                    <strong>
                        Rs. {{ number_format((float) $item->subtotal, 2) }}
                    </strong>
                </div>
            @endforeach

            <div class="d-flex justify-content-between mt-4">
                <h5>Total Amount</h5>
                <h5 class="text-success">
                    Rs. {{ number_format((float) $order->total_amount, 2) }}
                </h5>
            </div>

            <p class="mt-3">
                <strong>Status:</strong>
                <span class="badge bg-warning text-dark">
                    {{ ucfirst($order->status) }}
                </span>
            </p>

            <a href="{{ route('books.index') }}"
               class="btn btn-success w-100 mt-3">
                Continue Shopping
            </a>

        </div>
    </div>

</div>

</body>
</html>
