@extends('layouts.student')
@section('title','Placement')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">My Placement</h3>
        <p class="text-muted">View your placement status and company details</p>
    </div>

    @if($placed)
    {{-- Placed Banner --}}
    <div class="card border-0 shadow-sm mb-4" style="background:linear-gradient(135deg,#667eea,#764ba2);">
        <div class="card-body text-white text-center py-4">
            <i class="bi bi-patch-check-fill fs-1 mb-2"></i>
            <h4 class="fw-bold">Congratulations! 🎉</h4>
            <p class="mb-0 opacity-75">You have been successfully placed at <strong>{{ $placed->company_name }}</strong></p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <i class="bi bi-building fs-2 text-primary mb-1"></i>
                <h6 class="fw-bold mb-0">{{ $placed->company_name }}</h6>
                <small class="text-muted">Company</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <i class="bi bi-person-badge fs-2 text-success mb-1"></i>
                <h6 class="fw-bold mb-0">{{ $placed->position ?? '—' }}</h6>
                <small class="text-muted">Position</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <i class="bi bi-cash-coin fs-2 text-warning mb-1"></i>
                <h6 class="fw-bold mb-0">{{ $placed->package }}</h6>
                <small class="text-muted">Package / CTC</small>
            </div>
        </div>
    </div>
    @else
    <div class="card border-0 shadow-sm mb-4 text-center py-5">
        <div class="card-body">
            <i class="bi bi-briefcase fs-1 text-muted d-block mb-2"></i>
            <h5 class="text-muted">Not yet placed</h5>
            <p class="text-muted small">Keep preparing! Your placement records will appear here once updated by the admin.</p>
        </div>
    </div>
    @endif

    {{-- All Placement Records --}}
    @if($placements->count())
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2" style="color:#667eea;"></i>All Placement Records</h6>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="ps-3">#</th><th>Company</th><th>Position</th><th>Package</th><th>Location</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($placements as $i => $p)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $p->company_name }}</td>
                            <td class="small">{{ $p->position ?? '—' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $p->package }}</span></td>
                            <td class="small text-muted">{{ $p->location ?? '—' }}</td>
                            <td class="small">{{ $p->placement_date ? $p->placement_date->format('d M Y') : '—' }}</td>
                            <td>
                                @if($p->placement_status)
                                    <span class="badge bg-success">Placed</span>
                                @else
                                    <span class="badge bg-warning text-dark">In Progress</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
