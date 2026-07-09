@extends('layouts.app')
@section('title', 'User Profile')
@section('page-title', 'User Profile')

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
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            @php $pic = $user->profile_picture ? asset('storage/'.$user->profile_picture) : null; @endphp
            @if ($pic)
                <img src="{{ $pic }}" class="rounded-circle mx-auto mb-3"
                     style="width:110px;height:110px;object-fit:cover;">
            @else
                <div class="mx-auto mb-3 rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                     style="width:110px;height:110px;font-size:2.5rem;">👤</div>
            @endif
            <h5>{{ $user->admin_name ?? $user->teacher_name ?? $user->parent_name }}</h5>
            <span class="badge bg-primary">{{ $role }}</span>

            <div class="mt-3 d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.users.edit', ['role' => $role, 'id' => $user->getKey()]) }}"
                   class="btn btn-sm btn-primary">✏ Edit</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">← Back</a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-3">Account Information</h5>
            <table class="table table-borderless table-sm">
                <tr><th style="width:180px">ID</th>
                    <td>{{ $role[0] . str_pad($user->getKey(), 3, '0', STR_PAD_LEFT) }}</td></tr>
                <tr><th>Full Name</th>
                    <td>{{ $user->admin_name ?? $user->teacher_name ?? $user->parent_name }}</td></tr>
                <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                @if ($role !== 'Admin')
                    <tr><th>Phone Number</th><td>{{ $user->phone_number ?? '-' }}</td></tr>
                @endif
                @if ($role === 'Parent')
                    <tr><th>Relationship</th><td>{{ $user->relationship ?? '-' }}</td></tr>
                    <tr><th>Address</th><td>{{ $user->address ?? '-' }}</td></tr>
                    <tr><th>Emergency Contact</th>
                        <td>{{ $user->emergency_contact_name ?? '-' }}
                            {{ $user->emergency_contact_phone ? '(' . $user->emergency_contact_phone . ')' : '' }}</td></tr>
                @endif
                @if ($role === 'Parent' && $user->children->count())
                    <tr><th>Children</th>
                        <td>
                            @foreach ($user->children as $child)
                                <a href="{{ route('admin.students.show', $child) }}">
                                    {{ $child->student_name }}
                                </a>
                                ({{ $child->schoolClass->class_name ?? '-' }})<br>
                            @endforeach
                        </td>
                    </tr>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
