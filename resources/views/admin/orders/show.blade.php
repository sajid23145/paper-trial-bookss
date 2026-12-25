<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Order Details</h2>
            <p class="text-muted mb-0">
                Order: {{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-secondary">
            Back to Orders
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Customer Information</h5>

                    <p><strong>Name:</strong>
                        {{ $order->customer?->name ?? 'N/A' }}
                    </p>

                    <p><strong>Email:</strong>
                        {{ $order->customer?->email ?? 'N/A' }}
                    </p>

                    <p><strong>Phone:</strong>
                        {{ $order->customer?->phone ?? 'N/A' }}
                    </p>

                    <p><strong>Delivery Address:</strong>
                        {{ $order->delivery_address ?? 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Information</h5>

                    <p><strong>Order Number:</strong>
                        {{ $order->order_number }}
                    </p>

                    <p><strong>Order Date:</strong>
                        {{ $order->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>

                    <p><strong>Total Amount:</strong>
                        Rs. {{ number_format($order->total_amount, 2) }}
                    </p>

                    <p><strong>Current Status:</strong>
                        <span class="badge bg-primary">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Ordered Books</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Book</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->book_title }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    Rs. {{ number_format($item->price, 2) }}
                                </td>
                                <td>
                                    Rs. {{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Update Delivery Status</h5>

            <form action="{{ route('admin.orders.update-status', $order) }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Order Status</label>

                    <select name="status" class="form-select" required>
                        <option value="placed"
                            {{ $order->status === 'placed' ? 'selected' : '' }}>
                            Placed
                        </option>

                        <option value="confirmed"
                            {{ $order->status === 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="processing"
                            {{ $order->status === 'processing' ? 'selected' : '' }}>
                            Processing
                        </option>

                        <option value="shipped"
                            {{ $order->status === 'shipped' ? 'selected' : '' }}>
                            Shipped
                        </option>

                        <option value="delivered"
                            {{ $order->status === 'delivered' ? 'selected' : '' }}>
                            Delivered
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Update Status
                </button>

            </form>
        </div>
    </div>

</div>
