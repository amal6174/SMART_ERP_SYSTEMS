@extends('layouts.trainer')
@section('title', 'Student Profile')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Student Profile</h3>
            <p class="text-muted mb-0">{{ $student->user->name }}</p>
        </div>
        <a href="{{ route('trainer.students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">

        {{-- Profile Card --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center
                                text-white fw-bold mx-auto mb-3"
                         style="width:72px;height:72px;font-size:28px;">
                        {{ strtoupper(substr($student->user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $student->user->name }}</h5>
                    <p class="text-muted small mb-2">{{ $student->user->email }}</p>
                    @if($student->user->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                    <hr>
                    <table class="table table-sm table-borderless text-start mb-0">
                        <tr>
                            <td class="text-muted small">Roll No</td>
                            <td class="fw-semibold small">{{ $student->roll_no }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Course</td>
                            <td class="fw-semibold small">{{ $student->course->course_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Batch</td>
                            <td class="fw-semibold small">{{ $student->batch?->batch_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Phone</td>
                            <td class="fw-semibold small">{{ $student->user->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Joined</td>
                            <td class="fw-semibold small">
                                {{ \Carbon\Carbon::parse($student->joining_date)->format('d M Y') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Attendance Stats + History --}}
        <div class="col-md-8">

            {{-- Stat cards --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h4 class="fw-bold mb-0">{{ $total }}</h4>
                        <small class="text-muted">Total</small>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h4 class="fw-bold mb-0 text-success">{{ $present }}</h4>
                        <small class="text-muted">Present</small>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h4 class="fw-bold mb-0 text-danger">{{ $absent }}</h4>
                        <small class="text-muted">Absent</small>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h4 class="fw-bold mb-0 text-warning">{{ $late }}</h4>
                        <small class="text-muted">Late</small>
                    </div>
                </div>
            </div>

            {{-- Attendance Rate --}}
            @if($total > 0)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold">Attendance Rate</span>
                            <span class="fw-bold {{ $rate >= 75 ? 'text-success' : 'text-danger' }}">{{ $rate }}%</span>
                        </div>
                        <div class="progress" style="height:10px;border-radius:8px;">
                            <div class="progress-bar {{ $rate >= 75 ? 'bg-success' : ($rate >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                 style="width:{{ $rate }}%"></div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Attendance Records --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">Attendance History</h6>
                </div>
                <div class="card-body table-responsive" style="max-height:320px;overflow-y:auto;">
                    <table class="table table-hover align-middle table-sm mb-0">
                        <thead class="table-light sticky-top">
                            <tr><th>#</th><th>Date</th><th>Status</th><th>Remarks</th></tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $i => $att)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $att->attendance_date->format('D, d M Y') }}</td>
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
                                <tr><td colspan="4" class="text-center text-muted py-3">No records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
