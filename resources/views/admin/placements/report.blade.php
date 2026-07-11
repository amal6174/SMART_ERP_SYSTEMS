@extends('layouts.admin')

@section('title', 'Placement Report')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Placement Report</h3>
            <p class="text-muted">Overall placement statistics and analytics</p>
        </div>
        <a href="{{ route('placements.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    {{-- Top Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-briefcase-fill fs-2 text-success mb-2"></i>
                    <h2 class="fw-bold text-success">{{ $totalPlaced }}</h2>
                    <p class="text-muted mb-0">Total Placed</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-hourglass-split fs-2 text-warning mb-2"></i>
                    <h2 class="fw-bold text-warning">{{ $totalUnplaced }}</h2>
                    <p class="text-muted mb-0">In Progress</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-people-fill fs-2 text-primary mb-2"></i>
                    <h2 class="fw-bold text-primary">{{ $totalRecords }}</h2>
                    <p class="text-muted mb-0">Total Records</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Placement % bar --}}
    @if($totalRecords > 0)
        @php $placedPct = round(($totalPlaced / $totalRecords) * 100); @endphp
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold">Overall Placement Rate</span>
                    <span class="fw-bold text-success">{{ $placedPct }}%</span>
                </div>
                <div class="progress" style="height:14px;">
                    <div class="progress-bar bg-success" style="width:{{ $placedPct }}%"></div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- Course-wise breakdown --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-book-half me-2"></i>Course-wise Placement</h6>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Total Students</th>
                                <th>Placed</th>
                                <th>Unplaced</th>
                                <th>Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                @php
                                    $rate = $course->total_students > 0
                                        ? round(($course->placed_count / $course->total_students) * 100)
                                        : 0;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $course->course_name }}</td>
                                    <td>{{ $course->total_students }}</td>
                                    <td><span class="badge bg-success">{{ $course->placed_count }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $course->unplaced_count }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:8px;">
                                                <div class="progress-bar bg-success" style="width:{{ $rate }}%"></div>
                                            </div>
                                            <small class="fw-semibold">{{ $rate }}%</small>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No course data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Companies --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-building me-2"></i>Top Hiring Companies</h6>
                </div>
                <div class="card-body">
                    @forelse($topCompanies as $company)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                                    <i class="bi bi-building text-primary"></i>
                                </div>
                                <span class="fw-semibold">{{ $company->company_name }}</span>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $company->count }} student(s)</span>
                        </div>
                    @empty
                        <p class="text-muted text-center mt-4">No placement data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Placements --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Recent Placements</h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Package</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPlacements as $placement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $placement->student->user->name }}</div>
                                <small class="text-muted">{{ $placement->student->roll_no }}</small>
                            </td>
                            <td>{{ $placement->student->course->course_name }}</td>
                            <td>{{ $placement->company_name }}</td>
                            <td>{{ $placement->position ?? '—' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $placement->package }}</span></td>
                            <td>{{ $placement->placement_date ? $placement->placement_date->format('d M Y') : '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No recent placements.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
