@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="row mb-4 align-items-center g-3">
    <div class="col-sm-6">
        <h2 class="fw-bold mb-0">Orders</h2>
        <p class="text-muted small mb-0">Monitor processing workflows and alert pipeline statuses.</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <a href="{{ route('orders.create') }}" class="btn btn-premium shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i> Create Order
        </a>
    </div>
</div>

<!-- Table Card Container -->
<div class="card premium-card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark" style="background-color: var(--dark-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fs-7 tracking-wider">ID</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Customer</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Product Info</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider text-center">Qty</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Total Value</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Status</th>
                        <th class="pe-4 py-3 text-end text-uppercase fs-7 tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">#{{ $order->id }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $order->customer->name ?? 'Unknown Customer' }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-box-seam text-secondary"></i>
                                <span class="text-dark fw-medium">{{ $order->product_name }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-3 fw-normal">
                                {{ $order->quantity }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">${{ number_format($order->total_price, 2) }}</span>
                        </td>
                        <td>
                            @if($order->status === 'confirmed')
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-check2-all me-1"></i> Confirmed
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-clock me-1"></i> Pending
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-outline-dark border-0 rounded-circle" title="Edit Order">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-cart-x fs-2 d-block mb-2 text-opacity-20"></i>
                            No orders generated yet. Get started by clicking "Create Order".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection