<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Smart ERP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#f5f7fb;
            overflow-x:hidden;
            font-family:Segoe UI,sans-serif;
        }

        .sidebar{

            width:260px;
            position:fixed;
            left:0;
            top:0;
            height:100vh;
            background:#1e293b;
            color:white;
            z-index:1000;
        }

        .sidebar h3{

            padding:20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,.1);
        }

        .sidebar a{

            display:block;
            color:white;
            padding:15px 20px;
            text-decoration:none;
            transition:.3s;
        }

        .sidebar a:hover{

            background:#2563eb;
        }

        .main{

            margin-left:260px;
        }

        .navbar-custom{

            background:white;
            padding:15px 25px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        .content{

            padding:25px;
        }

        .footer{

            background:white;
            text-align:center;
            padding:15px;
            margin-top:30px;
            border-top:1px solid #ddd;
        }

        @media(max-width:991px){

            .sidebar{

                margin-left:-260px;
            }

            .sidebar.active{

                margin-left:0;
            }

            .main{

                margin-left:0;
            }

        }

        .sidebar .nav-link{

    padding:12px 20px;
    transition:.3s;
    border-radius:8px;
    margin:4px 10px;
}

.sidebar .nav-link:hover{

    background:#2563eb;
    color:white !important;
}

.sidebar .nav-link.active{

    background:#2563eb;
}

.navbar{

    height:70px;
}

.dropdown-menu{

    border:none;
    border-radius:12px;
}

.input-group-text{

    border-right:none;
}

.input-group .form-control{

    border-left:none;
}

#sidebarToggle{

    width:45px;
    height:45px;
}

footer{

    position:relative;
    bottom:0;
    width:100%;
    background:#fff;
    border-top:1px solid #e5e7eb;
}

footer strong{

    color:#2563eb;
}

footer .text-primary{

    font-weight:600;
}

.sidebar .collapse .nav-link{

    font-size:14px;
    padding:10px 15px;
    color:#cbd5e1 !important;
}

.sidebar .collapse .nav-link:hover{

    background:#2563eb;
    border-radius:8px;
    color:#fff !important;
}

    </style>

</head>

<body>

@include('partials.sidebar')

<div class="main">

@include('partials.navbar')

<div class="content">

@yield('content')

</div>

@include('partials.footer')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="{{ asset('js/admin.js') }}"></script>
<!-- sweet alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>