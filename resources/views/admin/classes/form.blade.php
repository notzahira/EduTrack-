@extends('layouts.app')
@section('title', $class ? 'Edit Class' : 'Add Class')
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
<div class="card mx-auto p-4" style="max-width:480px;">
    <h4 class="text-center mb-4">{{ $class ? 'Edit Class' : 'Add Class' }}</h4>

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
          action="{{ $class ? route('admin.classes.update', $class) : route('admin.classes.store') }}">
        @csrf
        @if ($class) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Class Name</label>
            <input type="text" name="class_name" class="form-control"
                   value="{{ old('class_name', $class->class_name ?? '') }}"
                   placeholder="e.g. Matahari" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Academic Year</label>
            <input type="number" name="academic_year" class="form-control"
                   value="{{ old('academic_year', $class->academic_year ?? date('Y')) }}"
                   placeholder="e.g. 2026" min="2000" max="2099" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Assign Teacher</label>
            <select name="teacher_id" class="form-select">
                <option value="">-- Not Assigned --</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->teacher_id }}"
                        {{ old('teacher_id', $class->teacher_id ?? '') == $t->teacher_id ? 'selected' : '' }}>
                        {{ $t->teacher_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary w-50">Cancel</a>
            <button type="submit" class="btn btn-primary w-50">
                {{ $class ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>
@endsection
