@extends('layouts.student')
@section('title','My Attendance')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">My Attendance</h3>
        <p class="text-muted">Track your attendance records</p>
    </div>

    {{-- Month/Year Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Month</label>
                    <select name="month" class="form-select">
                        @foreach($months as $num => $name)
                            <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Year</label>
                    <select name="year" class="form-select">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-search me-1"></i> View</button>
                    <a href="{{ route('student.attendance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <h4 class="fw-bold mb-0">{{ $total }}</h4>
                <small class="text-muted">This Month</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <h4 class="fw-bold mb-0 text-success">{{ $present }}</h4>
                <small class="text-muted">Present</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <h4 class="fw-bold mb-0 text-danger">{{ $absent }}</h4>
                <small class="text-muted">Absent</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <h4 class="fw-bold mb-0 {{ $rate >= 75 ? 'text-success' : 'text-danger' }}">{{ $rate }}%</h4>
                <small class="text-muted">This Month Rate</small>
            </div>
        </div>
    </div>

    @if($total > 0)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="small fw-semibold">Monthly Attendance Rate</span>
                <span class="fw-bold {{ $rate >= 75 ? 'text-success' : 'text-danger' }}">{{ $rate }}%</span>
            </div>
            <div class="progress" style="height:12px;border-radius:8px;">
                <div class="progress-bar" style="width:{{ $present > 0 ? round(($present/$total)*100) : 0 }}%;background:linear-gradient(135deg,#22c55e,#16a34a);"></div>
                <div class="progress-bar bg-warning" style="width:{{ $late > 0 ? round(($late/$total)*100) : 0 }}%;"></div>
                <div class="progress-bar bg-danger" style="width:{{ $absent > 0 ? round(($absent/$total)*100) : 0 }}%;"></div>
            </div>
            <div class="d-flex gap-3 mt-2">
                <small><span class="badge bg-success">Present {{ $present }}</span></small>
                <small><span class="badge bg-warning text-dark">Late {{ $late }}</span></small>
                <small><span class="badge bg-danger">Absent {{ $absent }}</span></small>
            </div>
        </div>
    </div>
    @endif

    {{-- Overall Stats --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="text-muted small">Overall Attendance Rate (All Time)</span>
                <h5 class="fw-bold mb-0 {{ $overallRate >= 75 ? 'text-success' : 'text-danger' }}">{{ $overallRate }}% — {{ $overallPresent }} / {{ $overallTotal }} classes</h5>
            </div>
            <div class="progress" style="height:10px;width:200px;border-radius:8px;">
                <div class="progress-bar" style="width:{{ $overallRate }}%;background:linear-gradient(135deg,#667eea,#764ba2);"></div>
            </div>
        </div>
    </div>

    {{-- Records Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0">Attendance Records — {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</h6>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="ps-3">#</th><th>Date</th><th>Day</th><th>Batch</th><th>Status</th><th>Remarks</th></tr>
                </thead>
                <tbody>
                    @forelse($attendances as $i => $att)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td class="fw-semibold small">{{ $att->attendance_date->format('d M Y') }}</td>
                            <td class="text-muted small">{{ $att->attendance_date->format('l') }}</td>
                            <td class="small">{{ $att->batch?->batch_name ?? '—' }}</td>
                            <td>
                                @if($att->status === 'Present') <span class="badge bg-success">Present</span>
                                @elseif($att->status === 'Absent') <span class="badge bg-danger">Absent</span>
                                @else <span class="badge bg-warning text-dark">Late</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $att->remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                            No attendance records for {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
