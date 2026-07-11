@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Settings</h3>
            <p class="text-muted">Manage your profile and account preferences</p>
        </div>
        <a href="{{ route('settings.users') }}" class="btn btn-outline-primary">
            <i class="bi bi-people-fill me-1"></i> Manage Users
        </a>
    </div>

    <div class="row g-4">

        {{-- Left: Avatar & Info --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:90px;height:90px;">
                        <span class="text-white fw-bold fs-2">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-1 small">{{ $user->email }}</p>
                    <span class="badge bg-primary text-capitalize">{{ $user->role }}</span>
                    <hr>
                    <div class="text-start">
                        <p class="mb-1 small text-muted">
                            <i class="bi bi-telephone me-2"></i>{{ $user->phone ?? 'Not set' }}
                        </p>
                        <p class="mb-1 small text-muted">
                            <i class="bi bi-circle-fill me-2 {{ $user->status ? 'text-success' : 'text-danger' }}"
                               style="font-size:8px;"></i>
                            {{ $user->status ? 'Active' : 'Inactive' }}
                        </p>
                        <p class="mb-0 small text-muted">
                            <i class="bi bi-calendar3 me-2"></i>
                            Joined {{ $user->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Tabs --}}
        <div class="col-lg-9">

            {{-- Flash Messages --}}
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
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs" id="settingsTabs">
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

                        @if($errors->has('name') || $errors->has('email') || $errors->has('phone'))
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->only(['name','email','phone']) as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('settings.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ old('name', $user->name) }}"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ old('email', $user->email) }}"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number</label>
                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="e.g. +91 9876543210">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Role</label>
                                    <input type="text"
                                           class="form-control bg-light text-capitalize"
                                           value="{{ $user->role }}"
                                           disabled>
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
                                    @foreach($errors->only(['current_password','password']) as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('settings.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Current Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                               name="current_password"
                                               id="currentPwd"
                                               class="form-control"
                                               placeholder="Enter current password"
                                               required>
                                        <button type="button" class="btn btn-outline-secondary toggle-pwd"
                                                data-target="currentPwd">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                               name="password"
                                               id="newPwd"
                                               class="form-control"
                                               placeholder="Min 8 characters"
                                               required>
                                        <button type="button" class="btn btn-outline-secondary toggle-pwd"
                                                data-target="newPwd">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm New Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                               name="password_confirmation"
                                               id="confirmPwd"
                                               class="form-control"
                                               placeholder="Re-enter new password"
                                               required>
                                        <button type="button" class="btn btn-outline-secondary toggle-pwd"
                                                data-target="confirmPwd">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Password strength hint --}}
                            <div id="pwdStrength" class="mt-2 d-none">
                                <div class="progress" style="height:6px;">
                                    <div id="pwdStrengthBar" class="progress-bar" style="width:0%"></div>
                                </div>
                                <small id="pwdStrengthLabel" class="text-muted"></small>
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

<script>
// Toggle password visibility
document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// Password strength meter
const newPwd = document.getElementById('newPwd');
const strengthBar = document.getElementById('pwdStrengthBar');
const strengthLabel = document.getElementById('pwdStrengthLabel');
const strengthWrap = document.getElementById('pwdStrength');

newPwd.addEventListener('input', () => {
    const val = newPwd.value;
    if (!val) { strengthWrap.classList.add('d-none'); return; }
    strengthWrap.classList.remove('d-none');

    let score = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct: 25,  cls: 'bg-danger',  label: 'Weak' },
        { pct: 50,  cls: 'bg-warning', label: 'Fair' },
        { pct: 75,  cls: 'bg-info',    label: 'Good' },
        { pct: 100, cls: 'bg-success', label: 'Strong' },
    ];
    const level = levels[score - 1] || levels[0];
    strengthBar.style.width = level.pct + '%';
    strengthBar.className   = 'progress-bar ' + level.cls;
    strengthLabel.textContent = level.label;
});
</script>

@endsection
