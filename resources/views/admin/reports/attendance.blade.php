@extends('layouts.admin')

@section('title', 'Attendance Report')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Attendance Report</h3>
            <p class="text-muted">Attendance analytics and per-student breakdown</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-funnel me-2"></i>Filter Attendance</h6>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batch</label>
                        <select name="batch_id" class="form-select">
                            <option value="">All Batches</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}" {{ $batchId == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_name }} — {{ $batch->course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i> Apply
                        </button>
                        <a href="{{ route('reports.attendance') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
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
                    <i class="bi bi-journal-check fs-2 text-primary mb-2"></i>
                    <h4 class="fw-bold mb-0">{{ $totalRecords }}</h4>
                    <p class="text-muted mb-0 small">Total Records</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-check-circle-fill fs-2 text-success mb-2"></i>
                    <h4 class="fw-bold mb-0 text-success">{{ $totalPresent }}</h4>
                    <p class="text-muted mb-0 small">Present</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-x-circle-fill fs-2 text-danger mb-2"></i>
                    <h4 class="fw-bold mb-0 text-danger">{{ $totalAbsent }}</h4>
                    <p class="text-muted mb-0 small">Absent</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <i class="bi bi-clock-fill fs-2 text-warning mb-2"></i>
                    <h4 class="fw-bold mb-0 text-warning">{{ $totalLate }}</h4>
                    <p class="text-muted mb-0 small">Late</p>
                </div>
            </div>
        </div>
    </div>

    @if($totalRecords > 0)
    {{-- Attendance rate bar --}}
    @php
        $presentPct = round(($totalPresent / $totalRecords) * 100);
        $absentPct  = round(($totalAbsent  / $totalRecords) * 100);
        $latePct    = round(($totalLate    / $totalRecords) * 100);
    @endphp
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-semibold small">Attendance Rate</span>
                <span class="fw-bold text-success">{{ $presentPct }}% Present</span>
            </div>
            <div class="progress" style="height:14px; border-radius:8px;">
                <div class="progress-bar bg-success" style="width:{{ $presentPct }}%"
                     data-bs-toggle="tooltip" title="Present: {{ $totalPresent }}"></div>
                <div class="progress-bar bg-warning" style="width:{{ $latePct }}%"
                     data-bs-toggle="tooltip" title="Late: {{ $totalLate }}"></div>
                <div class="progress-bar bg-danger" style="width:{{ $absentPct }}%"
                     data-bs-toggle="tooltip" title="Absent: {{ $totalAbsent }}"></div>
            </div>
            <div class="d-flex gap-4 mt-2">
                <small><span class="badge bg-success">Present {{ $presentPct }}%</span></small>
                <small><span class="badge bg-warning text-dark">Late {{ $latePct }}%</span></small>
                <small><span class="badge bg-danger">Absent {{ $absentPct }}%</span></small>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4 mb-4">

        {{-- Donut Chart --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-pie-chart-fill me-2 text-primary"></i>Status Breakdown
                    </h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    @if($totalRecords > 0)
                        <canvas id="attendanceDonut" height="220"></canvas>
                    @else
                        <p class="text-muted">No data for this period.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Per-Student Summary --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>Per-Student Summary
                    </h6>
                </div>
                <div class="card-body table-responsive" style="max-height:350px; overflow-y:auto;">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th class="text-success">Present</th>
                                <th class="text-warning">Late</th>
                                <th class="text-danger">Absent</th>
                                <th>Total</th>
                                <th>Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentSummary as $i => $row)
                                @php
                                    $rate = $row['total'] > 0 ? round(($row['present'] / $row['total']) * 100) : 0;
                                @endphp
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">
                                        {{ $row['student']?->user?->name ?? '—' }}
                                    </td>
                                    <td><span class="badge bg-success">{{ $row['present'] }}</span></td>
                                    <td><span class="badge bg-warning text-dark">{{ $row['late'] }}</span></td>
                                    <td><span class="badge bg-danger">{{ $row['absent'] }}</span></td>
                                    <td>{{ $row['total'] }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <div class="progress flex-grow-1" style="height:6px;min-width:60px;">
                                                <div class="progress-bar {{ $rate >= 75 ? 'bg-success' : ($rate >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                                     style="width:{{ $rate }}%"></div>
                                            </div>
                                            <small>{{ $rate }}%</small>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">
                                        No records for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- Daily breakdown table --}}
    @if($dailyStats->count())
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Daily Breakdown
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th class="text-success">Present</th>
                        <th class="text-warning">Late</th>
                        <th class="text-danger">Absent</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailyStats as $date => $records)
                        @php
                            $present = $records->where('status','Present')->sum('count');
                            $late    = $records->where('status','Late')->sum('count');
                            $absent  = $records->where('status','Absent')->sum('count');
                            $total   = $present + $late + $absent;
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($date)->format('D, d M Y') }}</td>
                            <td><span class="badge bg-success">{{ $present }}</span></td>
                            <td><span class="badge bg-warning text-dark">{{ $late }}</span></td>
                            <td><span class="badge bg-danger">{{ $absent }}</span></td>
                            <td>{{ $total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

<script>
@if($totalRecords > 0)
new Chart(document.getElementById('attendanceDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Late', 'Absent'],
        datasets: [{
            data: [{{ $totalPresent }}, {{ $totalLate }}, {{ $totalAbsent }}],
            backgroundColor: ['#22c55e','#f59e0b','#ef4444'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
        },
        cutout: '65%',
    }
});
@endif

// Init tooltips
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el);
});
</script>

@endsection
