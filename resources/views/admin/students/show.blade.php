@extends('layouts.admin')

@section('title','Student Details')

@section('content')

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Student Details</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>Name</th>

<td>{{ $student->user->name }}</td>

</tr>

<tr>

<th>Email</th>

<td>{{ $student->user->email }}</td>

</tr>

<tr>

<th>Phone</th>

<td>{{ $student->user->phone }}</td>

</tr>

<tr>

<th>Course</th>

<td>{{ $student->course->course_name }}</td>

</tr>

<tr>

<th>Roll No</th>

<td>{{ $student->roll_no }}</td>

</tr>

<tr>

<th>DOB</th>

<td>{{ $student->dob }}</td>

</tr>

<tr>

<th>Joining</th>

<td>{{ $student->joining_date }}</td>

</tr>

<tr>

<th>Address</th>

<td>{{ $student->address }}</td>

</tr>

</table>

</div>

</div>

@endsection