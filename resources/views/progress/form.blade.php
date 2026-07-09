@extends('layouts.app')

@section('title', 'Progress Update')
@section('page-title', 'Progress Update')

@section('sidebar')
    <a href="{{ route('teacher.dashboard') }}"
       class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    <a href="{{ route('teacher.students.index') }}"
       class="{{ request()->routeIs('teacher.students*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard me-2"></i>Students
    </a>
    <a href="{{ route('teacher.progress.index') }}"
       class="{{ request()->routeIs('teacher.progress*') ? 'active' : '' }}">
        <i class="bi bi-graph-up-arrow me-2"></i>Progress / IEP
    </a>
@endsection

@section('content')
<div class="card mx-auto" style="max-width:480px; padding:2rem;">
    <h4 class="text-center mb-4">Progress Update</h4>

    <form method="POST"
          action="{{ $progress ? route('teacher.progress.update', $progress) : route('teacher.progress.store', $iep) }}">
        @csrf
        @if ($progress) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Student's Name</label>
            <input type="text" class="form-control" value="{{ $iep->student->student_name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Achievement Level</label>
            <select name="achievement_level" class="form-select" required>
                @foreach (['Not Started', 'In Progress', 'Achieved', 'Not Achieved'] as $level)
                    <option value="{{ $level }}"
                        {{ old('achievement_level', $progress->achievement_level ?? '') === $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="progress_date" class="form-control"
                   value="{{ old('progress_date', $progress->progress_date ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $progress->remarks ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
</div>
@endsection
