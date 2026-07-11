@extends('layouts.admin')

@section('title','Batch Details')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>

Batch Details

</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="250">

Batch Name

</th>

<td>

{{ $batch->batch_name }}

</td>

</tr>

<tr>

<th>

Batch Code

</th>

<td>

{{ $batch->batch_code }}

</td>

</tr>

<tr>

<th>

Course

</th>

<td>

{{ $batch->course->course_name }}

</td>

</tr>

<tr>

<th>

Trainer

</th>

<td>

{{ $batch->trainer->user->name }}

</td>

</tr>

<tr>

<th>

Timing

</th>

<td>

{{ $batch->timing }}

</td>

</tr>

<tr>

<th>

Capacity

</th>

<td>

{{ $batch->capacity }}

</td>

</tr>

<tr>

<th>

Start Date

</th>

<td>

{{ $batch->start_date }}

</td>

</tr>

<tr>

<th>

End Date

</th>

<td>

{{ $batch->end_date }}

</td>

</tr>

<tr>

<th>

Students

</th>

<td>

{{ $batch->students->count() }}

</td>

</tr>

</table>

<hr>

<h4>

Students

</h4>

<table class="table table-striped">

<thead>

<tr>

<th>#</th>

<th>Roll</th>

<th>Name</th>

<th>Email</th>

</tr>

</thead>

<tbody>

@forelse($batch->students as $student)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $student->roll_no }}

</td>

<td>

{{ $student->user->name }}

</td>

<td>

{{ $student->user->email }}

</td>

</tr>

@empty

<tr>

<td colspan="4">

No Student Assigned

</td>

</tr>

@endforelse

</tbody>

</table>

<a
href="{{ route('student-batches.index') }}"
class="btn btn-secondary">

Back

</a>

<a
href="{{ route('student-batches.edit',$batch->id) }}"
class="btn btn-warning">

Edit

</a>

</div>

</div>

</div>

@endsection