@extends('layouts.admin')

@section('title','Edit Course')

@section('content')

<div class="container-fluid">

<div class="row">

<div class="col-lg-8 mx-auto">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>

Edit Course

</h4>

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form
action="{{ route('courses.update',$course->id) }}"
method="POST">

@csrf

@method('PUT')



<div class="mb-3">

<label>

Course Name

</label>

<input
type="text"
name="course_name"
class="form-control"
value="{{ old('course_name',$course->course_name) }}">

</div>
<div class="mb-3">

<label>

Duration

</label>

<input
type="text"
name="duration"
class="form-control"
value="{{ old('duration',$course->duration) }}">

</div>

<div class="mb-3">

<label>

Fees

</label>

<input
type="number"
name="fees"
class="form-control"
value="{{ old('fees',$course->fees) }}">

</div>

<div class="mb-3">

<label>

Description

</label>

<textarea
name="description"
rows="5"
class="form-control">{{ old('description',$course->description) }}</textarea>

</div>

<div class="mb-3">

<label>

Status

</label>

<select
name="status"
class="form-select">

<option
value="1"
{{ $course->status==1 ? 'selected':'' }}>

Active

</option>

<option
value="0"
{{ $course->status==0 ? 'selected':'' }}>

Inactive

</option>

</select>

</div>








<button
class="btn btn-success">

Update Course

</button>

<a
href="{{ route('courses.index') }}"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

@endsection