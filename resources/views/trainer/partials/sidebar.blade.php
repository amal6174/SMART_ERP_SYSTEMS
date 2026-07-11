<div class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-person-workspace fs-4 text-white"></i>
        </div>
        <div class="fw-bold text-white">Smart ERP</div>
        <small class="text-light opacity-75">Trainer Portal</small>
    </div>

    {{-- Trainer profile mini card --}}
    @php $trainer = Auth::user()->trainer; @endphp
    <div class="d-flex align-items-center gap-2 px-3 py-3 border-bottom border-secondary">
        <div class="rounded-circle bg-white d-flex align-items-center justify-content-center fw-bold text-primary flex-shrink-0"
             style="width:38px;height:38px;font-size:15px;">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <div style="min-width:0;">
            <div class="text-white fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
            <small class="text-light opacity-75 text-truncate d-block">{{ $trainer?->specialization ?? 'Trainer' }}</small>
        </div>
    </div>

    <ul class="nav flex-column mt-2">

        <li class="nav-item">
            <a href="{{ route('trainer.dashboard') }}"
               class="nav-link {{ request()->routeIs('trainer.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <div class="section-label">My Work</div>

        {{-- My Batches --}}
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('trainer.batches.*') ? 'active' : '' }}"
               data-bs-toggle="collapse" href="#batchMenu">
                <span><i class="bi bi-collection-fill me-2"></i>My Batches</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
            <div class="collapse {{ request()->routeIs('trainer.batches.*') ? 'show' : '' }}" id="batchMenu">
                <ul class="nav flex-column ms-3">
                    <li><a href="{{ route('trainer.batches.index') }}" class="nav-link">All Batches</a></li>
                </ul>
            </div>
        </li>

        {{-- Students --}}
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('trainer.students.*') ? 'active' : '' }}"
               data-bs-toggle="collapse" href="#studentMenu">
                <span><i class="bi bi-people-fill me-2"></i>Students</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
            <div class="collapse {{ request()->routeIs('trainer.students.*') ? 'show' : '' }}" id="studentMenu">
                <ul class="nav flex-column ms-3">
                    <li><a href="{{ route('trainer.students.index') }}" class="nav-link">My Students</a></li>
                </ul>
            </div>
        </li>

        {{-- Attendance --}}
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('trainer.attendance.*') ? 'active' : '' }}"
               data-bs-toggle="collapse" href="#attendMenu">
                <span><i class="bi bi-calendar-check-fill me-2"></i>Attendance</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
            <div class="collapse {{ request()->routeIs('trainer.attendance.*') ? 'show' : '' }}" id="attendMenu">
                <ul class="nav flex-column ms-3">
                    <li><a href="{{ route('trainer.attendance.create') }}" class="nav-link">Mark Attendance</a></li>
                    <li><a href="{{ route('trainer.attendance.index') }}" class="nav-link">Attendance History</a></li>
                </ul>
            </div>
        </li>

        <div class="section-label">Account</div>

        <li class="nav-item">
            <a href="{{ route('trainer.profile') }}"
               class="nav-link {{ request()->routeIs('trainer.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-fill me-2"></i> My Profile
            </a>
        </li>

        {{-- AI Chatbot --}}
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('trainer.chatbot.*') ? 'active' : '' }}"
               data-bs-toggle="collapse" href="#chatbotMenu">
                <span><i class="bi bi-robot me-2"></i>AI Assistant</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
            <div class="collapse {{ request()->routeIs('trainer.chatbot.*') ? 'show' : '' }}" id="chatbotMenu">
                <ul class="nav flex-column ms-3">
                    <li><a href="{{ route('trainer.chatbot.index') }}" class="nav-link">Chat</a></li>
                    <li><a href="{{ route('trainer.chatbot.history') }}" class="nav-link">Chat History</a></li>
                </ul>
            </div>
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
