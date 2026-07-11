@extends('layouts.admin')

@section('title','Edit Student')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>

Edit Student

</h4>

</div>

<div class="card-body">

<form
action="{{ route('students.update',$student->id) }}"
method="POST">

@csrf

@method('PUT')
<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name',$student->user->name) }}">

</div>
<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ old('email',$student->user->email) }}">

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="{{ old('phone',$student->user->phone) }}">

</div>

<div class="mb-3">

<label>Course</label>

<select
name="course_id"
class="form-select">

@foreach($courses as $course)

<option
value="{{ $course->id }}"
{{ $student->course_id==$course->id ? 'selected':'' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Roll No</label>

<input
type="text"
name="roll_no"
class="form-control"
value="{{ $student->roll_no }}">

</div>

<div class="mb-3">

<label>DOB</label>

<input
type="date"
name="dob"
class="form-control"
value="{{ $student->dob }}">

</div>

<div class="mb-3">

<label>Joining Date</label>

<input
type="date"
name="joining_date"
class="form-control"
value="{{ $student->joining_date }}">

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control">{{ $student->address }}</textarea>

</div>


<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option
value="1"
{{ $student->user->status==1 ? 'selected':'' }}>

Active

</option>

<option
value="0"
{{ $student->user->status==0 ? 'selected':'' }}>

Inactive

</option>

</select>

</div>


<button class="btn btn-success">

Update Student

</button>

<a href="{{ route('students.index') }}"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

@endsection