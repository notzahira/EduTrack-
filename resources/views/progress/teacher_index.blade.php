@extends('layouts.app')
@section('title', 'Student Progress')
@section('page-title', 'Student Progress')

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
<form method="GET" class="d-flex gap-2 mb-4">
    <input type="text" name="search" class="form-control" style="max-width:260px"
           placeholder="Search student name..." value="{{ request('search') }}">
    <button class="btn btn-outline-secondary">🔍</button>
</form>

<div class="accordion" id="progressAccordion">
@foreach ($students as $student)
    <div class="accordion-item mb-2 border rounded">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed fw-semibold" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#student-{{ $student->student_id }}">
                {{ $student->student_name }}
                &nbsp;<span class="text-muted fw-normal">| {{ $student->disability_type }}</span>
                &nbsp;<span class="text-muted fw-normal ms-2">
                    Class: {{ $student->schoolClass->class_name ?? '-' }}
                </span>
            </button>
        </h2>
        <div id="student-{{ $student->student_id }}" class="accordion-collapse collapse">
            <div class="accordion-body pt-2">

                @forelse ($student->ieps->sortByDesc('start_date') as $iep)
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                            <span class="fw-semibold">IEP: {{ $iep->start_date }} → {{ $iep->review_date }}</span>
                            <span class="badge {{ $iep->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $iep->status }}
                            </span>
                            <a href="{{ route('teacher.iep.edit', $iep) }}"
                               class="btn btn-sm btn-outline-primary ms-auto">✏ Edit IEP</a>
                        </div>

                        <table class="table table-sm table-hover bg-white rounded">
                            <thead style="background:#aef0ff;">
                                <tr>
                                    <th>Date</th>
                                    <th>Achievement Level</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($iep->progressTrackings->sortByDesc('progress_date') as $p)
                                <tr>
                                    <td>{{ $p->progress_date }}</td>
                                    <td>
                                        <span class="badge
                                            {{ $p->achievement_level === 'Achieved' ? 'bg-success' :
                                               ($p->achievement_level === 'In Progress' ? 'bg-warning text-dark' :
                                               ($p->achievement_level === 'Not Achieved' ? 'bg-danger' : 'bg-secondary')) }}">
                                            {{ $p->achievement_level }}
                                        </span>
                                    </td>
                                    <td>{{ $p->remarks }}</td>
                                    <td>
                                        <a href="{{ route('teacher.progress.edit', $p) }}"
                                           class="btn btn-sm btn-primary">✏</a>
                                        <form action="{{ route('teacher.progress.destroy', $p) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this progress entry?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger">🗑</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center">No progress entries yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>

                        {{-- Aligned buttons --}}
                        <div class="d-flex gap-2 mt-1">
                            <a href="{{ route('teacher.progress.create', $iep) }}"
                               class="btn btn-success btn-sm">+ Add Progress</a>
                            <a href="{{ route('teacher.reports.preview', $student) }}"
                               class="btn btn-primary btn-sm">📄 Generate Report</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No IEP created yet.</p>
                    <a href="{{ route('teacher.iep.create') }}?student_id={{ $student->student_id }}"
                       class="btn btn-sm btn-success">+ Create IEP</a>
                @endforelse

            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
