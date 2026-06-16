@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        
        <a href="{{ route('customers.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center mb-3 transition-all hover-translate-x">
            <i class="bi bi-arrow-left me-2"></i> Back to Customer List
        </a>

        <div class="card premium-card border-0 shadow-sm p-3 p-md-4">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Add Customer</h3>
                    <p class="text-muted small">Register a new client profiles to sync with automated notifications.</p>
                </div>

                <form method="POST" action="{{ route('customers.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Customer Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-person"></i></span>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                placeholder="e.g. John Doe" 
                                required
                                style="font-size: 0.95rem;"
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">WhatsApp Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-telephone"></i></span>
                            <input 
                                type="text" 
                                name="phone" 
                                class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                placeholder="e.g. +923001234567" 
                                required
                                style="font-size: 0.95rem;"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-envelope"></i></span>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                                placeholder="e.g. johndoe@example.com" 
                                required
                                style="font-size: 0.95rem;"
                            >
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-premium w-100 py-2.5 shadow-sm fw-bold">
                            <i class="bi bi-check2-circle me-2"></i> Save Profile
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection