@extends('layouts.admin')

@section('title','Students')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">
                Student Management
            </h3>

            <p class="text-muted">
                Manage all students
            </p>

        </div>

        <a href="{{ route('students.create') }}"
            class="btn btn-primary">

            <i class="bi bi-person-plus-fill"></i>

            Add Student

        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-white">

            <div class="row">

                <div class="col-md-6">

                    <h5 class="mb-0">

                        Student List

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
                                placeholder="Search Name / Email / Roll">

                            <button class="btn btn-primary">

                                <i class="bi bi-search"></i>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <div class="card-body table-responsive">
            @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

            @endif

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Roll No</th>

                        <th>Course</th>

                        <th>Joining</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($students as $student)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $student->user->name }}

                        </td>

                        <td>

                            {{ $student->user->email }}

                        </td>

                        <td>

                            {{ $student->roll_no }}

                        </td>

                        <td>

                            {{ $student->course->course_name }}

                        </td>

                        <td>

                            {{ $student->joining_date }}

                        </td>

                        <td>

                            <a href="{{route('students.show',$student->id) }}"
                                class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('students.edit',$student->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            


                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                            <a href="{{ route('students.index') }}"
                             class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                            </a>


                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center">

                            No Student Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer bg-white">

            {{ $students->links() }}

        </div>

    </div>

</div>

@endsection