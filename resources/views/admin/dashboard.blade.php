@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong> &mdash; {{ now()->format('l, d M Y') }}</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Student
        </a>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Students</p>
                            <h3 class="fw-bold mb-0">{{ $students }}</h3>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-people-fill fs-4 text-primary"></i>
                        </div>
                    </div>
                    <a href="{{ route('students.index') }}" class="small text-primary mt-2 d-block">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Trainers</p>
                            <h3 class="fw-bold mb-0">{{ $trainers }}</h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-person-workspace fs-4 text-success"></i>
                        </div>
                    </div>
                    <a href="{{ route('trainers.index') }}" class="small text-success mt-2 d-block">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Courses</p>
                            <h3 class="fw-bold mb-0">{{ $courses }}</h3>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-book-half fs-4 text-warning"></i>
                        </div>
                    </div>
                    <a href="{{ route('courses.index') }}" class="small text-warning mt-2 d-block">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Revenue Collected</p>
                            <h3 class="fw-bold mb-0">₹{{ number_format($revenue) }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="bi bi-cash-stack fs-4 text-danger"></i>
                        </div>
                    </div>
                    <a href="{{ route('fees.index') }}" class="small text-danger mt-2 d-block">
                        View fees <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Second row cards --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Students Placed</p>
                            <h3 class="fw-bold mb-0">{{ $placements }}</h3>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-briefcase-fill fs-4 text-info"></i>
                        </div>
                    </div>
                    <a href="{{ route('placements.index') }}" class="small text-info mt-2 d-block">
                        View placements <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Due</p>
                            <h3 class="fw-bold mb-0 text-danger">₹{{ number_format($totalDue) }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                        </div>
                    </div>
                    <a href="{{ route('fees.due') }}" class="small text-danger mt-2 d-block">
                        View dues <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            {{-- Attendance summary mini-bar --}}
            @php
                $attendTotal = $attendancePresent + $attendanceAbsent + $attendanceLate;
                $pPct = $attendTotal > 0 ? round(($attendancePresent / $attendTotal) * 100) : 0;
                $aPct = $attendTotal > 0 ? round(($attendanceAbsent  / $attendTotal) * 100) : 0;
                $lPct = $attendTotal > 0 ? round(($attendanceLate    / $attendTotal) * 100) : 0;
            @endphp
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Attendance This Month</p>
                    <div class="d-flex gap-3 mb-2">
                        <span class="fw-bold text-success">{{ $attendancePresent }} Present</span>
                        <span class="fw-bold text-danger">{{ $attendanceAbsent }} Absent</span>
                        <span class="fw-bold text-warning">{{ $attendanceLate }} Late</span>
                    </div>
                    <div class="progress" style="height:10px;border-radius:8px;">
                        <div class="progress-bar bg-success" style="width:{{ $pPct }}%"></div>
                        <div class="progress-bar bg-warning" style="width:{{ $lPct }}%"></div>
                        <div class="progress-bar bg-danger"  style="width:{{ $aPct }}%"></div>
                    </div>
                    <small class="text-muted">{{ $pPct }}% attendance rate</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Charts Row ── --}}
    <div class="row g-4 mb-4">

        {{-- Student Enrollment Bar Chart --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>
                        Student Enrollment — {{ now()->year }}
                    </h6>
                    <small class="text-muted">Monthly</small>
                </div>
                <div class="card-body">
                    <div id="studentChart"></div>
                </div>
            </div>
        </div>

        {{-- Attendance Donut --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-pie-chart-fill me-2 text-primary"></i>
                        Attendance — {{ now()->format('M Y') }}
                    </h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    @if(($attendancePresent + $attendanceAbsent + $attendanceLate) > 0)
                        <div id="attendanceChart" class="w-100"></div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                            No attendance records this month.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Revenue Area Chart --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="fw-semibold mb-0">
                <i class="bi bi-graph-up-arrow me-2 text-success"></i>
                Revenue Overview — {{ now()->year }}
            </h6>
            <a href="{{ route('reports.fees') }}" class="btn btn-sm btn-outline-success">
                Full Report
            </a>
        </div>
        <div class="card-body">
            <div id="revenueChart"></div>
        </div>
    </div>

    {{-- ── Tables Row ── --}}
    <div class="row g-4">

        {{-- Recent Students --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0">Recent Students</h6>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Student</th>
                                <th>Course</th>
                                <th>Joined</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentStudents as $student)
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary d-flex align-items-center
                                                        justify-content-center text-white fw-bold flex-shrink-0"
                                                 style="width:34px;height:34px;font-size:13px;">
                                                {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold small">{{ $student->user->name }}</div>
                                                <small class="text-muted">{{ $student->roll_no }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small">{{ $student->course->course_name }}</td>
                                    <td class="small text-muted">
                                        {{ \Carbon\Carbon::parse($student->joining_date)->format('d M Y') }}
                                    </td>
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
                                    <td colspan="4" class="text-center text-muted py-3">No students yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0">Recent Payments</h6>
                    <a href="{{ route('fees.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentPayments as $payment)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-success d-flex align-items-center
                                                justify-content-center text-white fw-bold flex-shrink-0"
                                         style="width:34px;height:34px;font-size:13px;">
                                        {{ strtoupper(substr($payment->student->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">
                                            {{ $payment->student->user->name ?? 'Unknown' }}
                                        </div>
                                        <small class="text-muted text-capitalize">
                                            {{ $payment->payment_method ?? '—' }}
                                            @if($payment->payment_date)
                                                · {{ $payment->payment_date->format('d M') }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                                <strong class="text-success">₹{{ number_format($payment->paid_amount) }}</strong>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                No payments recorded yet.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- ── ApexCharts ── --}}
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

// ── 1. Student Enrollment Bar Chart ──────────────────────────────
new ApexCharts(document.getElementById('studentChart'), {
    series: [{
        name: 'Enrollments',
        data: @json($monthlyEnrollments),
    }],
    chart: {
        type: 'bar',
        height: 300,
        toolbar: { show: false },
    },
    plotOptions: {
        bar: {
            borderRadius: 6,
            columnWidth: '50%',
        }
    },
    dataLabels: { enabled: false },
    colors: ['#2563eb'],
    xaxis: {
        categories: months,
        labels: { style: { colors: '#6b7280', fontSize: '12px' } },
    },
    yaxis: {
        labels: { style: { colors: '#6b7280' } },
        min: 0,
        tickAmount: 5,
    },
    grid: { borderColor: '#f1f5f9' },
    tooltip: {
        y: { formatter: val => val + ' student(s)' }
    },
}).render();

// ── 2. Attendance Donut Chart ─────────────────────────────────────
@if(($attendancePresent + $attendanceAbsent + $attendanceLate) > 0)
new ApexCharts(document.getElementById('attendanceChart'), {
    series: [{{ $attendancePresent }}, {{ $attendanceAbsent }}, {{ $attendanceLate }}],
    chart: {
        type: 'donut',
        height: 280,
    },
    labels: ['Present', 'Absent', 'Late'],
    colors: ['#22c55e', '#ef4444', '#f59e0b'],
    legend: {
        position: 'bottom',
        fontSize: '13px',
    },
    plotOptions: {
        pie: {
            donut: {
                size: '65%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total',
                        fontSize: '14px',
                        color: '#374151',
                        formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0),
                    }
                }
            }
        }
    },
    dataLabels: { enabled: false },
    tooltip: {
        y: { formatter: val => val + ' records' }
    },
}).render();
@endif

// ── 3. Revenue Area Chart ─────────────────────────────────────────
new ApexCharts(document.getElementById('revenueChart'), {
    series: [{
        name: 'Revenue (₹)',
        data: @json($monthlyRevenue),
    }],
    chart: {
        type: 'area',
        height: 280,
        toolbar: { show: false },
        zoom: { enabled: false },
    },
    dataLabels: { enabled: false },
    stroke: {
        curve: 'smooth',
        width: 3,
    },
    colors: ['#22c55e'],
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.4,
            opacityTo: 0.05,
            stops: [0, 90, 100],
        }
    },
    xaxis: {
        categories: months,
        labels: { style: { colors: '#6b7280', fontSize: '12px' } },
    },
    yaxis: {
        labels: {
            style: { colors: '#6b7280' },
            formatter: val => '₹' + Number(val).toLocaleString('en-IN'),
        }
    },
    grid: { borderColor: '#f1f5f9' },
    tooltip: {
        y: { formatter: val => '₹' + Number(val).toLocaleString('en-IN') }
    },
}).render();
</script>

@endsection
