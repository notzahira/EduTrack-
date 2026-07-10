<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Iep;
use App\Models\Student;
use App\Models\ProgressTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IepController extends Controller
{
    public function create()
    {
        $students = Student::all();
        return view('iep.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'          => 'required|exists:students,student_id',
            'diagnosis'           => 'required|string|max:255',
            'other_diagnosis'     => 'nullable|string|max:255',
            'prior_knowledge'     => 'nullable|string',
            'ability'             => 'nullable|string',
            'medical_needs'       => 'nullable|string',
            'support_needs'       => 'nullable|string',
            'assistive_device'    => 'nullable|string',
            'curriculum'          => 'nullable|string|max:255',
            'focus_functional'    => 'nullable|boolean',
            'focus_academic'      => 'nullable|boolean',
            'main_challenge'      => 'nullable|string',
            'long_term_goal'      => 'nullable|string',
            'academic_goal'       => 'nullable|string',
            'behavioural_goal'    => 'nullable|string',
            'communication_goal'  => 'nullable|string',
            'intervention_strategy' => 'nullable|string',
            'achievement'         => 'nullable|string',
            'start_date'          => 'required|date',
            'review_date'         => 'required|date|after_or_equal:start_date',
        ]);

        if ($validated['diagnosis'] === 'Other') {
                $validated['diagnosis'] = $request->other_diagnosis;
            }
        $validated['teacher_id']       = Auth::guard('teacher')->id();
        $validated['status']           = 'Active';
        $validated['focus_functional'] = $request->has('focus_functional') ? 1 : 0;
        $validated['focus_academic']   = $request->has('focus_academic') ? 1 : 0;

        $iep = Iep::createIep($validated);

        ProgressTracking::addProgress([
            'iep_id'            => $iep->iep_id,
            'teacher_id'        => $validated['teacher_id'],
            'progress_date'     => $validated['start_date'],
            'achievement_level' => 'Not Started',
            'remarks'           => 'IEP created. Progress tracking initialized.',
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'IEP created successfully.');
    }

    public function edit(Iep $iep)
    {
        $students = Student::all();
        return view('iep.edit', compact('iep', 'students'));
    }

    public function update(Request $request, Iep $iep)
    {
        $validated = $request->validate([
            'diagnosis'           => 'required|string|max:255',
            'other_diagnosis'     => 'nullable|string|max:255',
            'prior_knowledge'     => 'nullable|string',
            'ability'             => 'nullable|string',
            'medical_needs'       => 'nullable|string',
            'support_needs'       => 'nullable|string',
            'assistive_device'    => 'nullable|string',
            'curriculum'          => 'nullable|string|max:255',
            'focus_functional'    => 'nullable|boolean',
            'focus_academic'      => 'nullable|boolean',
            'main_challenge'      => 'nullable|string',
            'long_term_goal'      => 'nullable|string',
            'academic_goal'       => 'nullable|string',
            'behavioural_goal'    => 'nullable|string',
            'communication_goal'  => 'nullable|string',
            'intervention_strategy' => 'nullable|string',
            'achievement'         => 'nullable|string',
            'start_date'          => 'required|date',
            'review_date'         => 'required|date|after_or_equal:start_date',
            'status'              => 'required|in:Active,Completed',
        ]);

        if ($validated['diagnosis'] === 'Other') {
                $validated['diagnosis'] = $request->other_diagnosis;
            }
        $validated['focus_functional'] = $request->has('focus_functional') ? 1 : 0;
        $validated['focus_academic']   = $request->has('focus_academic') ? 1 : 0;

        $iep->editIep($validated);

        return redirect()->route('teacher.progress.index')->with('success', 'IEP updated successfully.');
    }

    public function destroy(Iep $iep)
    {
        $iep->delete();
        return redirect()->route('teacher.dashboard')->with('success', 'IEP deleted successfully.');
    }
}
