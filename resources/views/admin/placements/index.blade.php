@extends('layouts.admin')

@section('title', 'Placements')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Placement Management</h3>
            <p class="text-muted">Track student placements and company records</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('placements.report') }}" class="btn btn-outline-primary">
                <i class="bi bi-graph-up-arrow me-1"></i> Report
            </a>
            <a href="{{ route('placements.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle-fill me-1"></i> Add Placement
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-briefcase-fill fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Placed Students</p>
                        <h5 class="fw-bold mb-0">{{ $placements->where('placement_status', true)->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">In Progress</p>
                        <h5 class="fw-bold mb-0">{{ $placements->where('placement_status', false)->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-people-fill fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Records</p>
                        <h5 class="fw-bold mb-0">{{ $placements->total() }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Placement Records</h5>
                </div>
                <div class="col-md-6">
                    <form method="GET">
                        <div class="input-group">
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   class="form-control"
                                   placeholder="Search by student, company or position...">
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
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Package</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($placements as $placement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $placement->student->user->name }}</div>
                                <small class="text-muted">{{ $placement->student->roll_no }}</small>
                            </td>
                            <td>{{ $placement->student->course->course_name }}</td>
                            <td>
                                <div class="fw-semibold">{{ $placement->company_name }}</div>
                            </td>
                            <td>{{ $placement->position ?? '—' }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $placement->package }}</span>
                            </td>
                            <td>{{ $placement->location ?? '—' }}</td>
                            <td>{{ $placement->placement_date ? $placement->placement_date->format('d M Y') : '—' }}</td>
                            <td>
                                @if($placement->placement_status)
                                    <span class="badge bg-success">Placed</span>
                                @else
                                    <span class="badge bg-warning text-dark">In Progress</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('placements.edit', $placement->id) }}"
                                   class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('placements.destroy', $placement->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this placement record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No placement records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $placements->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
