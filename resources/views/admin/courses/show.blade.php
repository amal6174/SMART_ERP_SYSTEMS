@extends('layouts.admin')

@section('title','Course Details')

@section('content')

<div class="container-fluid">

<div class="row">

<div class="col-lg-10 mx-auto">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>

Course Details

</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="250">

Course Name

</th>

<td>

{{ $course->course_name }}

</td>

</tr>

<tr>

<th>

Duration

</th>

<td>

{{ $course->duration }}

</td>

</tr>

<tr>

<th>

Fees

</th>

<td>

₹{{ number_format($course->fees,2) }}

</td>

</tr>

<tr>

<th>

Description

</th>

<td>

{{ $course->description }}

</td>

</tr>

<tr>

<th>

Status

</th>

<td>

@if($course->status)

<span class="badge bg-success">

Active

</span>

@else

<span class="badge bg-danger">

Inactive

</span>

@endif

</td>

</tr>

<tr>

<th>

Total Students

</th>

<td>

{{ $course->students->count() }}

</td>

</tr>

</table>

<hr>

<h5>

Enrolled Students

</h5>

<table class="table table-striped">

<thead>

<tr>

<th>#</th>

<th>Name</th>

<th>Email</th>

<th>Roll No</th>

</tr>

</thead>

<tbody>

@forelse($course->students as $student)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $student->user->name }}</td>

<td>{{ $student->user->email }}</td>

<td>{{ $student->roll_no }}</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center">

No Students Enrolled

</td>

</tr>

@endforelse

</tbody>

</table>

<a
href="{{ route('courses.index') }}"
class="btn btn-secondary">

Back

</a>

<a
href="{{ route('courses.edit',$course->id) }}"
class="btn btn-warning">

Edit

</a>

</div>

</div>

</div>

</div>

</div>

@endsection