<?php

namespace App\Exports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoursesExport implements FromCollection, WithHeadings
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        $query = Course::with(['teacher', 'classGrade']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('code', 'like', "%{$this->search}%");
            });
        }

        $courses = $query->get();

        return $courses->map(function($course) {
            return [
                'Name' => $course->name,
                'Code' => $course->code,
                'Credits' => $course->credits,
                'Teacher' => $course->teacher ? $course->teacher->first_name . ' ' . $course->teacher->last_name : 'N/A',
                'Class' => $course->classGrade?->name ?? 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Code', 'Credits', 'Teacher', 'Class'];
    }
}
