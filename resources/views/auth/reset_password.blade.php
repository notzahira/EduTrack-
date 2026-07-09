<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - EduTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin:0; height:100vh; display:flex; }
        .login-panel { flex:1; background:#5b7a9a; display:flex; align-items:center; justify-content:center; }
        .login-box { width:340px; }
        .login-box h2 { color:#fff; margin-bottom:0.5rem; }
        .login-box p { color:#cfe3ff; margin-bottom:1.5rem; font-size:0.9rem; }
        .brand-panel { flex:1; background:#1c2b3a; color:#4fd1ff; display:flex;
                       align-items:center; justify-content:center; font-size:2rem; font-weight:bold; }
        .btn-submit { background:#f6e05e; border:none; color:#1c2b3a; font-weight:bold; }
        .req { font-size:0.8rem; color:#cfe3ff; margin-top:4px; }
    </style>
</head>
<body>
    <div class="login-panel">
        <div class="login-box">
            <h2>Reset Password</h2>
            <p>Enter your new password below.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <input type="password" name="password" class="form-control"
                           placeholder="New Password" required>
                    <div class="req">Min 8 characters, 1 uppercase letter, 1 number</div>
                </div>

                <div class="mb-3">
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Confirm New Password" required>
                </div>

                <button type="submit" class="btn btn-submit w-100">Reset Password</button>
            </form>

            <div class="mt-3 text-center">
                <a href="{{ route('login') }}" class="text-light">← Back to Login</a>
            </div>
        </div>
    </div>
    <div class="brand-panel">📘 EduTrack</div>
</body>
</html>
