@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        
        <!-- Back Link -->
        <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center mb-3">
            <i class="bi bi-arrow-left me-2"></i> Back to Orders
        </a>

        <!-- Card Container -->
        <div class="card premium-card border-0 shadow-sm p-3 p-md-4">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-cart-plus"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Create Order</h3>
                    <p class="text-muted small">Log new commercial transactions to activate secondary push configurations.</p>
                </div>

                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf

                    <!-- Customer Select Input -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Assign Customer Target</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-person-check"></i></span>
                            <select name="customer_id" class="form-select bg-light border-start-0 rounded-end-3 py-2" required>
                                <option value="" disabled selected hidden>Choose customer...</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Product Name Input -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Product Designation</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-box-seam"></i></span>
                            <input 
                                type="text" 
                                name="product_name" 
                                class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                placeholder="e.g. Premium SaaS Subscription" 
                                required
                            >
                        </div>
                    </div>

                    <!-- Quantity & Price Side-By-Side Grid Block -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Quantity</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-hash"></i></span>
                                <input 
                                    type="number" 
                                    name="quantity" 
                                    class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                    placeholder="1" 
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
                                    placeholder="0.00" 
                                    min="0"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Action Trigger -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-premium w-100 py-2.5 shadow-sm fw-bold">
                            <i class="bi bi-bag-plus me-2"></i> Initialize Order Entry
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection