<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\ClassGrade;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CoursesExport;
use Dompdf\Dompdf;
use Dompdf\Options;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Course::with(['teacher', 'classGrade']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        $courses = $query->paginate(10);
        
        return view('courses.index', compact('courses'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new CoursesExport($request->get('search')), 'courses.xlsx');
    }
    
    public function exportPdf(Request $request)
    {
        $search = $request->get('search');
        
        $query = Course::with(['teacher', 'classGrade']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        $courses = $query->get();
        
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        
        $html = view('courses.pdf', compact('courses'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        return $dompdf->stream('courses.pdf');
    }

    public function create()
    {
        $teachers = Teacher::all();
        $classGrades = ClassGrade::all();
        return view('courses.create', compact('teachers', 'classGrades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1',
            'teacher_id' => 'nullable|exists:teachers,id',
            'class_grade_id' => 'required|exists:class_grades,id',
        ]);

        Course::create($validated);
        return redirect()->route('courses.index')->with('success', 'Course created successfully');
    }

    public function show(Course $course)
    {
        $course->load(['teacher', 'classGrade', 'grades', 'attendances']);
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::all();
        $classGrades = ClassGrade::all();
        return view('courses.edit', compact('course', 'teachers', 'classGrades'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code,' . $course->id,
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1',
            'teacher_id' => 'nullable|exists:teachers,id',
            'class_grade_id' => 'required|exists:class_grades,id',
        ]);

        $course->update($validated);
        return redirect()->route('courses.index')->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully');
    }
}
