@extends('layouts.admin')

@section('title', 'Due Fees')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Due Fees</h3>
            <p class="text-muted">Students with outstanding fee balance</p>
        </div>
        <a href="{{ route('fees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i> Collect Fee
        </a>
    </div>

    @if($students->isEmpty())
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-emoji-smile fs-1 text-success mb-3 d-block"></i>
                <h5>All fees are cleared!</h5>
                <p class="text-muted">No students have outstanding dues.</p>
            </div>
        </div>
    @else
        <div class="card shadow border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Students with Dues</h5>
                <span class="badge bg-danger fs-6">{{ $students->count() }} Student(s)</span>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Total Fee</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Last Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            @php
                                $totalFee   = $student->fees->max('total_fee') ?? 0;
                                $paidAmount = $student->fees->sum('paid_amount');
                                $dueAmount  = max(0, $totalFee - $paidAmount);
                                $lastPayment = $student->fees->sortByDesc('created_at')->first();
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $student->user->name }}</div>
                                    <small class="text-muted">{{ $student->user->email }}</small>
                                </td>
                                <td>{{ $student->course->course_name }}</td>
                                <td>₹{{ number_format($totalFee, 2) }}</td>
                                <td class="text-success fw-semibold">₹{{ number_format($paidAmount, 2) }}</td>
                                <td>
                                    <span class="badge bg-danger fs-6">₹{{ number_format($dueAmount, 2) }}</span>
                                </td>
                                <td>
                                    {{ $lastPayment && $lastPayment->payment_date
                                        ? $lastPayment->payment_date->format('d M Y')
                                        : 'No payment yet' }}
                                </td>
                                <td>
                                    <a href="{{ route('fees.show', $student->id) }}"
                                       class="btn btn-info btn-sm" title="View History">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('fees.create', ['student_id' => $student->id]) }}"
                                       class="btn btn-success btn-sm" title="Collect Payment">
                                        <i class="bi bi-cash-coin"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>

@endsection
