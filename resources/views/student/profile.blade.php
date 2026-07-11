@extends('layouts.student')
@section('title','My Profile')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">My Profile</h3>
        <p class="text-muted">Manage your personal information and password</p>
    </div>

    <div class="row g-4">
        {{-- Avatar Card --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center
                                text-white fw-bold mx-auto mb-3"
                         style="width:80px;height:80px;font-size:30px;background:linear-gradient(135deg,#667eea,#764ba2);">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-1">{{ $user->email }}</p>
                    <span class="badge bg-primary">Student</span>
                    <hr>
                    <div class="text-start small">
                        <p class="mb-1 text-muted"><i class="bi bi-123 me-2"></i>Roll: {{ $student?->roll_no ?? '—' }}</p>
                        <p class="mb-1 text-muted"><i class="bi bi-book me-2"></i>{{ $student?->course?->course_name ?? '—' }}</p>
                        <p class="mb-1 text-muted"><i class="bi bi-collection me-2"></i>{{ $student?->batch?->batch_name ?? '—' }}</p>
                        <p class="mb-0 text-muted"><i class="bi bi-telephone me-2"></i>{{ $user->phone ?? 'Not set' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="col-lg-9">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('password_success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('password_success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item">
                            <a class="nav-link {{ !session('password_success') ? 'active' : '' }}"
                               data-bs-toggle="tab" href="#profileTab">
                                <i class="bi bi-person-fill me-1"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ session('password_success') ? 'active' : '' }}"
                               data-bs-toggle="tab" href="#passwordTab">
                                <i class="bi bi-lock-fill me-1"></i> Change Password
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body tab-content p-4">

                    <div class="tab-pane fade {{ !session('password_success') ? 'show active' : '' }}" id="profileTab">
                        @if($errors->hasAny(['name','email','phone','address']))
                            <div class="alert alert-danger"><ul class="mb-0">
                                @foreach($errors->only(['name','email','phone','address']) as $e)<li>{{ $e }}</li>@endforeach
                            </ul></div>
                        @endif
                        <form action="{{ route('student.profile.update') }}" method="POST">
                            @csrf @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Roll No</label>
                                    <input type="text" class="form-control bg-light" value="{{ $student?->roll_no }}" disabled>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Address</label>
                                    <textarea name="address" class="form-control" rows="2">{{ old('address', $student?->address) }}</textarea>
                                </div>
                            </div>
                            <hr>
                            <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Update Profile</button>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ session('password_success') ? 'show active' : '' }}" id="passwordTab">
                        @if($errors->hasAny(['current_password','password']))
                            <div class="alert alert-danger"><ul class="mb-0">
                                @foreach($errors->only(['current_password','password']) as $e)<li>{{ $e }}</li>@endforeach
                            </ul></div>
                        @endif
                        <form action="{{ route('student.password.update') }}" method="POST">
                            @csrf @method('PUT')
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <hr>
                            <button class="btn btn-warning"><i class="bi bi-shield-lock me-1"></i> Change Password</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
