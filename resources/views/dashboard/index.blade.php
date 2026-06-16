@extends('layouts.app')

@section('content')

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="fw-bold mb-0">System Overview</h2>
        <p class="text-muted">Welcome back! Here is what's happening today.</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-white shadow-sm border rounded-pill px-4">
            <i class="bi bi-download me-2"></i> Export Report
        </button>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-md-4">
        <div class="card premium-card p-3">
            <div class="card-body">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h6 class="text-uppercase text-muted fw-bold small">Total Customers</h6>
                <h2 class="fw-bold mb-0">{{ $customers }}</h2>
                <small class="text-success fw-semibold mt-2 d-block">
                    <i class="bi bi-arrow-up-short"></i> 12% increase
                </small>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card premium-card p-3">
            <div class="card-body">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h6 class="text-uppercase text-muted fw-bold small">Active Orders</h6>
                <h2 class="fw-bold mb-0">{{ $orders }}</h2>
                <small class="text-muted fw-semibold mt-2 d-block">
                    Last 24 hours
                </small>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card premium-card p-3 border-start border-success border-4">
            <div class="card-body">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <h6 class="text-uppercase text-muted fw-bold small">Notifications Sent</h6>
                <h2 class="fw-bold mb-0">{{ $notifications }}</h2>
                <small class="text-success fw-semibold mt-2 d-block">
                    99.8% Success Rate
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-lg-8">
        <div class="card premium-card shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Recent WhatsApp Activity</h5>
            </div>
            <div class="table-responsive p-3">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Recipient</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>+92 300 1234567</td>
                            <td><span class="badge bg-success-subtle text-success px-3 rounded-pill">Delivered</span></td>
                            <td class="text-muted small">2 mins ago</td>
                        </tr>
                        <tr>
                            <td>+92 312 9876543</td>
                            <td><span class="badge bg-warning-subtle text-warning px-3 rounded-pill">Pending</span></td>
                            <td class="text-muted small">15 mins ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card premium-card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-4">Quick Tools</h5>
                <div class="d-grid gap-3">
                    <button class="btn btn-outline-dark text-start py-3 px-3 rounded-4">
                        <i class="bi bi-chat-left-dots me-2"></i> Custom Broadcast
                    </button>
                    <button class="btn btn-outline-dark text-start py-3 px-3 rounded-4">
                        <i class="bi bi-gear me-2"></i> API Settings
                    </button>
                    <button class="btn btn-outline-dark text-start py-3 px-3 rounded-4">
                        <i class="bi bi-question-circle me-2"></i> System Help
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection