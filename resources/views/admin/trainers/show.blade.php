@extends('layouts.admin')

@section('title','Trainer Details')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>

Trainer Details

</h4>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-3 text-center">

@if($trainer->photo)

<img
src="{{ asset('storage/'.$trainer->photo) }}"
class="img-thumbnail rounded-circle"
width="180">

@else

<img
src="https://placehold.co/180x180"
class="img-thumbnail rounded-circle">

@endif

</div>

<div class="col-md-9">

<table class="table table-bordered">

<tr>

<th width="200">

Name

</th>

<td>

{{ $trainer->user->name }}

</td>

</tr>

<tr>

<th>

Email

</th>

<td>

{{ $trainer->user->email }}

</td>

</tr>

<tr>

<th>

Phone

</th>

<td>

{{ $trainer->user->phone }}

</td>

</tr>

<tr>

<th>

Specialization

</th>

<td>

{{ $trainer->specialization }}

</td>

</tr>

<tr>

<th>

Qualification

</th>

<td>

{{ $trainer->qualification }}

</td>

</tr>

<tr>

<th>

Experience

</th>

<td>

{{ $trainer->experience }} Years

</td>

</tr>

<tr>

<th>

Salary

</th>

<td>

₹{{ number_format($trainer->salary) }}

</td>

</tr>

<tr>

<th>

Joining Date

</th>

<td>

{{ $trainer->joining_date }}

</td>

</tr>

<tr>

<th>

Address

</th>

<td>

{{ $trainer->address }}

</td>

</tr>

<tr>

<th>

Status

</th>

<td>

@if($trainer->user->status)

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

</table>

<a
href="{{ route('trainers.index') }}"
class="btn btn-secondary">

Back

</a>

<a
href="{{ route('trainers.edit',$trainer->id) }}"
class="btn btn-warning">

Edit

</a>

</div>

</div>

</div>

</div>

</div>

@endsection