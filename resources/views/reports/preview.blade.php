@extends('layouts.app')
@section('title', 'IEP Report')
@section('page-title', 'Reports')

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
<div class="card p-4" style="max-width:780px; margin:auto;">
    <div class="text-center mb-4">
        <h4>IEP Progress Report</h4>
        <p class="text-muted mb-0">Individual Education Plan — {{ now()->format('d/m/Y') }}</p>
    </div>

    {{-- Student Info --}}
    <table class="table table-bordered table-sm mb-4">
        <tr>
            <th style="width:180px">Student Name</th>
            <td>{{ $student->student_name }}</td>
            <th style="width:120px">Gender</th>
            <td>{{ $student->gender }}</td>
        </tr>
        <tr>
            <th>IC Number</th>
            <td>{{ $student->ic_number }}</td>
            <th>Date of Birth</th>
            <td>{{ $student->date_of_birth }}</td>
        </tr>
        <tr>
            <th>Class</th>
            <td>{{ $student->schoolClass->class_name ?? '-' }}</td>
            <th>Disability Type</th>
            <td>{{ $student->disability_type }}</td>
        </tr>
        <tr>
            <th>Parent / Guardian</th>
            <td>{{ $student->parentUser->parent_name ?? '-' }}</td>
            <th>Contact</th>
            <td>{{ $student->parentUser->phone_number ?? '-' }}</td>
        </tr>
    </table>

    {{-- IEPs --}}
    @foreach ($student->ieps->sortByDesc('start_date') as $iep)
    <div class="border rounded p-3 mb-4">
        <div class="d-flex justify-content-between mb-3">
            <h6 class="mb-0">IEP #{{ $loop->iteration }}</h6>
            <span class="badge {{ $iep->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                {{ $iep->status }}
            </span>
        </div>

        <table class="table table-bordered table-sm mb-3">
            <tr>
                <th>Diagnosis / Category</th>
                <td>{{ $iep->diagnosis ?? '-' }}</td>
                <th>Curriculum</th>
                <td>{{ $iep->curriculum ?? '-' }}</td>
            </tr>
            <tr>
                <th>Start Date</th>
                <td>{{ $iep->start_date }}</td>
                <th>Review Date</th>
                <td>{{ $iep->review_date }}</td>
            </tr>
            <tr>
                <th>IEP Focus</th>
                <td colspan="3">
                    {{ $iep->focus_functional ? '☑ Functional ' : '☐ Functional ' }}
                    {{ $iep->focus_academic ? '☑ Academic' : '☐ Academic' }}
                </td>
            </tr>
        </table>

        <table class="table table-bordered table-sm mb-3">
            <tr>
                <th>Prior Knowledge</th>
                <td>{{ $iep->prior_knowledge ?? '-' }}</td>
            </tr>
            <tr>
                <th>Ability / Strengths</th>
                <td>{{ $iep->ability ?? '-' }}</td>
            </tr>
            <tr>
                <th>Medical Needs</th>
                <td>{{ $iep->medical_needs ?? '-' }}</td>
            </tr>
            <tr>
                <th>Support Service Needs</th>
                <td>{{ $iep->support_needs ?? '-' }}</td>
            </tr>
            <tr>
                <th>Assistive Device</th>
                <td>{{ $iep->assistive_device ?? '-' }}</td>
            </tr>
            <tr>
                <th>Main Challenge</th>
                <td>{{ $iep->main_challenge ?? '-' }}</td>
            </tr>
            <tr>
                <th>Long-term Goal</th>
                <td>{{ $iep->long_term_goal ?? '-' }}</td>
            </tr>
        </table>

        <table class="table table-bordered table-sm mb-3">
            <thead style="background:#eaf3ff;">
                <tr>
                    <th>Short-term Goal</th>
                    <th>Intervention Strategy</th>
                    <th>Achievement</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Academic:</strong> {{ $iep->academic_goal ?? '-' }}<br>
                        <strong>Behavioural:</strong> {{ $iep->behavioural_goal ?? '-' }}<br>
                        <strong>Communication:</strong> {{ $iep->communication_goal ?? '-' }}
                    </td>
                    <td>{{ $iep->intervention_strategy ?? '-' }}</td>
                    <td>{{ $iep->achievement ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Progress Records --}}
        @if ($iep->progressTrackings->count())
        <h6>Progress Records</h6>
        <table class="table table-bordered table-sm">
            <thead style="background:#eaf3ff;">
                <tr><th>Date</th><th>Achievement Level</th><th>Remarks</th></tr>
            </thead>
            <tbody>
            @foreach ($iep->progressTrackings->sortByDesc('progress_date') as $p)
                <tr>
                    <td>{{ $p->progress_date }}</td>
                    <td>{{ $p->achievement_level }}</td>
                    <td>{{ $p->remarks }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endforeach

    {{-- Special Remarks --}}
    @if ($student->remarks->count())
    <h6>Special Remarks</h6>
    <table class="table table-bordered table-sm mb-4">
        <thead style="background:#eaf3ff;">
            <tr><th>Date</th><th>By</th><th>Remark</th></tr>
        </thead>
        <tbody>
        @foreach ($student->remarks as $r)
            <tr>
                <td>{{ $r->created_at->format('d/m/Y') }}</td>
                <td>{{ $r->added_by_role }} - {{ $r->added_by_name }}</td>
                <td>{{ $r->remark }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('teacher.progress.index') }}" class="btn btn-secondary">← Back</a>
        <a href="{{ route('teacher.reports.pdf', $student) }}" class="btn btn-danger">
            📄 Export to PDF
        </a>
    </div>
</div>
@endsection
