<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In - EduTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            height:100vh;
            display:flex;
            font-family:'Segoe UI',sans-serif;
            overflow:hidden;
        }

        .login-panel{
            flex:1;
            background:#5b7a9a;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{
            width:340px;
        }

        .login-box h2{
            color:white;
            font-size:42px;
            font-weight:700;
            margin-bottom:35px;
        }

        .form-control{
            height:46px;
            border-radius:8px;
        }

        .btn-login{
            height:46px;
            border:none;
            border-radius:8px;
            background:#f6e05e;
            color:#1c2b3a;
            font-weight:bold;
        }

        .btn-login:hover{
            background:#efd548;
        }

        .forgot-link{
            color:white;
            text-decoration:none;
        }

        .forgot-link:hover{
            text-decoration:underline;
        }

        .brand-panel{
            flex:1;
            position:relative;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;

            background:
                linear-gradient(
                    rgba(28,43,58,.82),
                    rgba(28,43,58,.82)
                ),
                url('{{ asset("images/login-overlay.png") }}');

            background-size:cover;
            background-position:center;
        }

        .brand-content{
            position:relative;
            z-index:2;
            text-align:center;
            width:80%;
        }

        .brand-logo{
            width:95px;
            margin-bottom:20px;
        }

        .brand-content h1{
            color:#4fd1ff;
            font-size:56px;
            font-weight:700;
            margin-bottom:10px;
        }

        .brand-content p{
            color:white;
            font-size:20px;
            line-height:1.6;
            margin-bottom:0;
        }

        @media(max-width:900px){

            body{
                flex-direction:column;
            }

            .login-panel,
            .brand-panel{
                width:100%;
                height:50%;
            }

            .brand-content h1{
                font-size:42px;
            }

            .brand-content p{
                font-size:18px;
            }
        }

    </style>

</head>
<body>

<div class="login-panel">

    <div class="login-box">

        <h2>Log In</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="E-mail"
                    value="{{ old('email') }}"
                    required
                    autofocus>
            </div>

            <div class="mb-3">
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Password"
                    required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Log In
            </button>

        </form>

        <div class="mt-3 text-center">
            <a href="{{ route('password.forgot') }}" class="forgot-link">
                Forgot Password?
            </a>
        </div>

    </div>

</div>

<div class="brand-panel">

    <div class="brand-content">

        <img
            src="{{ asset('images/logo.png') }}"
            class="brand-logo"
            alt="EduTrack Logo">

        <h1>EduTrack</h1>

        <p>
            Individual Education Plan (IEP)<br>
            Management System for Special Needs Students
        </p>

    </div>

</div>

</body>
</html>
