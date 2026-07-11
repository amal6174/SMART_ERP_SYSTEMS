@extends('layouts.admin')

@section('title','Trainer Management')

@section('content')

@if(session('success'))

<!-- <div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif -->



<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">

                Trainer Management

            </h3>

            <p class="text-muted">

                Manage All Trainers

            </p>

        </div>

        <a href="{{ route('trainers.create') }}"
            class="btn btn-primary">

            <i class="bi bi-person-plus-fill"></i>

            Add Trainer

        </a>

    </div>

    @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button class="btn-close"
            data-bs-dismiss="alert"></button>

    </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-header bg-white">

            <div class="row">

                <div class="col-md-6">

                    <h5>

                        Trainer List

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
                                placeholder="Search Trainer">

                            <button
                                class="btn btn-primary">

                                <i class="bi bi-search"></i>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Photo</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Specialization</th>

                        <th>Experience</th>

                        <th>Salary</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($trainers as $trainer)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            @if($trainer->photo)

                            <img
                                src="{{ asset('storage/'.$trainer->photo) }}"


                                width="50"
                                height="50"
                                class="rounded-circle">

                            @else

                            <img
                                src="https://placehold.co/50x50?text=T"
                                class="rounded-circle">

                            @endif

                        </td>

                        <td>

                            {{ $trainer->user->name }}

                        </td>

                        <td>

                            {{ $trainer->user->email }}

                        </td>

                        <td>

                            {{ $trainer->specialization }}

                        </td>

                        <td>

                            {{ $trainer->experience }} Years

                        </td>

                        <td>

                            ₹{{ number_format($trainer->salary) }}

                        </td>

                        <td>

                            <a
                                href="{{route('trainers.show',$trainer->id)}}"
                                class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a
                                href="{{ route('trainers.edit',$trainer->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            
                                <form
                                action="{{ route('trainers.destroy',$trainer->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    type="button"
                                    onclick="deleteTrainer(this)"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                                </form>
                        

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center">

                            No Trainer Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer">

            {{ $trainers->links() }}

        </div>

    </div>

</div>

@endsection