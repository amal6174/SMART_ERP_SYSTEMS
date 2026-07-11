@extends('layouts.admin')

@section('title', 'Payment History')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Payment History</h3>
            <p class="text-muted">Fee records for {{ $student->user->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('fees.create', ['student_id' => $student->id]) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Payment
            </a>
            <a href="{{ route('fees.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Student Profile Card --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-person-fill fs-4 text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ $student->user->name }}</h6>
                            <small class="text-muted">{{ $student->user->email }}</small>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Roll No</td>
                            <td class="fw-semibold">{{ $student->roll_no }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Course</td>
                            <td class="fw-semibold">{{ $student->course->course_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Phone</td>
                            <td class="fw-semibold">{{ $student->user->phone ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Fee Summary --}}
        <div class="col-md-8">
            <div class="row g-3 h-100">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <i class="bi bi-wallet2 fs-3 text-primary mb-2"></i>
                            <p class="text-muted mb-1 small">Total Course Fee</p>
                            <h4 class="fw-bold mb-0">₹{{ number_format($totalFee, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <i class="bi bi-check-circle fs-3 text-success mb-2"></i>
                            <p class="text-muted mb-1 small">Total Paid</p>
                            <h4 class="fw-bold text-success mb-0">₹{{ number_format($paidAmount, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <i class="bi bi-exclamation-triangle fs-3 text-danger mb-2"></i>
                            <p class="text-muted mb-1 small">Outstanding Due</p>
                            <h4 class="fw-bold text-danger mb-0">₹{{ number_format($dueAmount, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Bar --}}
    @if($totalFee > 0)
        @php $percent = min(100, round(($paidAmount / $totalFee) * 100)); @endphp
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-1">
                <small class="text-muted">Fee Collection Progress</small>
                <small class="fw-semibold">{{ $percent }}%</small>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar {{ $percent >= 100 ? 'bg-success' : 'bg-warning' }}"
                     style="width: {{ $percent }}%"></div>
            </div>
        </div>
    @endif

    {{-- Payment History Table --}}
    <div class="card shadow border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Transaction History</h5>
        </div>
        <div class="card-body table-responsive">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Amount Paid</th>
                        <th>Due After</th>
                        <th>Method</th>
                        <th>Remarks</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->fees as $fee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $fee->payment_date ? $fee->payment_date->format('d M Y') : '—' }}</td>
                            <td class="text-success fw-semibold">₹{{ number_format($fee->paid_amount, 2) }}</td>
                            <td class="text-danger">₹{{ number_format($fee->due_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-secondary text-capitalize">
                                    {{ $fee->payment_method ?? '—' }}
                                </span>
                            </td>
                            <td>{{ $fee->remarks ?? '—' }}</td>
                            <td>
                                @if($fee->due_amount <= 0)
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">Partial</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('fees.destroy', $fee->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No payment records yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection
