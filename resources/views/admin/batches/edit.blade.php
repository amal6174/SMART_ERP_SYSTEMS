@extends('layouts.admin')

@section('title','Edit Batch')

@section('content')

<div class="container-fluid">

<div class="row">

<div class="col-lg-10 mx-auto">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>

Edit Batch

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
action="{{ route('student-batches.update',$batch->id) }}"
method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Course</label>

<select
name="course_id"
class="form-select">

@foreach($courses as $course)

<option
value="{{ $course->id }}"
{{ $batch->course_id==$course->id ? 'selected':'' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Trainer</label>

<select
name="trainer_id"
class="form-select">

@foreach($trainers as $trainer)

<option
value="{{ $trainer->id }}"
{{ $batch->trainer_id==$trainer->id ? 'selected':'' }}>

{{ $trainer->user->name }}

</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label>Trainer</label>

<select
name="trainer_id"
class="form-select">

@foreach($trainers as $trainer)

<option
value="{{ $trainer->id }}"
{{ $batch->trainer_id==$trainer->id ? 'selected':'' }}>

{{ $trainer->user->name }}

</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label>Batch Name</label>

<input
type="text"
name="batch_name"
class="form-control"
value="{{ old('batch_name',$batch->batch_name) }}">

</div>


<div class="mb-3">

<label>Batch Code</label>

<input
type="text"
name="batch_code"
class="form-control"
value="{{ old('batch_code',$batch->batch_code) }}">

</div>


<div class="mb-3">

<label>Start Date</label>

<input
type="date"
name="start_date"
class="form-control"
value="{{ old('start_date',$batch->start_date) }}">

</div>



<div class="mb-3">

<label>End Date</label>

<input
type="date"
name="end_date"
class="form-control"
value="{{ old('end_date',$batch->end_date) }}">

</div>


<div class="mb-3">

<label>Timing</label>

<input
type="text"
name="timing"
class="form-control"
value="{{ old('timing',$batch->timing) }}">

</div>


<div class="mb-3">

<label>Capacity</label>

<input
type="number"
name="capacity"
class="form-control"
value="{{ old('capacity',$batch->capacity) }}">

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option
value="1"
{{ $batch->status==1 ? 'selected':'' }}>

Active

</option>

<option
value="0"
{{ $batch->status==0 ? 'selected':'' }}>

Inactive

</option>

</select>

</div>


<button
class="btn btn-success">

Update Batch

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