@extends('layouts.trainer')
@section('title', 'Attendance History')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Attendance History</h3>
            <p class="text-muted">All attendance records across your batches</p>
        </div>
        <a href="{{ route('trainer.attendance.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Mark Attendance
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }} <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batch</label>
                        <select name="batch_id" class="form-select">
                            <option value="">All Batches</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}" {{ $batchId == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Date</label>
                        <input type="date" name="attendance_date" class="form-control" value="{{ $date }}">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Filter</button>
                        <a href="{{ route('trainer.attendance.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between">
            <h6 class="fw-semibold mb-0">Attendance Records</h6>
            <span class="badge bg-primary">{{ $attendances->total() }} records</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Student</th>
                        <th>Batch</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="ps-3">{{ $attendances->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $att->student->user->name }}</div>
                                <small class="text-muted">{{ $att->student->roll_no }}</small>
                            </td>
                            <td class="small">{{ $att->batch->batch_name }}</td>
                            <td class="small">{{ $att->attendance_date->format('D, d M Y') }}</td>
                            <td>
                                @if($att->status === 'Present')
                                    <span class="badge bg-success">Present</span>
                                @elseif($att->status === 'Absent')
                                    <span class="badge bg-danger">Absent</span>
                                @else
                                    <span class="badge bg-warning text-dark">Late</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $att->remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $attendances->links() }}
        </div>
    </div>

</div>
@endsection
