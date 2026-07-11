@extends('layouts.admin')

@section('title', 'Student Report')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Student Report</h3>
            <p class="text-muted">Enrollment statistics and student analytics</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-people-fill fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Students</p>
                        <h4 class="fw-bold mb-0">{{ $totalStudents }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-person-check-fill fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Active Students</p>
                        <h4 class="fw-bold mb-0 text-success">{{ $activeStudents }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="bi bi-person-x-fill fs-4 text-danger"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Inactive Students</p>
                        <h4 class="fw-bold mb-0 text-danger">{{ $inactiveStudents }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        {{-- Monthly Enrollment Chart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>
                        Monthly Enrollment ({{ now()->year }})
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="enrollmentChart" height="100"></canvas>
                </div>
            </div>
        </div>

        {{-- Students by Course --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-book-half me-2 text-primary"></i>
                        Students by Course
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($byCourse as $course)
                        @php
                            $pct = $totalStudents > 0 ? round(($course->students_count / $totalStudents) * 100) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-semibold text-truncate" style="max-width:65%;">{{ $course->course_name }}</small>
                                <small class="text-muted">{{ $course->students_count }} ({{ $pct }}%)</small>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-primary" style="width:{{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center mt-4">No course data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-funnel me-2"></i>Filter Students</h6>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Course</label>
                        <select name="course_id" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $courseId == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Joining From</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Joining To</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('reports.students') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Student List --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="fw-semibold mb-0">Student List</h6>
            <span class="badge bg-primary">{{ $students->total() }} record(s)</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $student->user->name }}</div>
                                <small class="text-muted">{{ $student->user->email }}</small>
                            </td>
                            <td>{{ $student->roll_no }}</td>
                            <td>{{ $student->course->course_name }}</td>
                            <td>{{ $student->batch?->batch_name ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($student->joining_date)->format('d M Y') }}</td>
                            <td>
                                @if($student->user->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No students found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-end mt-3">
                {{ $students->links() }}
            </div>
        </div>
    </div>

</div>

<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const enrollmentData = @json($enrollmentChart);

new Chart(document.getElementById('enrollmentChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'New Enrollments',
            data: enrollmentData,
            backgroundColor: 'rgba(37,99,235,0.7)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});
</script>

@endsection
