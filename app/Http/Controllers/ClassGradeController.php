<?php

namespace App\Http\Controllers;

use App\Models\ClassGrade;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassGradeController extends Controller
{
    public function index()
    {
        $classGrades = ClassGrade::with('teacher')->paginate(10);
        return view('class_grades.index', compact('classGrades'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('class_grades.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|min:1',
            'section' => 'nullable|string|max:10',
            'teacher_id' => 'nullable|exists:teachers,id',
            'academic_year' => 'required|integer',
            'max_students' => 'required|integer|min:1',
        ]);

        ClassGrade::create($validated);
        return redirect()->route('class-grades.index')->with('success', 'Class created successfully');
    }

    public function show(ClassGrade $classGrade)
    {
        $classGrade->load(['teacher', 'students', 'courses']);
        return view('class_grades.show', compact('classGrade'));
    }

    public function edit(ClassGrade $classGrade)
    {
        $teachers = Teacher::all();
        return view('class_grades.edit', compact('classGrade', 'teachers'));
    }

    public function update(Request $request, ClassGrade $classGrade)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|min:1',
            'section' => 'nullable|string|max:10',
            'teacher_id' => 'nullable|exists:teachers,id',
            'academic_year' => 'required|integer',
            'max_students' => 'required|integer|min:1',
        ]);

        $classGrade->update($validated);
        return redirect()->route('class-grades.index')->with('success', 'Class updated successfully');
    }

    public function destroy(ClassGrade $classGrade)
    {
        $classGrade->delete();
        return redirect()->route('class-grades.index')->with('success', 'Class deleted successfully');
    }
}
