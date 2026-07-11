<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Smart ERP – Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#f0f4f8; overflow-x:hidden; font-family:'Segoe UI',sans-serif; }

        .sidebar {
            width:260px; position:fixed; left:0; top:0;
            height:100vh; background:#1a1a2e;
            color:white; z-index:1000; overflow-y:auto;
        }
        .sidebar-brand {
            padding:20px; text-align:center;
            border-bottom:1px solid rgba(255,255,255,.12);
        }
        .sidebar-brand .brand-icon {
            width:54px; height:54px; border-radius:50%;
            background:linear-gradient(135deg,#667eea,#764ba2);
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 8px;
        }
        .sidebar .nav-link {
            padding:11px 18px; transition:.25s;
            border-radius:8px; margin:3px 10px;
            color:#94a3b8 !important; font-size:14px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:#fff !important;
        }
        .sidebar .collapse .nav-link {
            font-size:13px; padding:9px 14px; color:#64748b !important;
        }
        .sidebar .collapse .nav-link:hover {
            background:rgba(102,126,234,.3); color:#fff !important;
        }
        .section-label {
            font-size:10px; font-weight:700; letter-spacing:1.2px;
            color:#475569; text-transform:uppercase;
            padding:12px 20px 4px;
        }
        .main { margin-left:260px; }
        .content { padding:25px; }
        .navbar-student { background:#fff; padding:12px 24px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        footer { background:#fff; border-top:1px solid #e5e7eb; padding:14px; text-align:center; margin-top:30px; }

        @media(max-width:991px) {
            .sidebar { margin-left:-260px; }
            .sidebar.active { margin-left:0; }
            .main { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>

@include('student.partials.sidebar')

<div class="main">
    @include('student.partials.navbar')
    <div class="content">
        @yield('content')
    </div>
    @include('student.partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@stack('scripts')
</body>
</html>
