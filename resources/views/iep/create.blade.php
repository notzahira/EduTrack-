@extends('layouts.app')
@section('title', 'Create IEP')
@section('page-title', 'Individual Education Plan')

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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.iep.store') }}">
        @csrf

        {{-- SECTION A --}}
        <h5 class="mb-3 border-bottom pb-2">Section A — Student Information</h5>

        <div class="mb-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
                <option value="">Select Student</option>
                @foreach ($students as $s)
                    <option value="{{ $s->student_id }}"
                        {{ request('student_id') == $s->student_id ? 'selected' : '' }}>
                        {{ $s->student_name }} ({{ $s->schoolClass->class_name ?? 'No Class' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Category / Disability Type</label>
                <select name="diagnosis" id="diagnosis" class="form-select" required>
                    <option value="">-- Select Disability Type --</option>

                    <option value="Autism Spectrum Disorder"
                        {{old('diagnosis') == 'Autism Spectrum Disorder' ? 'selected' : ''}}>
                        Autism Spectrum Disorder
                    </option>

                    <option value="Attention Deficit Hyperactivity Disorder (ADHD)"
                        {{old('diagnosis') == 'ADHD' ? 'selected' : ''}}>
                        Attention Deficit Hyperactivity Disorder (ADHD)
                    </option>

                    <option value="Down Syndrome"
                        {{old('diagnosis') == 'Down Syndrome' ? 'selected' : ''}}>
                        Down Syndrome
                    </option>

                    <option value="Learning Disability"
                        {{old('diagnosis') == 'Learning Disability' ? 'selected' : ''}}>
                        Learning Disability
                    </option>

                    <option value="Dyslexia"
                        {{old('diagnosis') == 'Dyslexia' ? 'selected' : ''}}>
                        Dyslexia
                    </option>

                    <option value="Hearing impairment"
                        {{old('diagnosis') == 'Hearing impairment' ? 'selected' : ''}}>
                        Hearing impairment
                    </option>

                    <option value="Visual Impairment"
                        {{old('diagnosis') == 'Visual Impairment' ? 'selected' : ''}}>
                        Visual Impairment
                    </option>

                    <option value="Physical Disability"
                        {{old('diagnosis') == 'Physical Disability' ? 'selected' : ''}}>
                        Physical Disability
                    </option>

                    <option value="Other"
                        {{old('diagnosis') == 'Other' ? 'selected' : ''}}>
                        Other
                    </option>
                </select>
                <input type="text"
                        id="otherDiagnosis"
                        name="other_diagnosis"
                        class="form-control"
                        placeholder="Please specify..."
                        value="{{old('other_diagnosis')}}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Curriculum Followed</label>
                <input type="text" name="curriculum" class="form-control"
                       placeholder="e.g. Special Education Curriculum"
                       value="{{ old('curriculum') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Prior Knowledge <small class="text-muted">(what the student already knows)</small></label>
            <textarea name="prior_knowledge" class="form-control" rows="2">{{ old('prior_knowledge') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ability / Strengths</label>
            <textarea name="ability" class="form-control" rows="2">{{ old('ability') }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Medical Needs</label>
                <textarea name="medical_needs" class="form-control" rows="2">{{ old('medical_needs') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Support Service Needs</label>
                <textarea name="support_needs" class="form-control" rows="2">{{ old('support_needs') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Assistive Device Needs</label>
                <textarea name="assistive_device" class="form-control" rows="2">{{ old('assistive_device') }}</textarea>
            </div>
        </div>

        {{-- SECTION B --}}
        <h5 class="mt-4 mb-3 border-bottom pb-2">Section B — IEP Focus</h5>

        <div class="mb-3">
            <label class="form-label d-block">IEP Focus</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="focus_functional" id="ff" value="1"
                    {{ old('focus_functional') ? 'checked' : '' }}>
                <label class="form-check-label" for="ff">Functional</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="focus_academic" id="fa" value="1"
                    {{ old('focus_academic') ? 'checked' : '' }}>
                <label class="form-check-label" for="fa">Academic</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Main Challenge</label>
            <textarea name="main_challenge" class="form-control" rows="2">{{ old('main_challenge') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Long-term Goal</label>
            <textarea name="long_term_goal" class="form-control" rows="2">{{ old('long_term_goal') }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Short-term Academic Goal</label>
                <textarea name="academic_goal" class="form-control" rows="3">{{ old('academic_goal') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Short-term Behavioural Goal</label>
                <textarea name="behavioural_goal" class="form-control" rows="3">{{ old('behavioural_goal') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Short-term Communication Goal</label>
                <textarea name="communication_goal" class="form-control" rows="3">{{ old('communication_goal') }}</textarea>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Intervention Strategy <small class="text-muted">(activities related to functional or academic aspects)</small></label>
            <textarea name="intervention_strategy" class="form-control" rows="3">{{ old('intervention_strategy') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Achievement / Progress Notes</label>
            <textarea name="achievement" class="form-control" rows="2">{{ old('achievement') }}</textarea>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control"
                       value="{{ old('start_date') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Review Date</label>
                <input type="date" name="review_date" class="form-control"
                       value="{{ old('review_date') }}" required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('teacher.students.index') }}" class="btn btn-secondary w-50">Discard</a>
            <button type="submit" class="btn btn-primary w-50">Save IEP</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded',function() {
        const diagnosis = document.getElementById('diagnosis');
        const otherInput = document.getElementById('otherDiagnosis');

        function toggleOther(){
            if (diagnosis.value === 'Other') {
                otherInput.style.display = 'block';
                otherInput.required = true;
            } else {
                otherInput.style.display = 'none';
                otherInput.required = false;
                otherInput.value = '';
            }
        }

        toggleOther();

        diagnosis.addEventListener('change', toggleOther);
    });
</script>
@endsection
