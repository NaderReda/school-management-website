<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassGrade;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;
use Dompdf\Dompdf;
use Dompdf\Options;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $classGradeId = $request->get('class_grade_id');
        
        $query = Student::with(['parent', 'classGrade']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        if ($classGradeId) {
            $query->where('class_grade_id', $classGradeId);
        }
        
        $students = $query->paginate(10);
        $classGrades = ClassGrade::all();
        
        return view('students.index', compact('students', 'classGrades'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new StudentsExport($request->get('search'), $request->get('class_grade_id')), 'students.xlsx');
    }
    
    public function exportPdf(Request $request)
    {
        $search = $request->get('search');
        $classGradeId = $request->get('class_grade_id');
        
        $query = Student::with(['parent', 'classGrade']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        if ($classGradeId) {
            $query->where('class_grade_id', $classGradeId);
        }
        
        $students = $query->get();
        
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        
        $html = view('students.pdf', compact('students'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        return $dompdf->stream('students.pdf');
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'nullable|string',
            'student_id' => 'required|string|unique:students,student_id',
            'enrollment_date' => 'required|date',
            'parent_id' => 'nullable|exists:parents,id',
            'class_grade_id' => 'nullable|exists:class_grades,id',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function show(Student $student)
    {
        $student->load(['parent', 'classGrade', 'grades', 'attendances']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'nullable|string',
            'student_id' => 'required|string|unique:students,student_id,' . $student->id,
            'enrollment_date' => 'required|date',
            'parent_id' => 'nullable|exists:parents,id',
            'class_grade_id' => 'nullable|exists:class_grades,id',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }
}
