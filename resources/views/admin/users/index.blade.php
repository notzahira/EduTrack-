@extends('layouts.app')
@section('title', 'Manage Users')
@section('page-title', 'User Management')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <i class="bi bi-people me-2"></i>Manage Users
    </a>
    <a href="{{ route('admin.classes.index') }}"
       class="{{ request()->routeIs('admin.classes*') ? 'active' : '' }}">
        <i class="bi bi-building me-2"></i>Classes
    </a>
    <a href="{{ route('admin.students.index') }}"
       class="{{ request()->routeIs('admin.students*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard me-2"></i>Students
    </a>
@endsection

@section('content')

<form method="GET" class="d-flex gap-2 mb-4">
    <input type="text" name="search" class="form-control" style="max-width:260px"
           placeholder="Search name..." value="{{ request('search') }}">
    <select name="role" class="form-select" style="max-width:200px">
        <option value="">All Roles</option>
        <option value="teacher" {{ request('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
        <option value="parent" {{ request('role') == 'parent' ? 'selected' : '' }}>Parent</option>
        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
    <button class="btn btn-outline-secondary">🔍 Search</button>
    <a href="{{ route('admin.users.create') }}" class="btn btn-success ms-auto">+ Add User</a>
</form>

{{-- Teachers Table --}}
@if (!request('role') || request('role') === 'teacher')
<h5 class="mt-3 mb-2">Teachers</h5>
<table class="table bg-white rounded shadow-sm mb-4">
    <thead style="background:#aef0ff;">
        <tr><th>Name</th><th>ID</th><th>Email</th><th>Phone</th><th>Action</th></tr>
    </thead>
    <tbody>
    @forelse ($teachers as $u)
        <tr>
            <td>
                <a href="{{ route('admin.users.show', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                class="fw-semibold text-decoration-none">
                    {{ $u->display_name }}
                </a>
            </td>
            <td>{{ $u->display_id }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->phone_number ?? '-' }}</td>
            <td>
                <a href="{{ route('admin.users.edit', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                   class="btn btn-sm btn-primary">✏ Edit</a>
                <form action="{{ route('admin.users.destroy', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete {{ $u->display_name }}? This action cannot be undone.');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted text-center">No teachers found.</td></tr>
    @endforelse
    </tbody>
</table>
@endif

{{-- Parents Table --}}
@if (!request('role') || request('role') === 'parent')
<h5 class="mt-3 mb-2">Parents</h5>
<table class="table bg-white rounded shadow-sm mb-4">
    <thead style="background:#aef0ff;">
        <tr><th>Name</th><th>ID</th><th>Email</th><th>Phone</th><th>Action</th></tr>
    </thead>
    <tbody>
    @forelse ($parents as $u)
        <tr>
            <td>
                <a href="{{ route('admin.users.show', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                class="fw-semibold text-decoration-none">
                    {{ $u->display_name }}
                </a>
            </td>
            <td>{{ $u->display_id }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->phone_number ?? '-' }}</td>
            <td>
                <a href="{{ route('admin.users.edit', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                   class="btn btn-sm btn-primary">✏ Edit</a>
                <form action="{{ route('admin.users.destroy', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete {{ $u->display_name }}? This action cannot be undone.');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted text-center">No parents found.</td></tr>
    @endforelse
    </tbody>
</table>
@endif

{{-- Admins Table --}}
@if (!request('role') || request('role') === 'admin')
<h5 class="mt-3 mb-2">Administrators</h5>
<table class="table bg-white rounded shadow-sm mb-4">
    <thead style="background:#aef0ff;">
        <tr><th>Name</th><th>ID</th><th>Email</th><th>Action</th></tr>
    </thead>
    <tbody>
    @forelse ($admins as $u)
        <tr>
            <td>
                <a href="{{ route('admin.users.show', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                class="fw-semibold text-decoration-none">
                    {{ $u->display_name }}
                </a>
            </td>
            <td>{{ $u->display_id }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <a href="{{ route('admin.users.edit', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                   class="btn btn-sm btn-primary">✏ Edit</a>
                <form action="{{ route('admin.users.destroy', ['role' => $u->role, 'id' => $u->getKey()]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete {{ $u->display_name }}? This action cannot be undone.');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-muted text-center">No admins found.</td></tr>
    @endforelse
    </tbody>
</table>
@endif

@endsection
