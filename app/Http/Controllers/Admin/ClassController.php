<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('teacher')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('admin.classes.form', ['class' => null, 'teachers' => $teachers]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_name'    => 'required|string|max:50',
            'academic_year' => 'required|digits:4',
            'teacher_id'    => 'nullable|exists:teachers,teacher_id',
        ]);

        SchoolClass::create($request->only('class_name', 'academic_year', 'teacher_id'));

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        $teachers = Teacher::all();
        return view('admin.classes.form', compact('class', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'class_name'    => 'required|string|max:50',
            'academic_year' => 'required|digits:4',
            'teacher_id'    => 'nullable|exists:teachers,teacher_id',
        ]);

        $class->update($request->only('class_name', 'academic_year', 'teacher_id'));

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }
}
