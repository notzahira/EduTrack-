@extends('layouts.app')
@section('title', 'Class Management')
@section('page-title', 'Class Management')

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

<div class="d-flex justify-content-between mb-4">
    <span class="text-muted">{{ $classes->count() }} class(es) found</span>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-success">+ Add Class</a>
</div>

<table class="table bg-white rounded shadow-sm">
    <thead style="background:#aef0ff;">
        <tr>
            <th>Class Name</th>
            <th>Academic Year</th>
            <th>Assigned Teacher</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($classes as $c)
        <tr>
            <td>{{ $c->class_name }}</td>
            <td>{{ $c->academic_year }}</td>
            <td>
                @if ($c->teacher)
                    {{ $c->teacher->teacher_name }}
                @else
                    <span class="text-muted">Not assigned</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.classes.edit', $c) }}" class="btn btn-sm btn-primary">✏ Edit</a>
                <form action="{{ route('admin.classes.destroy', $c) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete class {{ $c->class_name }}?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">No classes yet.</td></tr>
    @endforelse
    </tbody>
</table>

@endsection
