@extends('layouts.trainer')
@section('title', $batch->batch_name . ' — Students')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">{{ $batch->batch_name }}</h3>
            <p class="text-muted mb-0">{{ $batch->course->course_name }} &mdash; {{ $batch->students->count() }} students</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainer.attendance.create', ['batch_id' => $batch->id, 'attendance_date' => now()->toDateString()]) }}"
               class="btn btn-success">
                <i class="bi bi-calendar-check me-1"></i> Mark Attendance
            </a>
            <a href="{{ route('trainer.batches.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Batch Info --}}
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Batch Code</small>
                            <strong>{{ $batch->batch_code }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Timing</small>
                            <strong>{{ $batch->timing ?? '—' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Capacity</small>
                            <strong>{{ $batch->capacity ?? '—' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Start Date</small>
                            <strong>{{ $batch->start_date ? \Carbon\Carbon::parse($batch->start_date)->format('d M Y') : '—' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">End Date</small>
                            <strong>{{ $batch->end_date ? \Carbon\Carbon::parse($batch->end_date)->format('d M Y') : '—' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Status</small>
                            @if($batch->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Students with Attendance Summary --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0">Students &amp; Attendance Summary</h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Roll No</th>
                        <th class="text-success">Present</th>
                        <th class="text-warning">Late</th>
                        <th class="text-danger">Absent</th>
                        <th>Total</th>
                        <th>Rate</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studentStats as $i => $row)
                        @php $rate = $row['total'] > 0 ? round(($row['present'] / $row['total']) * 100) : 0; @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $row['student']->user->name }}</div>
                                <small class="text-muted">{{ $row['student']->user->email }}</small>
                            </td>
                            <td>{{ $row['student']->roll_no }}</td>
                            <td><span class="badge bg-success">{{ $row['present'] }}</span></td>
                            <td><span class="badge bg-warning text-dark">{{ $row['late'] }}</span></td>
                            <td><span class="badge bg-danger">{{ $row['absent'] }}</span></td>
                            <td>{{ $row['total'] }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <div class="progress flex-grow-1" style="height:6px;min-width:55px;">
                                        <div class="progress-bar {{ $rate >= 75 ? 'bg-success' : ($rate >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                             style="width:{{ $rate }}%"></div>
                                    </div>
                                    <small>{{ $rate }}%</small>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('trainer.students.show', $row['student']->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No students in this batch.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
