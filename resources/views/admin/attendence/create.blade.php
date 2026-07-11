@extends('layouts.admin')

@section('title','Take Attendance')

@section('content')

<div class="container-fluid">

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Take Attendance

</h4>

</div>

<div class="card-body">

<form method="GET" action="{{ route('attendance.create') }}">

<div class="row">

<div class="col-md-5">

<label class="form-label">Batch</label>

<select
name="batch_id"
class="form-select"
required>

<option value="">Select Batch</option>

@foreach($batches as $batch)

<option
value="{{ $batch->id }}"
{{ request('batch_id') == $batch->id ? 'selected' : '' }}>

{{ $batch->batch_name }} ({{ $batch->batch_code }})

</option>

@endforeach

</select>

</div>

<div class="col-md-5">

<label class="form-label">Attendance Date</label>

<input
type="date"
name="attendance_date"
value="{{ request('attendance_date', date('Y-m-d')) }}"
class="form-control"
required>

</div>

<div class="col-md-2">

<label class="form-label">&nbsp;</label>

<button class="btn btn-primary w-100">

Load Students

</button>

</div>

</div>

</form>

@if(request('batch_id') && $students->isEmpty())

<div class="alert alert-warning mt-4 mb-0">

No students are assigned to this batch yet.

</div>

@endif

@if($students->count())

<form
action="{{ route('attendance.store') }}"
method="POST"
class="mt-4">

@csrf

<input
type="hidden"
name="batch_id"
value="{{ request('batch_id') }}">

<input
type="hidden"
name="attendance_date"
value="{{ request('attendance_date') }}">

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Roll</th>

<th>Student</th>

<th>Present</th>

<th>Absent</th>

<th>Late</th>

</tr>

</thead>

<tbody>

@foreach($students as $student)

@php
$status = $existingAttendance[$student->id] ?? 'Present';
@endphp

<tr>

<td>{{ $student->roll_no }}</td>

<td>{{ $student->user->name }}</td>

<td>

<input
type="radio"
name="attendance[{{ $student->id }}]"
value="Present"
{{ $status === 'Present' ? 'checked' : '' }}>

</td>

<td>

<input
type="radio"
name="attendance[{{ $student->id }}]"
value="Absent"
{{ $status === 'Absent' ? 'checked' : '' }}>

</td>

<td>

<input
type="radio"
name="attendance[{{ $student->id }}]"
value="Late"
{{ $status === 'Late' ? 'checked' : '' }}>

</td>

</tr>

@endforeach

</tbody>

</table>

<button class="btn btn-success">

Save Attendance

</button>

</form>

@endif

</div>

</div>

</div>

@endsection
