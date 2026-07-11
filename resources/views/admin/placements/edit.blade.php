@extends('layouts.admin')

@section('title', 'Edit Placement')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Edit Placement</h3>
            <p class="text-muted">Update placement record for {{ $placement->student->user->name }}</p>
        </div>
        <a href="{{ route('placements.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow border-0">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Edit Placement Details
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('placements.update', $placement->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('admin.placements._form')

                        <hr>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-1"></i> Update Placement
                        </button>
                        <a href="{{ route('placements.index') }}" class="btn btn-secondary ms-2">Cancel</a>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
