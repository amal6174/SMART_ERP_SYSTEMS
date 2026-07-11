@extends('layouts.admin')

@section('title','Edit Trainer')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h4>Edit Trainer</h4>

</div>

<div class="card-body">

<form
action="{{ route('trainers.update',$trainer->id) }}"
method="POST"
enctype="multipart/form-data">


@csrf
@method('PUT')



<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name',$trainer->user->name) }}">

</div>


<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ old('email',$trainer->user->email) }}">

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="{{ old('phone',$trainer->user->phone) }}">

</div>

<div class="mb-3">

<label>Specialization</label>

<input
type="text"
name="specialization"
class="form-control"
value="{{ old('specialization',$trainer->specialization) }}">

</div>

<div class="mb-3">

<label>Experience</label>

<input
type="number"
name="experience"
class="form-control"
value="{{ old('experience',$trainer->experience) }}">

</div>


<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control">{{ old('address',$trainer->address) }}</textarea>

</div>



<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="1" {{ $trainer->user->status==1?'selected':'' }}>
Active
</option>

<option value="0" {{ $trainer->user->status==0?'selected':'' }}>
Inactive
</option>

</select>

</div>











<button class="btn btn-success">

Update Trainer

</button>

<a href="{{ route('trainers.index') }}"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

@endsection