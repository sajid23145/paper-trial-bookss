
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Customer Orders</h2>
            <p class="text-muted mb-0">View and manage customer orders.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $order->order_number }}
                                </td>

                                <td>
                                    {{ $order->customer?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $order->created_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    Rs. {{ number_format($order->total_amount, 2) }}
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'placed' => 'secondary',
                                            'confirmed' => 'info',
                                            'processing' => 'primary',
                                            'shipped' => 'warning',
                                            'delivered' => 'success',
                                        ];

                                        $statusColor = $statusColors[$order->status] ?? 'secondary';
                                    @endphp

                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="btn btn-sm btn-primary">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No customer orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>

