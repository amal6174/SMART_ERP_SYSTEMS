@extends('layouts.trainer')
@section('title', 'My Batches')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">My Batches</h3>
            <p class="text-muted">All batches assigned to you</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }} <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($batches as $batch)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">{{ $batch->batch_name }}</h6>
                        @if($batch->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted small">Course</td>
                                <td class="fw-semibold small">{{ $batch->course->course_name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Code</td>
                                <td class="fw-semibold small">{{ $batch->batch_code }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Timing</td>
                                <td class="fw-semibold small">{{ $batch->timing ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Start</td>
                                <td class="fw-semibold small">
                                    {{ $batch->start_date ? \Carbon\Carbon::parse($batch->start_date)->format('d M Y') : '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted small">End</td>
                                <td class="fw-semibold small">
                                    {{ $batch->end_date ? \Carbon\Carbon::parse($batch->end_date)->format('d M Y') : '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Students</td>
                                <td class="fw-semibold small">
                                    <span class="badge bg-primary">{{ $batch->students->count() }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer bg-white d-flex gap-2">
                        <a href="{{ route('trainer.batches.show', $batch->id) }}"
                           class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-eye me-1"></i> View Students
                        </a>
                        <a href="{{ route('trainer.attendance.create', ['batch_id' => $batch->id, 'attendance_date' => now()->toDateString()]) }}"
                           class="btn btn-sm btn-success flex-fill">
                            <i class="bi bi-calendar-check me-1"></i> Mark
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                        <h5 class="text-muted">No batches assigned yet.</h5>
                        <p class="text-muted small">Contact the admin to assign batches to your profile.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
