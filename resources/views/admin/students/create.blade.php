@extends('layouts.admin')

@section('title','Add Student')

@section('content')



@if ($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif




<div class="container-fluid">

    <div class="row">

        <div class="col-lg-10 mx-auto">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        <i class="bi bi-person-plus-fill"></i>
                        Add New Student
                    </h4>

                </div>

                <div class="card-body">

                    <form action="{{ route('students.store') }}" method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Name</label>

                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Email</label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Password</label>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Course</label>

                                <select name="course_id"
                                        class="form-select"
                                        required>

                                    <option value="">Select Course</option>

                                    @foreach($courses as $course)

                                        <option value="{{ $course->id }}">

                                            {{ $course->course_name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Roll No</label>

                                <input type="text"
                                       name="roll_no"
                                       value="{{ old('roll_no') }}"
                                       class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Phone</label>

                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Date of Birth</label>

                                <input type="date"
                                       name="dob"
                                       class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Joining Date</label>

                                <input type="date"
                                       name="joining_date"
                                       class="form-control"
                                       value="{{ date('Y-m-d') }}">

                            </div>

                            <div class="col-md-12 mb-3">

                                <label>Address</label>

                                <textarea
                                    name="address"
                                    rows="4"
                                    value="{{ old('phone') }}"
                                    class="form-control"></textarea>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Status</label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>

                                </select>

                            </div>

                        </div>

                        <hr>

                        <button class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Save Student

                        </button>

                        <a href="{{ route('students.index') }}"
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