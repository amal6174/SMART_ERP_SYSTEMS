<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">

    <div class="container-fluid">

        <!-- Sidebar Toggle -->
        <button class="btn btn-outline-primary me-3" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>

        <!-- Search -->
        <form class="d-none d-md-flex" style="width:300px;">
            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       class="form-control"
                       placeholder="Search...">

            </div>
        </form>

        <div class="ms-auto d-flex align-items-center">

            Notifications
            <button class="btn position-relative me-3">

                <i class="bi bi-bell fs-5"></i>

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    3
                </span>

            </button>

            Date
            <div class="me-4 text-muted d-none d-lg-block">

                <i class="bi bi-calendar-event"></i>

                {{ now()->format('d M Y') }}

            </div>

            <!-- Profile Dropdown -->

            <div class="dropdown">

                <a href="#"
                   class="d-flex align-items-center text-decoration-none dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <img src="https://ui-avatars.com/api/?name=Admin&background=2563eb&color=fff"
                         width="40"
                         height="40"
                         class="rounded-circle me-2">

                    <strong>

                        {{ Auth::user()->name }}

                    </strong>

                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow">

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person"></i>
                            Profile
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear"></i>
                            Settings
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <form action="{{ route('logout') }}" method="POST">

                            @csrf

                            <button class="dropdown-item text-danger">

                                <i class="bi bi-box-arrow-right"></i>

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>

<script>

document.getElementById('sidebarToggle').addEventListener('click',function(){

    document.querySelector('.sidebar').classList.toggle('active');

});

</script>