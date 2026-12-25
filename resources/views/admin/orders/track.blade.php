<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Track Your Order</h2>
        <p class="text-muted">
            Enter your order number and email to check your delivery status.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('orders.track.search') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Order Number</label>
                            <input
                                type="text"
                                name="order_number"
                                class="form-control"
                                value="{{ old('order_number') }}"
                                placeholder="Example: PTB-TVUTQTIKAY"
                                required
                            >
                            @error('order_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Enter your checkout email"
                                required
                            >
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Track Order
                        </button>
                    </form>

                </div>
            </div>

            @isset($order)

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Order Information</h4>

                        <p>
                            <strong>Order Number:</strong>
                            {{ $order->order_number }}
                        </p>

                        <p>
                            <strong>Customer:</strong>
                            {{ $order->customer->name }}
                        </p>

                        <p>
                            <strong>Order Date:</strong>
                            {{ $order->created_at?->format('d M Y') ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Total:</strong>
                            Rs. {{ number_format($order->total_amount, 2) }}
                        </p>

                        <hr>

                        <h5 class="fw-bold">Current Delivery Status</h5>

                        @php
                            $statuses = [
                                'placed',
                                'confirmed',
                                'processing',
                                'shipped',
                                'delivered'
                            ];

                            $currentIndex = array_search($order->status, $statuses);
                        @endphp

                        <div class="list-group mt-3">
                            @foreach($statuses as $index => $status)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ ucfirst($status) }}</span>

                                    @if($currentIndex !== false && $index <= $currentIndex)
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

            @endisset

        </div>
    </div>

</div>
