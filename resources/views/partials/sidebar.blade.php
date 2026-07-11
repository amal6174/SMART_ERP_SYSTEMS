<div class="sidebar">

    <h3 class="text-center py-3 border-bottom">
        <i class="bi bi-mortarboard-fill"></i>
        Smart ERP
    </h3>

    <ul class="nav flex-column mt-3">

        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

 <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#studentMenu">

        <span>
            <i class="bi bi-people-fill me-2"></i>
            Students
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="studentMenu">

        <ul class="nav flex-column ms-3">

            <li>
                <a href="{{route('students.index')}}" class="nav-link text-white">
                    <i class="bi bi-list"></i>
                    All Students
                </a>
            </li>

            <li>
                <a href="{{route('students.create')}}" class="nav-link text-white">
                    <i class="bi bi-person-plus"></i>
                    Add Student
                </a>
            </li>

            <li>
                <a href="{{ route('attendance.create') }}" class="nav-link text-white">
                    <i class="bi bi-calendar-check"></i>
                    Attendance
                </a>
            </li>

            <li>
                <a href="{{ route('fees.create') }}" class="nav-link text-white">
                    <i class="bi bi-cash-stack"></i>
                    Fees
                </a>
            </li>

        </ul>

    </div>

</li>
    <!-- trainer -->
      <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#trainerMenu">

        <span>
            <i class="bi bi-person-workspace me-2"></i>
            Trainers
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="trainerMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('trainers.index') }}" class="nav-link text-white">All Trainers</a></li>
            <li><a href="{{ route('trainers.create') }}" class="nav-link text-white">Add Trainer</a></li>
            <li><a href="#" class="nav-link text-white">Assign Batch</a></li>

        </ul>

    </div>

</li>
        <!-- course -->
      <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#courseMenu">

        <span>
            <i class="bi bi-book-half me-2"></i>
            Courses
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="courseMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('courses.index') }}" class="nav-link text-white">All Courses</a></li>
            <li><a href="{{ route('courses.create') }}" class="nav-link text-white">Add Course</a></li>

        </ul>

    </div>

</li>




     <!-- batches -->



     <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#batchesMenu">

        <span>
            <i class="bi bi-book-half me-2"></i>
            Batches
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="batchesMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{route('student-batches.index')}}" class="nav-link text-white">All Batches</a></li>
            <li><a href="{{route('student-batches.create')}}" class="nav-link text-white">Add Batch</a></li>
            
        </ul>

    </div>

</li>


      <!-- Attendence  -->
       <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#attendanceMenu">

        <span>
            <i class="bi bi-calendar-check me-2"></i>
            Attendance
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="attendanceMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('attendance.index') }}" class="nav-link text-white">All Records</a></li>
            <li><a href="{{ route('attendance.create') }}" class="nav-link text-white">Mark Attendance</a></li>
            <li><a href="{{ route('reports.attendance') }}" class="nav-link text-white">Daily Report</a></li>
            <li><a href="{{ route('reports.attendance') }}" class="nav-link text-white">Monthly Report</a></li>

        </ul>

    </div>

</li>
       <!-- Fees -->
       <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#feeMenu">

        <span>
            <i class="bi bi-cash-stack me-2"></i>
            Fees
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="feeMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('fees.create') }}" class="nav-link text-white">Collect Fee</a></li>
            <li><a href="{{ route('fees.due') }}" class="nav-link text-white">Due Fees</a></li>
            <li><a href="{{ route('fees.index') }}" class="nav-link text-white">Payment History</a></li>

        </ul>

    </div>

</li>
          <!-- Placements -->
       <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#placementMenu">

        <span>
            <i class="bi bi-briefcase-fill me-2"></i>
            Placements
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="placementMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('placements.index') }}" class="nav-link text-white">All Placements</a></li>
            <li><a href="{{ route('placements.create') }}" class="nav-link text-white">Add Placement</a></li>
            <li><a href="{{ route('placements.report') }}" class="nav-link text-white">Placement Report</a></li>

        </ul>

    </div>

</li>
         <!-- Ai chatboat -->
        <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#chatMenu">

        <span>
            <i class="bi bi-robot me-2"></i>
            AI Chatbot
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="chatMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('chatbot.index') }}" class="nav-link text-white">Chat</a></li>
            <li><a href="{{ route('chatbot.history') }}" class="nav-link text-white">Chat History</a></li>

        </ul>

    </div>

</li>
         <!-- Reports -->

      <li class="nav-item">

    <a class="nav-link text-white d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#reportMenu">

        <span>
            <i class="bi bi-graph-up-arrow me-2"></i>
            Reports
        </span>

        <i class="bi bi-chevron-down"></i>

    </a>

    <div class="collapse" id="reportMenu">

        <ul class="nav flex-column ms-3">

            <li><a href="{{ route('reports.students') }}" class="nav-link text-white">Student Report</a></li>
            <li><a href="{{ route('reports.attendance') }}" class="nav-link text-white">Attendance Report</a></li>
            <li><a href="{{ route('reports.fees') }}" class="nav-link text-white">Fee Report</a></li>

        </ul>

    </div>

</li>
        <!-- setting -->
        <li class="nav-item">
            <a href="{{ route('settings.profile') }}" class="nav-link text-white">
                <i class="bi bi-gear-fill me-2"></i>
                Settings
            </a>
        </li>

        <li class="nav-item mt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="btn btn-danger w-100">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>
        </li>

    </ul>

</div>