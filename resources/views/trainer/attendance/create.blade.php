@extends('layouts.trainer')
@section('title', 'Mark Attendance')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Mark Attendance</h3>
            <p class="text-muted">Select a batch and date to mark attendance</p>
        </div>
        <a href="{{ route('trainer.attendance.index') }}" class="btn btn-secondary">
            <i class="bi bi-clock-history me-1"></i> View History
        </a>
    </div>

    {{-- Batch & Date Selector --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('trainer.attendance.create') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Select Batch <span class="text-danger">*</span></label>
                        <select name="batch_id" class="form-select" required>
                            <option value="">— Select Batch —</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_name }} ({{ $batch->course->course_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="attendance_date" class="form-control"
                               value="{{ request('attendance_date', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-people me-1"></i> Load Students
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Attendance Form --}}
    @if($students->count())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">
                    Mark Attendance — {{ \Carbon\Carbon::parse(request('attendance_date'))->format('D, d M Y') }}
                </h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-success" onclick="markAll('Present')">
                        All Present
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="markAll('Absent')">
                        All Absent
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('trainer.attendance.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="batch_id" value="{{ request('batch_id') }}">
                    <input type="hidden" name="attendance_date" value="{{ request('attendance_date') }}">

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Roll No</th>
                                    <th>
                                        <span class="text-success">Present</span> /
                                        <span class="text-danger">Absent</span> /
                                        <span class="text-warning">Late</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $i => $student)
                                    @php $existing = $existingAttendance[$student->id] ?? 'Present'; @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $student->user->name }}</div>
                                            <small class="text-muted">{{ $student->user->email }}</small>
                                        </td>
                                        <td>{{ $student->roll_no }}</td>
                                        <td>
                                            <div class="d-flex gap-3 attendance-row" data-student="{{ $student->id }}">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="attendance[{{ $student->id }}]"
                                                           value="Present" id="p_{{ $student->id }}"
                                                           {{ $existing === 'Present' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-success fw-semibold"
                                                           for="p_{{ $student->id }}">Present</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="attendance[{{ $student->id }}]"
                                                           value="Absent" id="a_{{ $student->id }}"
                                                           {{ $existing === 'Absent' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-danger fw-semibold"
                                                           for="a_{{ $student->id }}">Absent</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="attendance[{{ $student->id }}]"
                                                           value="Late" id="l_{{ $student->id }}"
                                                           {{ $existing === 'Late' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-warning fw-semibold"
                                                           for="l_{{ $student->id }}">Late</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i> Save Attendance
                    </button>
                </form>
            </div>
        </div>

    @elseif(request('batch_id'))
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                <h5 class="text-muted">No students in this batch.</h5>
            </div>
        </div>
    @endif

</div>

<script>
function markAll(status) {
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        if (radio.value === status) radio.checked = true;
    });
}
</script>
@endsection
