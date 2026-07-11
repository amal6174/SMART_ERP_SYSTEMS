@extends('layouts.trainer')
@section('title', 'My Profile')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">My Profile</h3>
            <p class="text-muted">Manage your personal information</p>
        </div>
    </div>

    <div class="row g-4">

        {{-- Left: Avatar Card --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center
                                text-white fw-bold mx-auto mb-3"
                         style="width:80px;height:80px;font-size:30px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-1">{{ $user->email }}</p>
                    <span class="badge bg-primary">Trainer</span>
                    <hr>
                    <div class="text-start small">
                        <p class="mb-1 text-muted">
                            <i class="bi bi-telephone me-2"></i>{{ $user->phone ?? 'Not set' }}
                        </p>
                        <p class="mb-1 text-muted">
                            <i class="bi bi-tools me-2"></i>{{ $trainer?->specialization ?? 'Not set' }}
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="bi bi-award me-2"></i>{{ $trainer?->experience ?? 'Not set' }} exp.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Tabs --}}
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

                    {{-- Profile Tab --}}
                    <div class="tab-pane fade {{ !session('password_success') ? 'show active' : '' }}"
                         id="profileTab">

                        @if($errors->hasAny(['name','email','phone','specialization','experience']))
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->only(['name','email','phone','specialization','experience']) as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('trainer.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" name="name" class="form-control"
                                           value="{{ old('name', $user->name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                           value="{{ old('phone', $user->phone) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Specialization</label>
                                    <input type="text" name="specialization" class="form-control"
                                           value="{{ old('specialization', $trainer?->specialization) }}"
                                           placeholder="e.g. Web Development, Python">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Experience</label>
                                    <input type="text" name="experience" class="form-control"
                                           value="{{ old('experience', $trainer?->experience) }}"
                                           placeholder="e.g. 3 years">
                                </div>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Update Profile
                            </button>
                        </form>
                    </div>

                    {{-- Password Tab --}}
                    <div class="tab-pane fade {{ session('password_success') ? 'show active' : '' }}"
                         id="passwordTab">

                        @if($errors->has('current_password') || $errors->has('password'))
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->only(['current_password','password']) as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('trainer.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Current Password</label>
                                    <input type="password" name="current_password"
                                           class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <input type="password" name="password"
                                           class="form-control" placeholder="Min 8 characters" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password</label>
                                    <input type="password" name="password_confirmation"
                                           class="form-control" required>
                                </div>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-shield-lock me-1"></i> Change Password
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
