@extends('layouts.admin')

@section('title','Attendance')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between mb-4">

<h3>Attendance Management</h3>

<a
href="{{ route('attendance.create') }}"
class="btn btn-primary">

Take Attendance

</a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card shadow mb-3">

<div class="card-body">

<form method="GET" action="{{ route('attendance.index') }}">

<div class="row">

<div class="col-md-5">

<select
name="batch_id"
class="form-select">

<option value="">All Batches</option>

@foreach($batches as $batch)

<option
value="{{ $batch->id }}"
{{ request('batch_id') == $batch->id ? 'selected' : '' }}>

{{ $batch->batch_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-5">

<input
type="date"
name="attendance_date"
value="{{ request('attendance_date') }}"
class="form-control">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

Search

</button>

</div>

</div>

</form>

</div>

</div>

<div class="card shadow">

<div class="card-body table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Date</th>

<th>Course</th>

<th>Batch</th>

<th>Student</th>

<th>Trainer</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

@forelse($attendances as $attendance)

<tr>

<td>{{ $attendances->firstItem() + $loop->index }}</td>

<td>{{ $attendance->attendance_date->format('d M Y') }}</td>

<td>{{ $attendance->batch->course->course_name ?? '-' }}</td>

<td>{{ $attendance->batch->batch_name ?? '-' }}</td>

<td>{{ $attendance->student->user->name ?? '-' }}</td>

<td>{{ $attendance->batch->trainer->user->name ?? '-' }}</td>

<td>

@if($attendance->status == 'Present')

<span class="badge bg-success">Present</span>

@elseif($attendance->status == 'Absent')

<span class="badge bg-danger">Absent</span>

@else

<span class="badge bg-warning text-dark">Late</span>

@endif

</td>

<td>

<form
action="{{ route('attendance.destroy', $attendance) }}"
method="POST"
class="d-inline"
onsubmit="return confirm('Delete this attendance record?');">

@csrf

@method('DELETE')

<button type="submit" class="btn btn-sm btn-danger">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="text-center">

No attendance records found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

{{ $attendances->links() }}

</div>

</div>

</div>

@endsection
