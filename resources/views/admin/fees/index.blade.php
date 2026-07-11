@extends('layouts.admin')

@section('title', 'Fee Records')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Fee Management</h3>
            <p class="text-muted">Track all fee payments</p>
        </div>
        <a href="{{ route('fees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i> Collect Fee
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-cash-coin fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Collected</p>
                        <h5 class="fw-bold mb-0">₹{{ number_format($fees->sum('paid_amount'), 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="bi bi-exclamation-circle fs-4 text-danger"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Due</p>
                        <h5 class="fw-bold mb-0">₹{{ number_format($fees->sum('due_amount'), 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-receipt fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Records</p>
                        <h5 class="fw-bold mb-0">{{ $fees->total() }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Payment Records</h5>
                </div>
                <div class="col-md-6">
                    <form method="GET">
                        <div class="input-group">
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   class="form-control"
                                   placeholder="Search by name, email or roll no...">
                            <button class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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
                        <th>Student</th>
                        <th>Course</th>
                        <th>Total Fee</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fees as $fee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $fee->student->user->name }}</div>
                                <small class="text-muted">{{ $fee->student->roll_no }}</small>
                            </td>
                            <td>{{ $fee->student->course->course_name }}</td>
                            <td>₹{{ number_format($fee->total_fee, 2) }}</td>
                            <td class="text-success fw-semibold">₹{{ number_format($fee->paid_amount, 2) }}</td>
                            <td class="text-danger fw-semibold">₹{{ number_format($fee->due_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-secondary text-capitalize">
                                    {{ $fee->payment_method ?? '—' }}
                                </span>
                            </td>
                            <td>{{ $fee->payment_date ? $fee->payment_date->format('d M Y') : '—' }}</td>
                            <td>
                                @if($fee->due_amount <= 0)
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">Partial</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('fees.show', $fee->student_id) }}"
                                   class="btn btn-info btn-sm" title="Payment History">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('fees.destroy', $fee->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this fee record?')">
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
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No fee records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $fees->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
