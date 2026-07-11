<div class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-mortarboard-fill fs-4 text-white"></i>
        </div>
        <div class="fw-bold text-white">Smart ERP</div>
        <small class="text-light opacity-75">Student Portal</small>
    </div>

    {{-- Student profile mini card --}}
    @php $student = Auth::user()->student; @endphp
    <div class="d-flex align-items-center gap-2 px-3 py-3 border-bottom" style="border-color:rgba(255,255,255,.1)!important;">
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
             style="width:38px;height:38px;font-size:15px;background:linear-gradient(135deg,#667eea,#764ba2);">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <div style="min-width:0;">
            <div class="text-white fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
            <small class="text-light opacity-75">Roll: {{ $student?->roll_no ?? '—' }}</small>
        </div>
    </div>

    <ul class="nav flex-column mt-2">

        <li class="nav-item">
            <a href="{{ route('student.dashboard') }}"
               class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <div class="section-label">My Learning</div>

        <li class="nav-item">
            <a href="{{ route('student.attendance.index') }}"
               class="nav-link {{ request()->routeIs('student.attendance.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill me-2"></i> My Attendance
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('student.fees.index') }}"
               class="nav-link {{ request()->routeIs('student.fees.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack me-2"></i> My Fees
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('student.placement.index') }}"
               class="nav-link {{ request()->routeIs('student.placement.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase-fill me-2"></i> Placement
            </a>
        </li>

        <div class="section-label">Tools</div>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('student.chatbot.*') ? 'active' : '' }}"
               data-bs-toggle="collapse" href="#chatbotMenu">
                <span><i class="bi bi-robot me-2"></i>AI Assistant</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
            <div class="collapse {{ request()->routeIs('student.chatbot.*') ? 'show' : '' }}" id="chatbotMenu">
                <ul class="nav flex-column ms-3">
                    <li><a href="{{ route('student.chatbot.index') }}" class="nav-link">Chat</a></li>
                    <li><a href="{{ route('student.chatbot.history') }}" class="nav-link">History</a></li>
                </ul>
            </div>
        </li>

        <div class="section-label">Account</div>

        <li class="nav-item">
            <a href="{{ route('student.profile') }}"
               class="nav-link {{ request()->routeIs('student.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-fill me-2"></i> My Profile
            </a>
        </li>

        <li class="nav-item mt-3 px-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </li>

    </ul>
</div>
