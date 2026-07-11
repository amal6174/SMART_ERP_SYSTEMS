@extends('layouts.admin')

@section('title','Add Course')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-8 mx-auto">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4>

                        <i class="bi bi-book-fill"></i>

                        Add New Course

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

                    <form action="{{ route('courses.store') }}"
                          method="POST">

                        @csrf

                        <div class="row">

                            <!-- Course Name -->

                            <div class="col-md-12 mb-3">

                                <label class="form-label">

                                    Course Name

                                </label>

                                <input

                                    type="text"

                                    name="course_name"

                                    value="{{ old('course_name') }}"

                                    class="form-control"

                                    placeholder="Enter Course Name">

                            </div>

                            <!-- Duration -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Duration

                                </label>

                                <input

                                    type="text"

                                    name="duration"

                                    value="{{ old('duration') }}"

                                    class="form-control"

                                    placeholder="Example : 6 Months">

                            </div>

                            <!-- Fees -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Course Fees

                                </label>

                                <input

                                    type="number"

                                    name="fees"

                                    value="{{ old('fees') }}"

                                    class="form-control"

                                    placeholder="Enter Fees">

                            </div>

                            <!-- Description -->

                            <div class="col-md-12 mb-3">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea

                                    name="description"

                                    rows="5"

                                    class="form-control"

                                    placeholder="Course Description">{{ old('description') }}</textarea>

                            </div>

                            <!-- Status -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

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

                        </div>

                        <hr>

                        <button

                            class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Save Course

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