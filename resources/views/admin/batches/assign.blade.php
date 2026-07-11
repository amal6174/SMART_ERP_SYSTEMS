@extends('layouts.admin')

@section('content')

<form

action="{{ route('batches.assign.store',$batch->id) }}"

method="POST">

@csrf

<table class="table">

<thead>

<tr>

<th>

Select

</th>

<th>

Roll

</th>

<th>

Name

</th>

</tr>

</thead>

<tbody>

@foreach($students as $student)

<tr>

<td>

<input

type="checkbox"

name="students[]"

value="{{ $student->id }}"      {{ $student->batch_id == $batch->id ? 'checked' : '' }}>

</td>

<td>

{{ $student->roll_no }}

</td>

<td>

{{ $student->user->name }}

</td>

</tr>

@endforeach

</tbody>

</table>

<button

class="btn btn-success">

Assign Students

</button>

</form>

@endsection