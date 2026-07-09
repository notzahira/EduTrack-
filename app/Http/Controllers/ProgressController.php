<?php

namespace App\Http\Controllers;

use App\Models\Iep;
use App\Models\ProgressTracking;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    // Teacher: only sees students from their own class
    public function index(Request $request)
    {
        $teacher    = Auth::guard('teacher')->user();
        $myClassIds = SchoolClass::where('teacher_id', $teacher->teacher_id)->pluck('class_id');

        $search = $request->query('search');

        $students = Student::with(['ieps.progressTrackings', 'schoolClass'])
            ->whereIn('class_id', $myClassIds)
            ->when($search, fn($q) => $q->where('student_name', 'like', "%{$search}%"))
            ->get();

        return view('progress.teacher_index', compact('students'));
    }

    // Parent: dashboard showing child info + latest IEP summary
    public function parentDashboard()
    {
        $parent = Auth::guard('parent')->user();
        $parent->load(['children.ieps.progressTrackings', 'children.schoolClass']);
        return view('parent.dashboard', compact('parent'));
    }

    // Parent: full progress tracking view (own children only, read-only)
    public function parentIndex()
    {
        $parent   = Auth::guard('parent')->user();
        $students = Student::with(['ieps.progressTrackings', 'schoolClass'])
            ->where('parent_id', $parent->parent_id)
            ->get();
        return view('parent.progress_index', compact('students'));
    }

    public function create(Iep $iep)
    {
        return view('progress.form', ['iep' => $iep, 'progress' => null]);
    }

    public function store(Request $request, Iep $iep)
    {
        $validated = $request->validate([
            'progress_date'     => 'required|date',
            'achievement_level' => 'required|in:Not Started,In Progress,Achieved,Not Achieved',
            'remarks'           => 'nullable|string',
        ]);

        $validated['iep_id']     = $iep->iep_id;
        $validated['teacher_id'] = Auth::guard('teacher')->id();

        ProgressTracking::addProgress($validated);

        return redirect()->route('teacher.progress.index')
            ->with('success', 'Progress entry added successfully.');
    }

    public function edit(ProgressTracking $progress)
    {
        return view('progress.form', ['progress' => $progress, 'iep' => $progress->iep]);
    }

    public function update(Request $request, ProgressTracking $progress)
    {
        $validated = $request->validate([
            'progress_date'     => 'required|date',
            'achievement_level' => 'required|in:Not Started,In Progress,Achieved,Not Achieved',
            'remarks'           => 'nullable|string',
        ]);

        $progress->editProgress($validated);

        return redirect()->route('teacher.progress.index')
            ->with('success', 'Progress entry updated successfully.');
    }

    public function destroy(ProgressTracking $progress)
    {
        $progress->deleteProgress();
        return redirect()->route('teacher.progress.index')
            ->with('success', 'Progress entry deleted successfully.');
    }
}
