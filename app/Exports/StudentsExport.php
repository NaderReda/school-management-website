<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    protected $search;
    protected $classGradeId;

    public function __construct($search = null, $classGradeId = null)
    {
        $this->search = $search;
        $this->classGradeId = $classGradeId;
    }

    public function collection()
    {
        $query = Student::with(['parent', 'classGrade']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('student_id', 'like', "%{$this->search}%");
            });
        }

        if ($this->classGradeId) {
            $query->where('class_grade_id', $this->classGradeId);
        }

        $students = $query->get();

        return $students->map(function($student) {
            return [
                'ID' => $student->student_id,
                'First Name' => $student->first_name,
                'Last Name' => $student->last_name,
                'Email' => $student->email,
                'Phone' => $student->phone,
                'Class' => $student->classGrade?->name ?? 'N/A',
                'Parent' => $student->parent ? $student->parent->first_name . ' ' . $student->parent->last_name : 'N/A',
                'Enrollment Date' => $student->enrollment_date,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Class', 'Parent', 'Enrollment Date'];
    }
}
