@extends('layouts.app')
@section('title', 'Parent Dashboard')
@section('page-title', 'Dashboard')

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
@php $parent = auth('parent')->user(); @endphp

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-stat">
            <div class="label">My Children</div>
            <h2>{{ $parent->children->count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat">
            <div class="label">Active IEPs</div>
            <h2>{{ $parent->children->flatMap->ieps->where('status','Active')->count() }}</h2>
        </div>
    </div>
</div>

@forelse ($parent->children as $child)
    <div class="card mb-4 p-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="mb-1">{{ $child->student_name }}</h5>
                <small class="text-muted">
                    ID: PK{{ str_pad($child->student_id, 4, '0', STR_PAD_LEFT) }} &nbsp;|&nbsp;
                    Class: {{ $child->schoolClass->class_name ?? '-' }} &nbsp;|&nbsp;
                    Disability: {{ $child->disability_type }}
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('parent.dashboard') }}"
                class="{{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="{{ route('parent.progress.index') }}"
                class="{{ request()->routeIs('parent.progress*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow me-2"></i>Progress
                </a>
            </div>
        </div>

        @php $latestIep = $child->ieps->sortByDesc('start_date')->first(); @endphp
        @if ($latestIep)
            <hr>
            <h6 class="mt-2">Latest IEP
                <span class="badge {{ $latestIep->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $latestIep->status }}
                </span>
            </h6>
            <div class="row mt-2">
                <div class="col-md-4">
                    <small class="text-muted d-block">Academic Goal</small>
                    <p>{{ $latestIep->academic_goal ?? 'Not set' }}</p>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Behavioural Goal</small>
                    <p>{{ $latestIep->behavioural_goal ?? 'Not set' }}</p>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Communication Goal</small>
                    <p>{{ $latestIep->communication_goal ?? 'Not set' }}</p>
                </div>
            </div>
            <small class="text-muted">
                Start: {{ $latestIep->start_date }} &nbsp;|&nbsp;
                Review: {{ $latestIep->review_date }}
            </small>

            @php $latestProgress = $latestIep->progressTrackings->sortByDesc('progress_date')->first(); @endphp
            @if ($latestProgress)
                <div class="alert alert-light mt-3 mb-0">
                    <strong>Latest Progress</strong> ({{ $latestProgress->progress_date }}):
                    <span class="badge
                        {{ $latestProgress->achievement_level === 'Achieved' ? 'bg-success' :
                           ($latestProgress->achievement_level === 'In Progress' ? 'bg-warning text-dark' :
                           ($latestProgress->achievement_level === 'Not Achieved' ? 'bg-danger' : 'bg-secondary')) }}">
                        {{ $latestProgress->achievement_level }}
                    </span>
                    &nbsp; {{ $latestProgress->remarks }}
                </div>
            @endif
        @else
            <hr>
            <p class="text-muted mb-0">No IEP created yet.</p>
        @endif
    </div>
@empty
    <div class="alert alert-info">No children linked to your account yet.</div>
@endforelse
@endsection
