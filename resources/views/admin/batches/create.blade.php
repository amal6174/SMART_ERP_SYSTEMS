@extends('layouts.admin')

@section('title','Add Batch')

@section('content')

<div class="container-fluid">

<div class="row">

<div class="col-lg-10 mx-auto">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>

<i class="bi bi-plus-circle"></i>

Add New Batch

</h4>

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form
action="{{ route('student-batches.store') }}"
method="POST">

@csrf

<div class="row">



<div class="col-md-6 mb-3">

<label>

Course

</label>

<select
name="course_id"
class="form-select">

<option value="">

Select Course

</option>

@foreach($courses as $course)

<option
value="{{ $course->id }}">

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label>

Trainer

</label>

<select
name="trainer_id"
class="form-select">

<option value="">

Select Trainer

</option>

@foreach($trainers as $trainer)

<option
value="{{ $trainer->id }}">

{{ $trainer->user->name }}

</option>

@endforeach

</select>

</div>


<div class="col-md-6 mb-3">

<label>

Batch Name

</label>

<input
type="text"
name="batch_name"
value="{{ old('batch_name') }}"
class="form-control">

</div>


<div class="col-md-6 mb-3">

<label>

Batch Code

</label>

<input
type="text"
name="batch_code"
value="{{ old('batch_code') }}"
class="form-control"
placeholder="Example : LM001">

</div>


<div class="col-md-6 mb-3">

<label>

Start Date

</label>

<input
type="date"
name="start_date"
value="{{ date('Y-m-d') }}"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>

End Date

</label>

<input
type="date"
name="end_date"
class="form-control">

</div>


<div class="col-md-6 mb-3">

<label>

Timing

</label>

<input
type="text"
name="timing"
class="form-control"
placeholder="10:00 AM - 12:00 PM">

</div>

<div class="col-md-6 mb-3">

<label>

Capacity

</label>

<input
type="number"
name="capacity"
value="30"
class="form-control">

</div>


<div class="col-md-6 mb-3">

<label>

Status

</label>

<select
name="status"
class="form-select">

<option value="1">

Active

</option>

<option value="0">

Inactive

</option>

</select>

</div>

<hr>

<button
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Save Batch

</button>

<a
href="{{ route('student-batches.index') }}"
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