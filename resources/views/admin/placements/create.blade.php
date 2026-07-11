@extends('layouts.admin')

@section('title', 'Add Placement')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Add Placement</h3>
            <p class="text-muted">Record a new student placement</p>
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
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-briefcase-fill me-2"></i>Placement Details
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('placements.store') }}" method="POST">
                        @csrf

                        @include('admin.placements._form')

                        <hr>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Save Placement
                        </button>
                        <a href="{{ route('placements.index') }}" class="btn btn-secondary ms-2">Cancel</a>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
