@extends('layouts.trainer')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong></p>
        </div>
        <a href="{{ route('trainer.attendance.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Mark Attendance
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(37,99,235,.1);">
                        <i class="bi bi-collection-fill fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">My Batches</p>
                        <h4 class="fw-bold mb-0">{{ $totalBatches }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(34,197,94,.1);">
                        <i class="bi bi-people-fill fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">My Students</p>
                        <h4 class="fw-bold mb-0">{{ $totalStudents }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(245,158,11,.1);">
                        <i class="bi bi-check-circle-fill fs-4 text-warning"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Present This Month</p>
                        <h4 class="fw-bold mb-0 text-success">{{ $presentThisMonth }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(239,68,68,.1);">
                        <i class="bi bi-x-circle-fill fs-4 text-danger"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Absent This Month</p>
                        <h4 class="fw-bold mb-0 text-danger">{{ $absentThisMonth }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Attendance Chart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>
                        Monthly Present Count ({{ now()->year }})
                    </h6>
                </div>
                <div class="card-body">
                    <div id="attendanceChart"></div>
                </div>
            </div>
        </div>

        {{-- My Batches Quick List --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between">
                    <h6 class="fw-semibold mb-0"><i class="bi bi-collection me-2 text-primary"></i>My Batches</h6>
                    <a href="{{ route('trainer.batches.index') }}" class="small text-primary">View all</a>
                </div>
                <div class="card-body p-0">
                    @forelse($batches as $batch)
                        <a href="{{ route('trainer.batches.show', $batch->id) }}"
                           class="list-group-item list-group-item-action px-3 py-3 border-bottom text-decoration-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $batch->batch_name }}</div>
                                    <small class="text-muted">{{ $batch->course->course_name }} · {{ $batch->students->count() }} students</small>
                                </div>
                                @if($batch->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="text-center text-muted py-4 px-3">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No batches assigned yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Attendance --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between">
            <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Attendance</h6>
            <a href="{{ route('trainer.attendance.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Student</th>
                        <th>Batch</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendance as $att)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold small">{{ $att->student->user->name }}</div>
                            </td>
                            <td><small class="text-muted">{{ $att->batch->batch_name }}</small></td>
                            <td><small>{{ $att->attendance_date->format('d M Y') }}</small></td>
                            <td>
                                @if($att->status === 'Present')
                                    <span class="badge bg-success">Present</span>
                                @elseif($att->status === 'Absent')
                                    <span class="badge bg-danger">Absent</span>
                                @else
                                    <span class="badge bg-warning text-dark">Late</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No attendance records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
new ApexCharts(document.getElementById('attendanceChart'), {
    series: [{ name: 'Present', data: @json($attendanceChart) }],
    chart: { type: 'bar', height: 280, toolbar: { show: false } },
    plotOptions: { bar: { borderRadius: 5, columnWidth: '50%' } },
    colors: ['#2563eb'],
    dataLabels: { enabled: false },
    xaxis: {
        categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        labels: { style: { colors: '#6b7280', fontSize: '12px' } }
    },
    yaxis: { min: 0, tickAmount: 4, labels: { style: { colors: '#6b7280' } } },
    grid: { borderColor: '#f1f5f9' },
    tooltip: { y: { formatter: v => v + ' present' } }
}).render();
</script>
@endpush
@endsection
