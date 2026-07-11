@extends('layouts.admin')

@section('title','Batch Management')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold">

Batch Management

</h3>

<p class="text-muted">

Manage Course Batches

</p>

</div>

<a
href="{{ route('student-batches.create') }}"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Batch

</a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card shadow">

<div class="card-header bg-white">

<div class="row">

<div class="col-md-6">

<h5>

Batch List

</h5>

</div>

<div class="col-md-6">

<form method="GET">

<div class="input-group">

<input

type="text"

name="search"

value="{{ request('search') }}"

class="form-control"

placeholder="Search Batch">

<button class="btn btn-primary">

Search

</button>

</div>

</form>

</div>

</div>

</div>

<div class="card-body table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Batch</th>

<th>Code</th>

<th>Course</th>

<th>Trainer</th>

<th>Students</th>

<th>Capacity</th>

<th>Timing</th>

<th>Status</th>

<th width="180">

Action

</th>

</tr>

</thead>

<tbody>

@forelse($batches as $batch)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $batch->batch_name }}

</td>

<td>

{{ $batch->batch_code }}

</td>

<td>

{{ $batch->course->course_name }}

</td>

<td>

{{ $batch->trainer->user->name }}

</td>

<td>

<span class="badge bg-info">

{{ $batch->students_count }}

</span>

</td>

<td>

{{ $batch->capacity }}

</td>

<td>

{{ $batch->timing }}

</td>

<td>

@if($batch->status)

<span class="badge bg-success">

Active

</span>

@else

<span class="badge bg-danger">

Inactive

</span>

@endif

</td>

<td>

<a href="{{route('student-batches.show', $batch->id)}}"
class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

<a href="{{ route('student-batches.edit', $batch->id) }}"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>
   {{-- Assign Students --}}
    <a href="{{ route('batches.assign', $batch->id) }}"
       class="btn btn-primary btn-sm">
        <i class="bi bi-people-fill"></i>
    </a>

<form
action="{{ route('student-batches.destroy',$batch->id) }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button

type="button"

onclick="deleteBatch(this)"

class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>

</form>







</td>

</tr>

@empty

<tr>

<td colspan="10"
class="text-center">

No Batch Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

{{ $batches->links() }}

</div>

</div>

</div>

@endsection