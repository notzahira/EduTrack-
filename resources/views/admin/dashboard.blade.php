@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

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
@php
    use App\Models\Teacher;
    use App\Models\ParentUser;
    use App\Models\Student;
    use App\Models\SchoolClass;
    use App\Models\Iep;

    $totalUsers    = Teacher::count() + ParentUser::count();
    $totalStudents = Student::count();
    $totalClasses  = SchoolClass::count();
    $activeIeps    = Iep::where('status','Active')->count();
    $completedIeps = Iep::where('status','Completed')->count();

    // Overdue reviews: Active IEPs past review date
    $overdueIeps = Iep::where('status','Active')
        ->where('review_date','<', now()->toDateString())
        ->with('student')
        ->get();

    // IEP status counts for pie chart
    $notStarted  = \App\Models\ProgressTracking::where('achievement_level','Not Started')->count();
    $inProgress  = \App\Models\ProgressTracking::where('achievement_level','In Progress')->count();
    $achieved    = \App\Models\ProgressTracking::where('achievement_level','Achieved')->count();
    $notAchieved = \App\Models\ProgressTracking::where('achievement_level','Not Achieved')->count();

    // Students per class for bar chart
    $classCounts = SchoolClass::withCount('students')->get();
@endphp

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-stat">
            <div class="label">Total Users</div>
            <h2 class="text-primary">{{ $totalUsers }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat">
            <div class="label">Total Students</div>
            <h2 class="text-success">{{ $totalStudents }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat">
            <div class="label">Classes</div>
            <h2 class="text-info">{{ $totalClasses }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat">
            <div class="label">Active IEPs</div>
            <h2 class="text-warning">{{ $activeIeps }}</h2>
        </div>
    </div>
</div>

{{-- Alerts --}}
@if ($overdueIeps->count())
<div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
    <span style="font-size:1.3rem;">⚠️</span>
    <div>
        <strong>Overdue IEP Reviews ({{ $overdueIeps->count() }})</strong>
        <ul class="mb-0 mt-1">
            @foreach ($overdueIeps->take(5) as $iep)
                <li>
                    <strong>{{ $iep->student->student_name }}</strong> —
                    review was due {{ $iep->review_date }}
                </li>
            @endforeach
            @if ($overdueIeps->count() > 5)
                <li>...and {{ $overdueIeps->count() - 5 }} more</li>
            @endif
        </ul>
    </div>
</div>
@else
<div class="alert alert-success mb-4">✅ No overdue IEP reviews.</div>
@endif

{{-- Charts Row --}}
<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="mb-3">Progress Achievement Overview</h6>
            <canvas id="pieChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-4">
            <h6 class="mb-3">Students per Class</h6>
            <canvas id="barChart" height="220"></canvas>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<h6 class="mb-2">Quick Actions</h6>
<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add User</a>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-info text-white">+ Add Class</a>
    <a href="{{ route('admin.students.create') }}" class="btn btn-success">+ Add Student</a>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Pie chart
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Not Started', 'In Progress', 'Achieved', 'Not Achieved'],
        datasets: [{
            data: [{{ $notStarted }}, {{ $inProgress }}, {{ $achieved }}, {{ $notAchieved }}],
            backgroundColor: ['#6c757d','#ffc107','#28a745','#dc3545'],
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});

// Bar chart
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($classCounts->pluck('class_name')) !!},
        datasets: [{
            label: 'Students',
            data: {!! json_encode($classCounts->pluck('students_count')) !!},
            backgroundColor: '#4fd1ff',
            borderRadius: 6,
        }]
    },
    options: {
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: { legend: { display: false } }
    }
});
</script>
@endsection
