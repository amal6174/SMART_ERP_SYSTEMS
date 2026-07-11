@extends('layouts.student')
@section('title','My Fees')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">My Fees</h3>
        <p class="text-muted">View your fee payment history and balance</p>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-wallet2 fs-2 mb-2" style="color:#667eea;"></i>
                    <h4 class="fw-bold mb-0">₹{{ number_format($totalFee, 2) }}</h4>
                    <small class="text-muted">Total Course Fee</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-check-circle-fill fs-2 text-success mb-2"></i>
                    <h4 class="fw-bold mb-0 text-success">₹{{ number_format($paidAmount, 2) }}</h4>
                    <small class="text-muted">Total Paid</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-exclamation-triangle-fill fs-2 text-danger mb-2"></i>
                    <h4 class="fw-bold mb-0 text-danger">₹{{ number_format($dueAmount, 2) }}</h4>
                    <small class="text-muted">Outstanding Due</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Bar --}}
    @if($totalFee > 0)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-semibold small">Fee Payment Progress</span>
                <span class="fw-bold" style="color:#667eea;">{{ $paidPct }}% Paid</span>
            </div>
            <div class="progress" style="height:14px;border-radius:8px;">
                <div class="progress-bar" style="width:{{ $paidPct }}%;background:linear-gradient(135deg,#667eea,#764ba2);"></div>
            </div>
            @if($dueAmount <= 0)
                <small class="text-success mt-1 d-block"><i class="bi bi-check-circle me-1"></i>All fees cleared!</small>
            @else
                <small class="text-danger mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>₹{{ number_format($dueAmount, 2) }} remaining</small>
            @endif
        </div>
    </div>
    @endif

    {{-- Payment Method Breakdown --}}
    @if($byMethod->count())
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-credit-card me-2" style="color:#667eea;"></i>Payment Methods Used</h6>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-3">
                @foreach($byMethod as $method => $data)
                    <div class="border rounded-3 px-3 py-2 text-center">
                        <div class="fw-bold">₹{{ number_format($data['total'], 2) }}</div>
                        <small class="text-muted text-capitalize">{{ $method ?? 'Unknown' }}</small>
                        <div><span class="badge bg-secondary">{{ $data['count'] }} txn(s)</span></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Transactions Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-receipt me-2" style="color:#667eea;"></i>Payment History</h6>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="ps-3">#</th><th>Date</th><th>Amount Paid</th><th>Due After</th><th>Method</th><th>Status</th><th>Remarks</th></tr>
                </thead>
                <tbody>
                    @forelse($fees as $i => $fee)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td class="small">{{ $fee->payment_date ? $fee->payment_date->format('d M Y') : '—' }}</td>
                            <td class="fw-semibold text-success">₹{{ number_format($fee->paid_amount, 2) }}</td>
                            <td class="text-danger">₹{{ number_format($fee->due_amount, 2) }}</td>
                            <td><span class="badge bg-secondary text-capitalize">{{ $fee->payment_method ?? '—' }}</span></td>
                            <td>
                                @if($fee->due_amount <= 0)
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">Partial</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $fee->remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>No payment records yet.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
