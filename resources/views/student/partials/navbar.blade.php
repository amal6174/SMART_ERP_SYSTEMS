<nav class="navbar-student d-flex align-items-center justify-content-between">

    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary btn-sm" id="studentSidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="text-muted small d-none d-md-block">
            <i class="bi bi-calendar-event me-1"></i>{{ now()->format('l, d M Y') }}
        </span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:38px;height:38px;font-size:15px;background:linear-gradient(135deg,#667eea,#764ba2);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block">
                    <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                    <small class="text-muted">Student</small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                <li>
                    <a class="dropdown-item" href="{{ route('student.profile') }}">
                        <i class="bi bi-person me-2"></i>My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

</nav>

<script>
document.getElementById('studentSidebarToggle')?.addEventListener('click', function () {
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>
