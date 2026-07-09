@extends('layouts.app')

@section('title', $user ? 'Edit User' : 'Add User')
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
<div class="card mx-auto" style="max-width:480px; padding:2rem;">
    <h4 class="text-center mb-4">User Information</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $user ? route('admin.users.update', ['role' => $role, 'id' => $user->getKey()]) : route('admin.users.store') }}">
        @csrf
        @if ($user) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->teacher_name ?? $user->parent_name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password {{ $user ? '(leave blank to keep unchanged)' : '' }}</label>
            <input type="password" name="password" class="form-control" {{ $user ? '' : 'required' }}>
        </div>

        @if (!$user)
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="Teacher">Teacher</option>
                    <option value="Parent">Parent</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Phone No.</label>
            <input type="text" name="phone_number" class="form-control"
                   value="{{ old('phone_number', $user->phone_number ?? '') }}">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
</div>
@endsection
