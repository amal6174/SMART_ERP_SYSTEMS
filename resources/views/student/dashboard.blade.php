@extends('layouts.student')
@section('title','Dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong></p>
        </div>
        <a href="{{ route('student.chatbot.index') }}" class="btn btn-primary">
            <i class="bi bi-robot me-1"></i> AI Assistant
        </a>
    </div>

    @if(!$student)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Your student profile is not fully set up. Please contact the admin.
        </div>
    @else

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(102,126,234,.15);">
                        <i class="bi bi-book-fill fs-4" style="color:#667eea;"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Course</p>
                        <div class="fw-bold small">{{ $student->course->course_name }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(34,197,94,.15);">
                        <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Attendance Rate</p>
                        <h4 class="fw-bold mb-0 {{ $attendRate >= 75 ? 'text-success' : 'text-danger' }}">{{ $attendRate }}%</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(239,68,68,.15);">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Fee Due</p>
                        <h4 class="fw-bold mb-0 text-danger">₹{{ number_format($dueAmount) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:rgba(245,158,11,.15);">
                        <i class="bi bi-briefcase-fill fs-4 text-warning"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Placement</p>
                        <div class="fw-bold small">
                            @if($placement && $placement->placement_status)
                                <span class="text-success">Placed ✓</span>
                            @else
                                <span class="text-muted">Not Yet</span>
                            @endif
                        </div>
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
                        <i class="bi bi-bar-chart-fill me-2" style="color:#667eea;"></i>
                        Monthly Present Count ({{ now()->year }})
                    </h6>
                </div>
                <div class="card-body">
                    <div id="attendanceChart"></div>
                </div>
            </div>
        </div>

        {{-- Info Card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0"><i class="bi bi-person-badge me-2" style="color:#667eea;"></i>My Info</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="text-muted small">Roll No</td><td class="fw-semibold small">{{ $student->roll_no }}</td></tr>
                        <tr><td class="text-muted small">Course</td><td class="fw-semibold small">{{ $student->course->course_name }}</td></tr>
                        <tr><td class="text-muted small">Batch</td><td class="fw-semibold small">{{ $student->batch?->batch_name ?? '—' }}</td></tr>
                        <tr><td class="text-muted small">Trainer</td><td class="fw-semibold small">{{ $student->batch?->trainer?->user?->name ?? '—' }}</td></tr>
                        <tr><td class="text-muted small">Joining</td><td class="fw-semibold small">{{ \Carbon\Carbon::parse($student->joining_date)->format('d M Y') }}</td></tr>
                        <tr><td class="text-muted small">Present</td><td><span class="badge bg-success">{{ $present }}</span></td></tr>
                        <tr><td class="text-muted small">Absent</td><td><span class="badge bg-danger">{{ $absent }}</span></td></tr>
                        <tr><td class="text-muted small">Late</td><td><span class="badge bg-warning text-dark">{{ $late }}</span></td></tr>
                    </table>
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Fee Progress</small>
                        <small class="fw-semibold">{{ $totalFee > 0 ? round(($paidAmount/$totalFee)*100) : 0 }}%</small>
                    </div>
                    <div class="progress" style="height:8px;border-radius:8px;">
                        <div class="progress-bar" style="width:{{ $totalFee > 0 ? min(100,round(($paidAmount/$totalFee)*100)) : 0 }}%;background:linear-gradient(135deg,#667eea,#764ba2);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Attendance --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between">
            <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2" style="color:#667eea;"></i>Recent Attendance</h6>
            <a href="{{ route('student.attendance.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="ps-3">Date</th><th>Batch</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recentAttendance as $att)
                        <tr>
                            <td class="ps-3 small">{{ $att->attendance_date->format('D, d M Y') }}</td>
                            <td class="small text-muted">{{ $att->batch?->batch_name ?? '—' }}</td>
                            <td>
                                @if($att->status === 'Present') <span class="badge bg-success">Present</span>
                                @elseif($att->status === 'Absent') <span class="badge bg-danger">Absent</span>
                                @else <span class="badge bg-warning text-dark">Late</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No attendance records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
new ApexCharts(document.getElementById('attendanceChart'), {
    series: [{ name: 'Present', data: @json($attendanceChart) }],
    chart: { type: 'bar', height: 260, toolbar: { show: false } },
    plotOptions: { bar: { borderRadius: 5, columnWidth: '50%' } },
    colors: ['#667eea'],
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
