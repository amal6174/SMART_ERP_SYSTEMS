@extends('layouts.admin')

@section('title', 'Fee Report')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Fee Report</h3>
            <p class="text-muted">Fee collection analytics and outstanding dues</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    {{-- Date Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-funnel me-2"></i>Filter by Date Range</h6>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Apply
                        </button>
                        <a href="{{ route('reports.fees') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-cash-coin fs-2 text-success mb-2"></i>
                    <h4 class="fw-bold mb-0 text-success">₹{{ number_format($totalCollected, 2) }}</h4>
                    <p class="text-muted mb-0 small">Collected (in range)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-exclamation-triangle-fill fs-2 text-danger mb-2"></i>
                    <h4 class="fw-bold mb-0 text-danger">₹{{ number_format($totalDue, 2) }}</h4>
                    <p class="text-muted mb-0 small">Total Outstanding Due</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-receipt fs-2 text-primary mb-2"></i>
                    <h4 class="fw-bold mb-0 text-primary">{{ $totalRecords }}</h4>
                    <p class="text-muted mb-0 small">Transactions (in range)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-people-fill fs-2 text-warning mb-2"></i>
                    <h4 class="fw-bold mb-0 text-warning">{{ $studentsWithDue->count() }}</h4>
                    <p class="text-muted mb-0 small">Students with Dues</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        {{-- Monthly Collection Bar Chart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bar-chart-fill me-2 text-success"></i>
                        Monthly Fee Collection ({{ now()->year }})
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="feeChart" height="110"></canvas>
                </div>
            </div>
        </div>

        {{-- Payment Method Breakdown --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-pie-chart-fill me-2 text-success"></i>
                        Payment Methods
                    </h6>
                </div>
                <div class="card-body">
                    @if($byMethod->count())
                        <canvas id="methodChart" height="180"></canvas>
                        <hr>
                        @foreach($byMethod as $method)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-capitalize fw-semibold">
                                    <i class="bi bi-circle-fill me-1" style="font-size:8px;"></i>
                                    {{ $method->payment_method ?? 'Unknown' }}
                                </span>
                                <div class="text-end">
                                    <div class="fw-semibold">₹{{ number_format($method->total, 2) }}</div>
                                    <small class="text-muted">{{ $method->count }} txn(s)</small>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center mt-4">No payment data for this period.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        {{-- Students with Dues --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-exclamation-circle me-2 text-danger"></i>Outstanding Dues
                    </h6>
                    <span class="badge bg-danger">{{ $studentsWithDue->count() }}</span>
                </div>
                <div class="card-body table-responsive" style="max-height:380px; overflow-y:auto;">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Paid</th>
                                <th>Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentsWithDue as $i => $student)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $student->user->name }}</div>
                                        <small class="text-muted">{{ $student->roll_no }}</small>
                                    </td>
                                    <td>{{ $student->course->course_name }}</td>
                                    <td class="text-success fw-semibold">
                                        ₹{{ number_format($student->total_paid, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-danger fs-6">
                                            ₹{{ number_format($student->total_due, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-emoji-smile text-success fs-3 d-block mb-1"></i>
                                        All fees are cleared!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Recent Payments (in range)
                    </h6>
                </div>
                <div class="card-body table-responsive" style="max-height:380px; overflow-y:auto;">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments as $i => $payment)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $payment->student->user->name }}</div>
                                        <small class="text-muted">{{ $payment->student->course->course_name }}</small>
                                    </td>
                                    <td class="text-success fw-semibold">
                                        ₹{{ number_format($payment->paid_amount, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary text-capitalize">
                                            {{ $payment->payment_method ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $payment->payment_date?->format('d M Y') ?? '—' }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No payments in this date range.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
// Monthly fee bar chart
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
new Chart(document.getElementById('feeChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Fees Collected (₹)',
            data: @json($feeChart),
            backgroundColor: 'rgba(34,197,94,0.7)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Payment method doughnut
@if($byMethod->count())
new Chart(document.getElementById('methodChart'), {
    type: 'doughnut',
    data: {
        labels: @json($byMethod->pluck('payment_method')->map(fn($m) => ucfirst($m ?? 'Unknown'))),
        datasets: [{
            data: @json($byMethod->pluck('total')),
            backgroundColor: ['#2563eb','#22c55e','#f59e0b','#ef4444','#8b5cf6'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        cutout: '60%',
    }
});
@endif
</script>

@endsection
