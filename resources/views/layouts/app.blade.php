<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'EduTrack Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #eaf3ff; font-family: 'Segoe UI', Arial, sans-serif; margin:0; }
        .sidebar { background-color: #0f1f3d; min-height: 100vh; width: 220px; color: #fff;
                   position: fixed; top:0; left:0; display:flex; flex-direction:column;
                   overflow-y:auto; z-index:100; }
        .sidebar .brand { display:flex; align-items:center; gap:10px; padding:1rem 1.2rem;
                          border-bottom:1px solid #1e3a5f; }
        .sidebar .brand img { width:32px; height:32px; object-fit:contain; }
        .sidebar .brand span { font-weight:bold; font-size:1.05rem; color:#4fd1ff; }
        .sidebar a { display:flex; align-items:center; padding:0.65rem 1.2rem;
                     color:#cfe3ff; text-decoration:none; font-size:0.9rem; }
        .sidebar a.active, .sidebar a:hover { background-color:#16294f; color:#fff; }
        .sidebar .sidebar-bottom { margin-top:auto; border-top:1px solid #1e3a5f; }
        .sidebar .sidebar-bottom button { display:flex; align-items:center; text-decoration: none;
                                          padding:0.65rem 1.2rem; font-size:0.9rem; }
        .main-content { margin-left:220px; padding:0; }
        .topbar { display:flex; justify-content:space-between; align-items:center;
                  background:#fff; padding:0.75rem 2rem; border-bottom:1px solid #dce8f5;
                  position:sticky; top:0; z-index:99; }
        .topbar h4 { margin:0; font-size:1.1rem; color:#0f1f3d; }
        .topbar .user-chip { display:flex; align-items:center; gap:10px;
                             text-decoration:none; color:#0f1f3d; }
        .topbar .user-chip img { width:38px; height:38px; border-radius:50%;
                                  object-fit:cover; }
        .topbar .user-chip .no-pic { width:38px; height:38px; border-radius:50%;
                                      background:#e2e8f0; display:flex; align-items:center;
                                      justify-content:center; color:#0f1f3d; font-size:1.1rem; }
        .topbar .user-chip .uinfo strong { display:block; font-size:0.9rem; line-height:1.2; }
        .topbar .user-chip .uinfo small { color:#6c757d; font-size:0.78rem; }
        .page-body { padding:1.5rem 2rem; }
        .card-stat { background:#fff; border-radius:12px; padding:1.5rem; text-align:center;
                     box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .card-stat h2 { font-size:2rem; font-weight:700; margin:0; }
        .card-stat .label { color:#6c757d; font-size:0.85rem; }
    </style>
</head>
<body>

{{-- Logout Modal --}}
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Are you sure you want to log out?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Yes, Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="sidebar">
    <div class="brand">
        {{-- Custom logo: place your logo at public/images/logo.png --}}
        @if (file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="EduTrack Logo">
        @else
            <i class="bi bi-book-fill" style="font-size:1.5rem;color:#4fd1ff;"></i>
        @endif
        <span>EduTrack</span>
    </div>

    @yield('sidebar')

    <div class="sidebar-bottom">
        <button class="btn btn-link text-light w-100 text-start"
                data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right me-2"></i>Log Out
        </button>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h4>@yield('page-title')</h4>
        @php
            $authUser    = auth('admin')->user() ?? auth('teacher')->user() ?? auth('parent')->user();
            $displayName = $authUser?->admin_name ?? $authUser?->teacher_name ?? $authUser?->parent_name ?? 'User';
            $guardLabel  = auth('admin')->check() ? 'Admin' : (auth('teacher')->check() ? 'Teacher' : 'Parent');
            $picPath     = $authUser?->profile_picture ? asset('storage/' . $authUser->profile_picture) : null;
        @endphp
        <a href="{{ route('account.show') }}" class="user-chip">
            @if ($picPath)
                <img src="{{ $picPath }}" alt="Profile">
            @else
                <div class="no-pic"><i class="bi bi-person-fill"></i></div>
            @endif
            <div class="uinfo">
                <strong>{{ $displayName }}</strong>
                <small>{{ $guardLabel }}</small>
            </div>
        </a>
    </div>

    <div class="page-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
