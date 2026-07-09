@extends('layouts.app')

@section('title', "My Child's Progress")
@section('page-title', "My Child's Progress")

@section('sidebar')
    <a href="{{ route('parent.dashboard') }}"
       class="{{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    <a href="{{ route('parent.progress.index') }}"
       class="{{ request()->routeIs('parent.progress*') ? 'active' : '' }}">
        <i class="bi bi-graph-up-arrow me-2"></i>Progress
    </a>
@endsection

@section('content')
    @forelse ($students as $student)
        <div class="card mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">{{ $student->student_name }}</h5>
                    <small class="text-muted">
                        Class: {{ $student->schoolClass->class_name ?? '-' }} &nbsp;|&nbsp;
                        Disability: {{ $student->disability_type }}
                    </small>
                </div>
            </div>

            @forelse ($student->ieps->sortByDesc('start_date') as $iep)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <h6 class="mb-0">IEP Goals</h6>
                        <span class="badge {{ $iep->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $iep->status }}
                        </span>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Academic Goal</small>
                            {{ $iep->academic_goal ?? '-' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Behavioural Goal</small>
                            {{ $iep->behavioural_goal ?? '-' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Communication Goal</small>
                            {{ $iep->communication_goal ?? '-' }}
                        </div>
                    </div>

                    <small class="text-muted">
                        Start: {{ $iep->start_date }} &nbsp;|&nbsp; Review: {{ $iep->review_date }}
                    </small>

                    <hr>
                    <h6>Progress Records</h6>

                    @forelse ($iep->progressTrackings->sortByDesc('progress_date') as $p)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <span class="badge
                                    {{ $p->achievement_level === 'Achieved' ? 'bg-success' :
                                       ($p->achievement_level === 'In Progress' ? 'bg-warning text-dark' :
                                       ($p->achievement_level === 'Not Achieved' ? 'bg-danger' : 'bg-secondary')) }}">
                                    {{ $p->achievement_level }}
                                </span>
                                &nbsp; {{ $p->remarks }}
                            </div>
                            <small class="text-muted">{{ $p->progress_date }}</small>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No progress entries yet.</p>
                    @endforelse
                </div>
            @empty
                <p class="text-muted">No IEP records yet for this child.</p>
            @endforelse
        </div>
    @empty
        <div class="alert alert-info">No children linked to your account. Please contact the school admin.</div>
    @endforelse
@endsection
