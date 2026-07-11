@extends('layouts.admin')

@section('title','Course Management')

@section('content')


@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold">

Course Management

</h3>

<p class="text-muted">

Manage all courses

</p>

</div>

<a href="{{ route('courses.create') }}"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Course

</a>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif

<div class="card shadow">

<div class="card-header bg-white">

<div class="row">

<div class="col-md-6">

<h5>

Course List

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
placeholder="Search Course">

<button class="btn btn-primary">

Search

</button>

</div>

</form>

</div>

</div>

</div>

<div class="card-body table-responsive">

<table class="table table-hover table-bordered align-middle">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Course</th>

<th>Duration</th>

<th>Fees</th>

<th>Total Students</th>

<th>Status</th>

<th width="170">

Action

</th>

</tr>

</thead>

<tbody>

@forelse($courses as $course)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $course->course_name }}

</td>

<td>

{{ $course->duration }}

</td>

<td>

₹{{ number_format($course->fees,2) }}

</td>

<td>

<span class="badge bg-info">

{{ $course->students_count }}

</span>

</td>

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

<td>

<a href="{{ route('courses.show',$course->id) }}"
class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

<a href="{{ route('courses.edit',$course->id) }}"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<form
action="{{ route('courses.destroy',$course->id) }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button
type="button"
class="btn btn-danger btn-sm"
onclick="deleteCourse(this)">

<i class="bi bi-trash"></i>

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

No Course Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

{{ $courses->links() }}

</div>

</div>

</div>

@endsection