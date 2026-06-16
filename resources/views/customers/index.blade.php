@extends('layouts.app')

@section('content')

<div class="row mb-4 align-items-center g-3">
    <div class="col-sm-6">
        <h2 class="fw-bold mb-0">Customers</h2>
        <p class="text-muted small mb-0">Manage your contacts and notification targets.</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <a href="{{ route('customers.create') }}" class="btn btn-premium shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> Add Customer
        </a>
    </div>
</div>

<div class="card premium-card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark" style="background-color: var(--dark-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fs-7 tracking-wider">ID</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Name</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Phone</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Email</th>
                        <th class="pe-4 py-3 text-end text-uppercase fs-7 tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">#{{ $customer->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-light p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="bi bi-person text-secondary"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $customer->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-monospace">
                                <i class="bi bi-whatsapp text-success me-1"></i> {{ $customer->phone }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $customer->email }}</td>
                        <td class="pe-4 text-end">
                            <button class="btn btn-sm btn-outline-secondary border-0 rounded-circle" title="View Profile">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success border-0 rounded-circle" title="Send Direct WA">
                                <i class="bi bi-chat-left-text"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2 text-opacity-20"></i>
                            No customers found. Click "Add Customer" to start.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection