<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\ParentUser;
use App\Models\StudentRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    private function activeGuard()
    {
        foreach (['admin', 'teacher', 'parent'] as $guard) {
            if (Auth::guard($guard)->check()) return $guard;
        }
        return null;
    }

    private function redirectToIndex()
    {
        return match($this->activeGuard()) {
            'admin'   => redirect()->route('admin.students.index'),
            'teacher' => redirect()->route('teacher.students.index'),
            default   => redirect()->route('login'),
        };
    }

    public function index(Request $request)
    {
        $search  = $request->query('search');
        $classId = $request->query('class_id');
        $guard   = $this->activeGuard();

        $query = Student::with(['schoolClass', 'parentUser']);

        // Teacher only sees students from their own class
        if ($guard === 'teacher') {
            $teacherId  = Auth::guard('teacher')->id();
            $myClassIds = SchoolClass::where('teacher_id', $teacherId)->pluck('class_id');
            $query->whereIn('class_id', $myClassIds);
        }

        if ($search)  $query->where('student_name', 'like', "%{$search}%");
        if ($classId) $query->where('class_id', $classId);

        $students = $query->get();
        $classes  = $guard === 'teacher'
            ? SchoolClass::where('teacher_id', Auth::guard('teacher')->id())->get()
            : SchoolClass::all();

        return view('students.index', compact('students', 'classes', 'guard'));
    }

    public function showParent(ParentUser $parent)
    {
        $guard = $this->activeGuard();

        if ($guard === 'teacher') {
            $teacherId = Auth::guard('teacher')->id();

            $myClassIds = SchoolClass::where('teacher_id', $teacherId)
                ->pluck('class_id');

            $hasAccess = $parent->children()
                ->whereIn('class_id', $myClassIds)
                ->exists();

            if (!$hasAccess) {
                abort(403, 'You are not authorized to view this parent.');
            }
        }

        $parent->load('children.schoolClass');

        return view('teacher.parent_profile', compact('parent'));
    }

    public function create()
    {
        $guard   = $this->activeGuard();
        $parents = ParentUser::all();
        $classes = $guard === 'teacher'
            ? SchoolClass::where('teacher_id', Auth::guard('teacher')->id())->get()
            : SchoolClass::all();

        return view('students.form', ['student' => null, 'classes' => $classes, 'parents' => $parents]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name'    => 'required|string|max:100',
            'ic_number'       => 'required|string|max:20|unique:students,ic_number',
            'gender'          => 'required|in:Male,Female',
            'date_of_birth'   => 'required|date',
            'disability_type' => 'required|string|max:100',
            'class_id'        => 'nullable|exists:classes,class_id',
            'parent_id'       => 'nullable|exists:parents,parent_id',
        ]);

        Student::create($validated);

        return $this->redirectToIndex()->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $guard = $this->activeGuard();

        // Parent can only view their own child
        if ($guard === 'parent') {
            $parentId = Auth::guard('parent')->id();
            if ($student->parent_id !== $parentId) {
                abort(403, 'You are not authorized to view this student.');
            }
        }

        $student->load(['schoolClass', 'parentUser', 'ieps.progressTrackings', 'remarks']);
        return view('students.show', compact('student', 'guard'));
    }

    public function edit(Student $student)
    {
        $guard   = $this->activeGuard();
        $parents = ParentUser::all();
        $classes = $guard === 'teacher'
            ? SchoolClass::where('teacher_id', Auth::guard('teacher')->id())->get()
            : SchoolClass::all();

        return view('students.form', compact('student', 'classes', 'parents'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_name'    => 'required|string|max:100',
            'ic_number'       => 'required|string|max:20|unique:students,ic_number,'.$student->student_id.',student_id',
            'gender'          => 'required|in:Male,Female',
            'date_of_birth'   => 'required|date',
            'disability_type' => 'required|string|max:100',
            'class_id'        => 'nullable|exists:classes,class_id',
            'parent_id'       => 'nullable|exists:parents,parent_id',
        ]);

        $student->updateProfile($validated);

        return $this->redirectToIndex()->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return $this->redirectToIndex()->with('success', 'Student deleted successfully.');
    }

    public function storeRemark(Request $request, Student $student)
    {
        $request->validate(['remark' => 'required|string|max:500']);

        $guard = $this->activeGuard();
        $user  = Auth::guard($guard)->user();
        $name  = $user->admin_name ?? $user->teacher_name ?? $user->parent_name;

        StudentRemark::create([
            'student_id'    => $student->student_id,
            'added_by_role' => ucfirst($guard),
            'added_by_name' => $name,
            'remark'        => $request->remark,
        ]);

        return back()->with('success', 'Remark added.');
    }

    public function destroyRemark(StudentRemark $remark)
    {
        $remark->delete();
        return back()->with('success', 'Remark deleted.');
    }
}
