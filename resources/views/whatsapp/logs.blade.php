@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="row mb-4 align-items-center g-3">
    <div class="col-sm-6">
        <h2 class="fw-bold mb-0">System Broadcast Logs</h2>
        <p class="text-muted small mb-0">Review live status metrics and payload histories for automated alerts.</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <button onclick="window.location.reload();" class="btn btn-white shadow-sm border rounded-pill px-4">
            <i class="bi bi-arrow-clockwise me-2"></i> Refresh Stream
        </button>
    </div>
</div>

<!-- Table Card Container -->
<div class="card premium-card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark" style="background-color: var(--dark-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fs-7 tracking-wider" style="width: 80px;">ID</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider" style="width: 180px;">Recipient</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Message Payload</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider" style="width: 140px;">Delivery Status</th>
                        <th class="pe-4 py-3 text-uppercase fs-7 tracking-wider" style="width: 180px;">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <!-- Log ID -->
                        <td class="ps-4 fw-semibold text-muted">#{{ $log->id }}</td>
                        
                        <!-- Phone Target -->
                        <td>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-monospace">
                                <i class="bi bi-telephone-outbound text-secondary me-1"></i> {{ $log->phone }}
                            </span>
                        </td>
                        
                        <!-- Message Body with Clean Terminal Look -->
                        <td>
                            <div class="p-2 rounded bg-light border-start border-3 border-secondary font-monospace text-dark small" 
                                 style="max-width: 450px; max-height: 80px; overflow-y: auto; white-space: pre-wrap; font-size: 0.85rem; line-height: 1.4;">
                                {{ $log->message }}
                            </div>
                        </td>
                        
                        <!-- Dynamic Status Badging -->
                        <td>
                            @if(strtolower($log->status) === 'sent' || strtolower($log->status) === 'delivered')
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center">
                                    <span class="p-1 bg-success rounded-circle me-1.5 animate-pulse"></span> Delivered
                                </span>
                            @elseif(strtolower($log->status) === 'failed')
                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center">
                                    <span class="p-1 bg-danger rounded-circle me-1.5"></span> Failed
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center">
                                    <span class="p-1 bg-warning rounded-circle me-1.5"></span> Pending
                                </span>
                            @endif
                        </td>
                        
                        <!-- Timestamp -->
                        <td class="pe-4 text-muted small font-monospace">
                            <i class="bi bi-clock me-1"></i> {{ $log->sent_at }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-terminal-x fs-2 d-block mb-2 text-opacity-20"></i>
                            No logging data has passed through the network socket yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Custom Embedded Micro-Animation Styles for Status Dots -->
<style>
    .animate-pulse {
        animation: pulse-animation 2s infinite;
    }
    @keyframes pulse-animation {
        0% { opacity: 0.4; }
        50% { opacity: 1; }
        100% { opacity: 0.4; }
    }
    .fs-7 { font-size: 0.75rem; }
    .tracking-wider { letter-spacing: 0.05em; }
</style>

@endsection