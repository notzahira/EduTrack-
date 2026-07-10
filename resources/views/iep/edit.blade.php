@extends('layouts.app')
@section('title', 'Edit IEP')
@section('page-title') Edit IEP — {{ $iep->student->student_name }}@endsection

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
    <h5 class="mb-1">Editing IEP for: <strong>{{ $iep->student->student_name }}</strong></h5>
    <p class="text-muted mb-4">Class: {{ $iep->student->schoolClass->class_name ?? '-' }}</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.iep.update', $iep) }}">
        @csrf @method('PUT')

        <h5 class="mb-3 border-bottom pb-2">Section A — Student Information</h5>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Category / Diagnosis</label>
                @php
                    $diagnosisList = [
                        'Autism Spectrum Disorder',
                        'Attention Deficit Hyperactivity Disorder (ADHD)',
                        'Down Syndrome',
                        'Learning Disability',
                        'Dyslexia',
                        'Hearing impairment',
                        'Visual Impairment',
                        'Physical Disability',
                    ];

                    $currentDiagnosis = old('diagnosis', $iep->diagnosis);
                    $isOther = !in_array($currentDiagnosis, $diagnosisList);
                @endphp

                <select name="diagnosis" id="diagnosis" class="form-select" required>
                    <option value="">-- Select Disability Type --</option>

                    @foreach ( $diagnosisList as $item )
                        <option value="{{$item}}"
                            {{$currentDiagnosis == $item ? 'selected' : ''}}>
                            {{$item}}
                        </option>
                    @endforeach

                    <option value="Other"
                        {{$isOther ? 'selected' : ''}}>
                    </option>
                </select>

                <input type="text"
                        id="otherDiagnosis"
                        name="other_diagnosis"
                        class="form-control"
                        placeholder="Please specify..."
                        value="{{$isOther ? $currentDiagnosis : old('other_diagnosis')}}"
                        style="{{$isOther ? '' : 'display:none;'}}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Curriculum Followed</label>
                <input type="text" name="curriculum" class="form-control"
                       value="{{ old('curriculum', $iep->curriculum) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Prior Knowledge</label>
            <textarea name="prior_knowledge" class="form-control" rows="2">{{ old('prior_knowledge', $iep->prior_knowledge) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Ability / Strengths</label>
            <textarea name="ability" class="form-control" rows="2">{{ old('ability', $iep->ability) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Medical Needs</label>
                <textarea name="medical_needs" class="form-control" rows="2">{{ old('medical_needs', $iep->medical_needs) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Support Service Needs</label>
                <textarea name="support_needs" class="form-control" rows="2">{{ old('support_needs', $iep->support_needs) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Assistive Device Needs</label>
                <textarea name="assistive_device" class="form-control" rows="2">{{ old('assistive_device', $iep->assistive_device) }}</textarea>
            </div>
        </div>

        <h5 class="mt-4 mb-3 border-bottom pb-2">Section B — IEP Focus</h5>

        <div class="mb-3">
            <label class="form-label d-block">IEP Focus</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="focus_functional" id="ff" value="1"
                    {{ old('focus_functional', $iep->focus_functional) ? 'checked' : '' }}>
                <label class="form-check-label" for="ff">Functional</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="focus_academic" id="fa" value="1"
                    {{ old('focus_academic', $iep->focus_academic) ? 'checked' : '' }}>
                <label class="form-check-label" for="fa">Academic</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Main Challenge</label>
            <textarea name="main_challenge" class="form-control" rows="2">{{ old('main_challenge', $iep->main_challenge) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Long-term Goal</label>
            <textarea name="long_term_goal" class="form-control" rows="2">{{ old('long_term_goal', $iep->long_term_goal) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Short-term Academic Goal</label>
                <textarea name="academic_goal" class="form-control" rows="3">{{ old('academic_goal', $iep->academic_goal) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Short-term Behavioural Goal</label>
                <textarea name="behavioural_goal" class="form-control" rows="3">{{ old('behavioural_goal', $iep->behavioural_goal) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Short-term Communication Goal</label>
                <textarea name="communication_goal" class="form-control" rows="3">{{ old('communication_goal', $iep->communication_goal) }}</textarea>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Intervention Strategy</label>
            <textarea name="intervention_strategy" class="form-control" rows="3">{{ old('intervention_strategy', $iep->intervention_strategy) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Achievement / Progress Notes</label>
            <textarea name="achievement" class="form-control" rows="2">{{ old('achievement', $iep->achievement) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control"
                       value="{{ old('start_date', $iep->start_date) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Review Date</label>
                <input type="date" name="review_date" class="form-control"
                       value="{{ old('review_date', $iep->review_date) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Active" {{ $iep->status === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Completed" {{ $iep->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('teacher.progress.index') }}" class="btn btn-secondary w-50">Discard</a>
            <button type="submit" class="btn btn-primary w-50">Update IEP</button>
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
