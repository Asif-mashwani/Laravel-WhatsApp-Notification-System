@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        
        <!-- Back Link -->
        <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center mb-3">
            <i class="bi bi-arrow-left me-2"></i> Cancel Modifications
        </a>

        <!-- Card Container -->
        <div class="card premium-card border-0 shadow-sm p-3 p-md-4">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="stat-icon bg-dark bg-opacity-10 text-dark mx-auto mb-3">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Edit Order Info</h3>
                    <p class="text-muted small">Update product fields or switch system tracking records manually.</p>
                </div>

                <form method="POST" action="{{ route('orders.update', $order->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Product Name Input -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Product Designation</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-box-seam"></i></span>
                            <input 
                                type="text" 
                                name="product_name" 
                                class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                value="{{ $order->product_name }}"
                                required
                            >
                        </div>
                    </div>

                    <!-- Quantity & Price Grid Block -->
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Quantity</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-hash"></i></span>
                                <input 
                                    type="number" 
                                    name="quantity" 
                                    class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                    value="{{ $order->quantity }}"
                                    min="1"
                                    required
                                >
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Total Price</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-currency-dollar"></i></span>
                                <input 
                                    type="number" 
                                    step="0.01" 
                                    name="total_price" 
                                    class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                    value="{{ $order->total_price }}"
                                    min="0"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Workflow Status Select Dropdown -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Workflow Tracking Status</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-flag"></i></span>
                            <select name="status" class="form-select bg-light border-start-0 rounded-end-3 py-2 fw-semibold" required>
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>✅ Confirmed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Update Action Execution Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark w-100 py-2.5 shadow-sm fw-bold rounded-3" style="background-color: var(--dark-bg);">
                            <i class="bi bi-cloud-arrow-up me-2"></i> Apply System Updates
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection