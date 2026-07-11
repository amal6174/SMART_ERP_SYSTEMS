<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart ERP | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0d6efd,#6610f2);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:Segoe UI,sans-serif;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:#fff;
            border-radius:15px;
            box-shadow:0 15px 35px rgba(0,0,0,.25);
            padding:40px;
        }

        .logo{
            width:80px;
            height:80px;
            background:#0d6efd;
            color:#fff;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:35px;
            margin:auto;
        }

        .form-control{
            height:50px;
        }

        .btn-login{
            height:50px;
            font-size:18px;
            font-weight:600;
        }

        .title{
            font-weight:bold;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="logo mb-3">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <h3 class="title">Smart ERP</h3>

        <p class="text-muted">
            Sign in to continue
        </p>

    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter Email"
                value="{{ old('email') }}"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter Password"
                required>

        </div>

        <div class="d-flex justify-content-between mb-3">

            <div class="form-check">

                <input class="form-check-input" type="checkbox">

                <label class="form-check-label">
                    Remember Me
                </label>

            </div>

            <a href="#">
                Forgot Password?
            </a>

        </div>

        <button class="btn btn-primary w-100 btn-login">

            <i class="bi bi-box-arrow-in-right"></i>

            Login

        </button>

    </form>

    <hr>

    <div class="text-center text-muted">

        © {{ date('Y') }} Smart ERP

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>