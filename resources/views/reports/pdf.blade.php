<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; }
        h2 { text-align: center; font-size: 14px; }
        h3 { font-size: 12px; border-bottom: 1px solid #000; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #999; padding: 5px 7px; vertical-align: top; }
        th { background: #e8f0fe; }
        .badge-achieved { color: green; font-weight: bold; }
        .badge-progress { color: orange; font-weight: bold; }
        .badge-not { color: red; font-weight: bold; }
        .section { margin-bottom: 15px; }
    </style>
</head>
<body>

<h2>IEP Progress Report</h2>
<p style="text-align:center;color:#555;">Generated: {{ now()->format('d/m/Y') }}</p>

<div class="section">
    <h3>Student Information</h3>
    <table>
        <tr>
            <th>Student Name</th><td>{{ $student->student_name }}</td>
            <th>Gender</th><td>{{ $student->gender }}</td>
        </tr>
        <tr>
            <th>IC Number</th><td>{{ $student->ic_number }}</td>
            <th>Date of Birth</th><td>{{ $student->date_of_birth }}</td>
        </tr>
        <tr>
            <th>Class</th><td>{{ $student->schoolClass->class_name ?? '-' }}</td>
            <th>Disability Type</th><td>{{ $student->disability_type }}</td>
        </tr>
        <tr>
            <th>Parent / Guardian</th><td>{{ $student->parentUser->parent_name ?? '-' }}</td>
            <th>Contact</th><td>{{ $student->parentUser->phone_number ?? '-' }}</td>
        </tr>
    </table>
</div>

@foreach ($student->ieps->sortByDesc('start_date') as $iep)
<div class="section">
    <h3>IEP #{{ $loop->iteration }} ({{ $iep->status }})</h3>
    <table>
        <tr>
            <th>Diagnosis</th><td>{{ $iep->diagnosis ?? '-' }}</td>
            <th>Curriculum</th><td>{{ $iep->curriculum ?? '-' }}</td>
        </tr>
        <tr>
            <th>Start Date</th><td>{{ $iep->start_date }}</td>
            <th>Review Date</th><td>{{ $iep->review_date }}</td>
        </tr>
        <tr>
            <th>IEP Focus</th>
            <td colspan="3">
                {{ $iep->focus_functional ? '[X] Functional ' : '[ ] Functional ' }}
                {{ $iep->focus_academic   ? '[X] Academic'   : '[ ] Academic' }}
            </td>
        </tr>
        <tr><th>Prior Knowledge</th><td colspan="3">{{ $iep->prior_knowledge ?? '-' }}</td></tr>
        <tr><th>Ability / Strengths</th><td colspan="3">{{ $iep->ability ?? '-' }}</td></tr>
        <tr><th>Medical Needs</th><td colspan="3">{{ $iep->medical_needs ?? '-' }}</td></tr>
        <tr><th>Support Needs</th><td colspan="3">{{ $iep->support_needs ?? '-' }}</td></tr>
        <tr><th>Assistive Device</th><td colspan="3">{{ $iep->assistive_device ?? '-' }}</td></tr>
        <tr><th>Main Challenge</th><td colspan="3">{{ $iep->main_challenge ?? '-' }}</td></tr>
        <tr><th>Long-term Goal</th><td colspan="3">{{ $iep->long_term_goal ?? '-' }}</td></tr>
    </table>

    <table>
        <thead>
            <tr><th>Short-term Goals</th><th>Intervention Strategy</th><th>Achievement</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Academic: {{ $iep->academic_goal ?? '-' }}<br>
                    Behavioural: {{ $iep->behavioural_goal ?? '-' }}<br>
                    Communication: {{ $iep->communication_goal ?? '-' }}
                </td>
                <td>{{ $iep->intervention_strategy ?? '-' }}</td>
                <td>{{ $iep->achievement ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if ($iep->progressTrackings->count())
    <table>
        <thead>
            <tr><th>Date</th><th>Achievement Level</th><th>Remarks</th></tr>
        </thead>
        <tbody>
        @foreach ($iep->progressTrackings->sortByDesc('progress_date') as $p)
            <tr>
                <td>{{ $p->progress_date }}</td>
                <td class="{{ $p->achievement_level === 'Achieved' ? 'badge-achieved' :
                               ($p->achievement_level === 'In Progress' ? 'badge-progress' :
                               ($p->achievement_level === 'Not Achieved' ? 'badge-not' : '')) }}">
                    {{ $p->achievement_level }}
                </td>
                <td>{{ $p->remarks }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@endforeach

@if ($student->remarks->count())
<div class="section">
    <h3>Special Remarks</h3>
    <table>
        <thead><tr><th>Date</th><th>By</th><th>Remark</th></tr></thead>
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
</div>
@endif

</body>
</html>
